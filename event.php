<?php
// events.php
require_once 'config.php';

// Pagination settings
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 6; // Events per page
$offset = ($page - 1) * $limit;

// Filter parameters
$department = isset($_GET['department']) ? mysqli_real_escape_string($conn, $_GET['department']) : '';
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$date_filter = isset($_GET['date']) ? mysqli_real_escape_string($conn, $_GET['date']) : '';

// Build query with filters
$where_conditions = [];

if (!empty($department)) {
    $where_conditions[] = "department = '$department'";
}

if (!empty($search)) {
    $where_conditions[] = "(title LIKE '%$search%' OR description LIKE '%$search%' OR venue LIKE '%$search%')";
}

if (!empty($date_filter)) {
    if ($date_filter == 'upcoming') {
        $where_conditions[] = "event_date >= CURDATE()";
    } elseif ($date_filter == 'today') {
        $where_conditions[] = "event_date = CURDATE()";
    } elseif ($date_filter == 'this_week') {
        $where_conditions[] = "event_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)";
    } elseif ($date_filter == 'this_month') {
        $where_conditions[] = "MONTH(event_date) = MONTH(CURDATE()) AND YEAR(event_date) = YEAR(CURDATE())";
    }
}

$where_clause = '';
if (!empty($where_conditions)) {
    $where_clause = 'WHERE ' . implode(' AND ', $where_conditions);
}

// Get total events count for pagination
$count_query = "SELECT COUNT(*) as total FROM events $where_clause";
$count_result = mysqli_query($conn, $count_query);
$total_events = mysqli_fetch_assoc($count_result)['total'];
$total_pages = ceil($total_events / $limit);

// Get events for current page
$query = "SELECT * FROM events $where_clause ORDER BY event_date ASC LIMIT $offset, $limit";
$events_result = mysqli_query($conn, $query);

// Get unique departments for filter
$dept_query = "SELECT DISTINCT department FROM events WHERE department IS NOT NULL AND department != '' ORDER BY department";
$dept_result = mysqli_query($conn, $dept_query);

// Check if user is registered for events (if logged in)
$registered_events = [];
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $reg_query = "SELECT event_id FROM event_registrations WHERE user_id = $user_id";
    $reg_result = mysqli_query($conn, $reg_query);
    while ($row = mysqli_fetch_assoc($reg_result)) {
        $registered_events[] = $row['event_id'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Events - College Events</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background: #f8f9fa;
        }

        /* Page Header */
        .page-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 60px 20px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .page-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23ffffff" fill-opacity="0.1" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,154.7C960,171,1056,181,1152,165.3C1248,149,1344,107,1392,85.3L1440,64L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>') no-repeat bottom;
            background-size: cover;
            opacity: 0.3;
        }

        .page-header h1 {
            font-size: 3rem;
            margin-bottom: 20px;
            position: relative;
            animation: fadeInUp 1s ease;
        }

        .page-header p {
            font-size: 1.2rem;
            max-width: 800px;
            margin: 0 auto;
            position: relative;
            animation: fadeInUp 1s ease 0.2s;
            opacity: 0;
            animation-fill-mode: forwards;
        }

        /* Main Content */
        .events-container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
            display: grid;
            grid-template-columns: 280px 1fr;
            gap: 30px;
        }

        /* Sidebar Filters */
        .filters-sidebar {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            height: fit-content;
            position: sticky;
            top: 100px;
        }

        .filters-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
        }

        .filters-header h3 {
            font-size: 1.3rem;
            color: #333;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .filters-header h3 i {
            color: #667eea;
        }

        .clear-filters {
            color: #667eea;
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.3s;
        }

        .clear-filters:hover {
            color: #764ba2;
            text-decoration: underline;
        }

        .filter-section {
            margin-bottom: 25px;
        }

        .filter-section h4 {
            font-size: 1rem;
            color: #555;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .filter-section h4 i {
            color: #667eea;
            font-size: 0.9rem;
        }

        .search-box {
            position: relative;
        }

        .search-box i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
        }

        .search-box input {
            width: 100%;
            padding: 10px 10px 10px 35px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 0.95rem;
            transition: border-color 0.3s;
        }

        .search-box input:focus {
            outline: none;
            border-color: #667eea;
        }

        .filter-options {
            list-style: none;
            padding: 0;
        }

        .filter-option {
            margin-bottom: 10px;
        }

        .filter-option a {
            display: block;
            padding: 8px 12px;
            color: #666;
            text-decoration: none;
            border-radius: 5px;
            transition: all 0.3s;
            font-size: 0.95rem;
        }

        .filter-option a:hover {
            background: #f5f5f5;
            color: #667eea;
            padding-left: 20px;
        }

        .filter-option a.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .filter-option a i {
            margin-right: 10px;
            font-size: 0.8rem;
        }

        .apply-filters-btn {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .apply-filters-btn:hover {
            transform: translateY(-2px);
        }

        /* Events Grid */
        .events-grid-section {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .events-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .events-count {
            color: #666;
            font-size: 0.95rem;
        }

        .events-count span {
            color: #667eea;
            font-weight: bold;
            font-size: 1.2rem;
        }

        .sort-dropdown {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sort-dropdown label {
            color: #666;
        }

        .sort-dropdown select {
            padding: 8px 25px 8px 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 0.95rem;
            cursor: pointer;
            background: white;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%23666' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 8px center;
        }

        .sort-dropdown select:focus {
            outline: none;
            border-color: #667eea;
        }

        /* Event Cards */
        .events-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }

        .event-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: all 0.3s;
            border: 1px solid #f0f0f0;
            position: relative;
        }

        .event-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(102, 126, 234, 0.2);
        }

        .event-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            z-index: 2;
        }

        .event-badge.registered {
            background: #28a745;
            color: white;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .event-image {
            height: 160px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            position: relative;
            overflow: hidden;
        }

        .event-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s;
        }

        .event-card:hover .event-image img {
            transform: scale(1.1);
        }

        .event-date-badge {
            position: absolute;
            top: 10px;
            left: 10px;
            background: rgba(255,255,255,0.95);
            padding: 8px 12px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .event-date-badge .day {
            font-size: 1.2rem;
            font-weight: bold;
            color: #667eea;
            display: block;
        }

        .event-date-badge .month {
            font-size: 0.7rem;
            color: #666;
            text-transform: uppercase;
        }

        .event-details {
            padding: 20px;
        }

        .event-category {
            display: inline-block;
            padding: 4px 12px;
            background: #f0f0f0;
            color: #667eea;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .event-title {
            font-size: 1.2rem;
            margin-bottom: 10px;
            color: #333;
            font-weight: 600;
            line-height: 1.4;
        }

        .event-title a {
            color: #333;
            text-decoration: none;
            transition: color 0.3s;
        }

        .event-title a:hover {
            color: #667eea;
        }

        .event-meta {
            margin: 15px 0;
        }

        .event-meta-item {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 8px;
            color: #666;
            font-size: 0.9rem;
        }

        .event-meta-item i {
            color: #667eea;
            width: 16px;
        }

        .event-description {
            color: #777;
            font-size: 0.9rem;
            margin-bottom: 15px;
            line-height: 1.6;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .event-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 15px;
            border-top: 1px solid #f0f0f0;
        }

        .event-price {
            font-size: 1.1rem;
            font-weight: bold;
            color: #28a745;
        }

        .event-price.free {
            color: #28a745;
        }

        .event-price.paid {
            color: #dc3545;
        }

        .event-btn {
            display: inline-block;
            padding: 8px 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 0.9rem;
            font-weight: 500;
            transition: transform 0.3s;
        }

        .event-btn:hover {
            transform: translateY(-2px);
        }

        .event-btn.registered-btn {
            background: #28a745;
            cursor: default;
        }

        .event-btn.registered-btn:hover {
            transform: none;
        }

        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 30px;
            flex-wrap: wrap;
        }

        .page-link {
            display: inline-block;
            padding: 10px 15px;
            background: white;
            color: #667eea;
            text-decoration: none;
            border-radius: 5px;
            transition: all 0.3s;
            border: 1px solid #ddd;
        }

        .page-link:hover {
            background: #f5f5f5;
            border-color: #667eea;
        }

        .page-link.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-color: transparent;
        }

        .page-link.disabled {
            color: #999;
            pointer-events: none;
            background: #f5f5f5;
        }

        /* No Events */
        .no-events {
            text-align: center;
            padding: 50px 20px;
        }

        .no-events i {
            font-size: 4rem;
            color: #ddd;
            margin-bottom: 20px;
        }

        .no-events h3 {
            font-size: 1.5rem;
            color: #333;
            margin-bottom: 10px;
        }

        .no-events p {
            color: #666;
            margin-bottom: 20px;
        }

        .no-events .btn {
            display: inline-block;
            padding: 12px 30px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: transform 0.3s;
        }

        .no-events .btn:hover {
            transform: translateY(-2px);
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            .page-header h1 {
                font-size: 2rem;
            }

            .events-container {
                grid-template-columns: 1fr;
            }

            .filters-sidebar {
                position: static;
                margin-bottom: 20px;
            }

            .events-grid {
                grid-template-columns: 1fr;
            }

            .events-header {
                flex-direction: column;
                align-items: flex-start;
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <!-- Page Header -->
    <section class="page-header">
        <h1>College Events</h1>
        <p>Discover and participate in exciting events happening across campus</p>
    </section>

    <!-- Main Content -->
    <div class="events-container">
        <!-- Filters Sidebar -->
        <aside class="filters-sidebar">
            <div class="filters-header">
                <h3><i class="fas fa-filter"></i> Filters</h3>
                <a href="events.php" class="clear-filters">Clear all</a>
            </div>

            <form method="GET" action="events.php" id="filter-form">
                <!-- Search -->
                <div class="filter-section">
                    <h4><i class="fas fa-search"></i> Search</h4>
                    <div class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" name="search" placeholder="Search events..." value="<?php echo htmlspecialchars($search); ?>">
                    </div>
                </div>

                <!-- Date Filter -->
                <div class="filter-section">
                    <h4><i class="fas fa-calendar"></i> Date</h4>
                    <ul class="filter-options">
                        <li class="filter-option">
                            <a href="?date=upcoming<?php echo !empty($search) ? '&search='.$search : ''; ?><?php echo !empty($department) ? '&department='.$department : ''; ?>" class="<?php echo $date_filter == 'upcoming' ? 'active' : ''; ?>">
                                <i class="fas fa-calendar-week"></i> Upcoming
                            </a>
                        </li>
                        <li class="filter-option">
                            <a href="?date=today<?php echo !empty($search) ? '&search='.$search : ''; ?><?php echo !empty($department) ? '&department='.$department : ''; ?>" class="<?php echo $date_filter == 'today' ? 'active' : ''; ?>">
                                <i class="fas fa-calendar-day"></i> Today
                            </a>
                        </li>
                        <li class="filter-option">
                            <a href="?date=this_week<?php echo !empty($search) ? '&search='.$search : ''; ?><?php echo !empty($department) ? '&department='.$department : ''; ?>" class="<?php echo $date_filter == 'this_week' ? 'active' : ''; ?>">
                                <i class="fas fa-calendar-week"></i> This Week
                            </a>
                        </li>
                        <li class="filter-option">
                            <a href="?date=this_month<?php echo !empty($search) ? '&search='.$search : ''; ?><?php echo !empty($department) ? '&department='.$department : ''; ?>" class="<?php echo $date_filter == 'this_month' ? 'active' : ''; ?>">
                                <i class="fas fa-calendar-alt"></i> This Month
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Department Filter -->
                <div class="filter-section">
                    <h4><i class="fas fa-building"></i> Department</h4>
                    <ul class="filter-options">
                        <li class="filter-option">
                            <a href="?<?php echo !empty($search) ? 'search='.$search.'&' : ''; ?><?php echo !empty($date_filter) ? 'date='.$date_filter.'&' : ''; ?>department=" class="<?php echo empty($department) ? 'active' : ''; ?>">
                                <i class="fas fa-globe"></i> All Departments
                            </a>
                        </li>
                        <?php while($dept = mysqli_fetch_assoc($dept_result)): ?>
                            <li class="filter-option">
                                <a href="?<?php echo !empty($search) ? 'search='.$search.'&' : ''; ?><?php echo !empty($date_filter) ? 'date='.$date_filter.'&' : ''; ?>department=<?php echo urlencode($dept['department']); ?>" 
                                   class="<?php echo $department == $dept['department'] ? 'active' : ''; ?>">
                                    <i class="fas fa-building"></i> <?php echo htmlspecialchars($dept['department']); ?>
                                </a>
                            </li>
                        <?php endwhile; ?>
                    </ul>
                </div>

                <button type="submit" class="apply-filters-btn">
                    <i class="fas fa-check"></i> Apply Filters
                </button>
            </form>
        </aside>

        <!-- Events Grid -->
        <section class="events-grid-section">
            <div class="events-header">
                <div class="events-count">
                    Showing <span><?php echo mysqli_num_rows($events_result); ?></span> of <span><?php echo $total_events; ?></span> events
                </div>
                <div class="sort-dropdown">
                    <label for="sort">Sort by:</label>
                    <select id="sort" onchange="window.location.href=this.value">
                        <option value="?sort=date_asc<?php echo !empty($search) ? '&search='.$search : ''; ?><?php echo !empty($department) ? '&department='.$department : ''; ?><?php echo !empty($date_filter) ? '&date='.$date_filter : ''; ?>">Date (Earliest)</option>
                        <option value="?sort=date_desc<?php echo !empty($search) ? '&search='.$search : ''; ?><?php echo !empty($department) ? '&department='.$department : ''; ?><?php echo !empty($date_filter) ? '&date='.$date_filter : ''; ?>">Date (Latest)</option>
                        <option value="?sort=name_asc<?php echo !empty($search) ? '&search='.$search : ''; ?><?php echo !empty($department) ? '&department='.$department : ''; ?><?php echo !empty($date_filter) ? '&date='.$date_filter : ''; ?>">Name (A-Z)</option>
                        <option value="?sort=name_desc<?php echo !empty($search) ? '&search='.$search : ''; ?><?php echo !empty($department) ? '&department='.$department : ''; ?><?php echo !empty($date_filter) ? '&date='.$date_filter : ''; ?>">Name (Z-A)</option>
                    </select>
                </div>
            </div>

            <?php if (mysqli_num_rows($events_result) > 0): ?>
                <div class="events-grid">
                    <?php while($event = mysqli_fetch_assoc($events_result)): ?>
                        <?php
                        $is_registered = in_array($event['id'], $registered_events);
                        $event_date = strtotime($event['event_date']);
                        $day = date('d', $event_date);
                        $month = date('M', $event_date);
                        $year = date('Y', $event_date);
                        $is_paid = isset($event['price']) && $event['price'] > 0;
                        ?>
                        <div class="event-card">
                            <?php if($is_registered): ?>
                                <div class="event-badge registered">
                                    <i class="fas fa-check-circle"></i> Registered
                                </div>
                            <?php endif; ?>
                            
                            <div class="event-image">
                                <?php if(!empty($event['image_url'])): ?>
                                    <img src="<?php echo htmlspecialchars($event['image_url']); ?>" alt="<?php echo htmlspecialchars($event['title']); ?>">
                                <?php else: ?>
                                    <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" alt="Event">
                                <?php endif; ?>
                                <div class="event-date-badge">
                                    <span class="day"><?php echo $day; ?></span>
                                    <span class="month"><?php echo $month; ?></span>
                                </div>
                            </div>
                            
                            <div class="event-details">
                                <span class="event-category"><?php echo htmlspecialchars($event['department'] ?? 'General'); ?></span>
                                <h3 class="event-title">
                                    <a href="event-details.php?id=<?php echo $event['id']; ?>">
                                        <?php echo htmlspecialchars($event['title']); ?>
                                    </a>
                                </h3>
                                
                                <div class="event-meta">
                                    <div class="event-meta-item">
                                        <i class="fas fa-clock"></i>
                                        <span><?php echo date('h:i A', strtotime($event['event_time'])); ?></span>
                                    </div>
                                    <div class="event-meta-item">
                                        <i class="fas fa-map-marker-alt"></i>
                                        <span><?php echo htmlspecialchars($event['venue']); ?></span>
                                    </div>
                                    <div class="event-meta-item">
                                        <i class="fas fa-user-tie"></i>
                                        <span><?php echo htmlspecialchars($event['organizer'] ?? 'College Events'); ?></span>
                                    </div>
                                </div>
                                
                                <p class="event-description">
                                    <?php echo htmlspecialchars(substr($event['description'], 0, 100)) . '...'; ?>
                                </p>
                                
                                <div class="event-footer">
                                    <div class="event-price <?php echo $is_paid ? 'paid' : 'free'; ?>">
                                        <?php if($is_paid): ?>
                                            ₹<?php echo number_format($event['price'], 2); ?>
                                        <?php else: ?>
                                            Free
                                        <?php endif; ?>
                                    </div>
                                    
                                    <?php if($is_registered): ?>
                                        <a href="event-details.php?id=<?php echo $event['id']; ?>" class="event-btn registered-btn">
                                            <i class="fas fa-check-circle"></i> Registered
                                        </a>
                                    <?php else: ?>
                                        <a href="event-details.php?id=<?php echo $event['id']; ?>" class="event-btn">
                                            View Details <i class="fas fa-arrow-right"></i>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>

                <!-- Pagination -->
                <?php if($total_pages > 1): ?>
                    <div class="pagination">
                        <?php if($page > 1): ?>
                            <a href="?page=<?php echo ($page - 1); ?><?php echo !empty($search) ? '&search='.$search : ''; ?><?php echo !empty($department) ? '&department='.$department : ''; ?><?php echo !empty($date_filter) ? '&date='.$date_filter : ''; ?>" class="page-link">
                                <i class="fas fa-chevron-left"></i>
                            </a>
                        <?php else: ?>
                            <span class="page-link disabled">
                                <i class="fas fa-chevron-left"></i>
                            </span>
                        <?php endif; ?>

                        <?php for($i = 1; $i <= $total_pages; $i++): ?>
                            <a href="?page=<?php echo $i; ?><?php echo !empty($search) ? '&search='.$search : ''; ?><?php echo !empty($department) ? '&department='.$department : ''; ?><?php echo !empty($date_filter) ? '&date='.$date_filter : ''; ?>" 
                               class="page-link <?php echo $i == $page ? 'active' : ''; ?>">
                                <?php echo $i; ?>
                            </a>
                        <?php endfor; ?>

                        <?php if($page < $total_pages): ?>
                            <a href="?page=<?php echo ($page + 1); ?><?php echo !empty($search) ? '&search='.$search : ''; ?><?php echo !empty($department) ? '&department='.$department : ''; ?><?php echo !empty($date_filter) ? '&date='.$date_filter : ''; ?>" class="page-link">
                                <i class="fas fa-chevron-right"></i>
                            </a>
                        <?php else: ?>
                            <span class="page-link disabled">
                                <i class="fas fa-chevron-right"></i>
                            </span>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

            <?php else: ?>
                <div class="no-events">
                    <i class="fas fa-calendar-times"></i>
                    <h3>No Events Found</h3>
                    <p>We couldn't find any events matching your criteria. Try adjusting your filters or check back later!</p>
                    <a href="events.php" class="btn">Clear Filters</a>
                </div>
            <?php endif; ?>
        </section>
    </div>

    <script>
        // Preserve sort selection
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const sort = urlParams.get('sort');
            if (sort) {
                const select = document.getElementById('sort');
                if (select) {
                    for (let option of select.options) {
                        if (option.value.includes('sort=' + sort)) {
                            option.selected = true;
                            break;
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>