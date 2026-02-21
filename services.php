<?php
// services.php
require_once 'config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Services - Pragati College Events</title>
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
        }

        /* Page Header */
        .page-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 80px 20px;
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
            font-size: 3.5rem;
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

        /* Services Section */
        .services-section {
            padding: 80px 20px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-title {
            text-align: center;
            font-size: 2.5rem;
            color: #333;
            margin-bottom: 20px;
        }

        .section-subtitle {
            text-align: center;
            color: #666;
            font-size: 1.1rem;
            max-width: 700px;
            margin: 0 auto 50px;
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
            margin-bottom: 60px;
        }

        .service-card {
            background: white;
            border-radius: 15px;
            padding: 40px 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(102, 126, 234, 0.1);
        }

        .service-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transform: scaleX(0);
            transition: transform 0.3s;
        }

        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(102, 126, 234, 0.2);
        }

        .service-card:hover::before {
            transform: scaleX(1);
        }

        .service-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin-bottom: 25px;
            transition: transform 0.3s;
        }

        .service-card:hover .service-icon {
            transform: rotateY(180deg);
        }

        .service-card h3 {
            font-size: 1.5rem;
            margin-bottom: 15px;
            color: #333;
        }

        .service-card p {
            color: #666;
            margin-bottom: 20px;
            line-height: 1.7;
        }

        .service-features {
            list-style: none;
            padding: 0;
        }

        .service-features li {
            margin-bottom: 10px;
            color: #555;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .service-features li i {
            color: #667eea;
            font-size: 0.9rem;
        }

        /* Pricing Section */
        .pricing-section {
            background: #f9f9f9;
            padding: 80px 20px;
        }

        .pricing-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: 50px auto 0;
        }

        .pricing-card {
            background: white;
            border-radius: 15px;
            padding: 40px 30px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: transform 0.3s;
            position: relative;
            overflow: hidden;
        }

        .pricing-card.popular {
            transform: scale(1.05);
            border: 2px solid #667eea;
        }

        .pricing-card.popular::before {
            content: 'Most Popular';
            position: absolute;
            top: 20px;
            right: -35px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 8px 40px;
            font-size: 0.8rem;
            font-weight: bold;
            transform: rotate(45deg);
        }

        .pricing-card:hover {
            transform: translateY(-10px);
        }

        .pricing-card.popular:hover {
            transform: scale(1.05) translateY(-10px);
        }

        .pricing-header {
            margin-bottom: 30px;
        }

        .pricing-header h3 {
            font-size: 1.8rem;
            color: #333;
            margin-bottom: 15px;
        }

        .price {
            font-size: 3rem;
            font-weight: bold;
            color: #667eea;
        }

        .price span {
            font-size: 1rem;
            color: #666;
            font-weight: normal;
        }

        .pricing-features {
            list-style: none;
            padding: 0;
            margin: 30px 0;
            text-align: left;
        }

        .pricing-features li {
            margin-bottom: 15px;
            color: #555;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .pricing-features li i {
            color: #667eea;
        }

        .pricing-features li.disabled {
            color: #999;
        }

        .pricing-features li.disabled i {
            color: #dc3545;
        }

        .pricing-btn {
            display: inline-block;
            padding: 12px 40px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: bold;
            transition: transform 0.3s;
        }

        .pricing-btn:hover {
            transform: translateY(-3px);
        }

        /* Process Section */
        .process-section {
            padding: 80px 20px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .process-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-top: 50px;
            position: relative;
        }

        .process-grid::before {
            content: '';
            position: absolute;
            top: 50px;
            left: 50px;
            right: 50px;
            height: 2px;
            background: linear-gradient(90deg, #667eea, #764ba2);
            z-index: 1;
        }

        .process-step {
            text-align: center;
            position: relative;
            z-index: 2;
            background: white;
            padding: 20px;
            border-radius: 10px;
        }

        .step-number {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: bold;
            margin: 0 auto 20px;
            position: relative;
            z-index: 3;
        }

        .process-step h3 {
            font-size: 1.3rem;
            margin-bottom: 10px;
            color: #333;
        }

        .process-step p {
            color: #666;
        }

        /* FAQ Section */
        .faq-section {
            background: #f9f9f9;
            padding: 80px 20px;
        }

        .faq-container {
            max-width: 800px;
            margin: 50px auto 0;
        }

        .faq-item {
            background: white;
            border-radius: 10px;
            margin-bottom: 20px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .faq-question {
            padding: 20px;
            background: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
            transition: background 0.3s;
        }

        .faq-question:hover {
            background: #f5f5f5;
        }

        .faq-question h3 {
            font-size: 1.1rem;
            color: #333;
            font-weight: 500;
        }

        .faq-question i {
            color: #667eea;
            transition: transform 0.3s;
        }

        .faq-answer {
            padding: 0 20px;
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-out;
        }

        .faq-answer p {
            padding: 20px 0;
            color: #666;
            border-top: 1px solid #eee;
        }

        .faq-item.active .faq-answer {
            max-height: 200px;
        }

        .faq-item.active .faq-question i {
            transform: rotate(180deg);
        }

        /* CTA Section */
        .cta-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-align: center;
            padding: 80px 20px;
        }

        .cta-content {
            max-width: 800px;
            margin: 0 auto;
        }

        .cta-section h2 {
            font-size: 2.5rem;
            margin-bottom: 20px;
        }

        .cta-section p {
            font-size: 1.2rem;
            margin-bottom: 30px;
            opacity: 0.9;
        }

        .cta-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .cta-btn {
            display: inline-block;
            padding: 15px 40px;
            text-decoration: none;
            border-radius: 50px;
            font-weight: bold;
            font-size: 1.1rem;
            transition: transform 0.3s;
        }

        .cta-btn-primary {
            background: white;
            color: #667eea;
        }

        .cta-btn-secondary {
            background: transparent;
            color: white;
            border: 2px solid white;
        }

        .cta-btn:hover {
            transform: translateY(-3px);
        }

        /* Animations */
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

        /* Responsive */
        @media (max-width: 768px) {
            .page-header h1 {
                font-size: 2.5rem;
            }

            .page-header p {
                font-size: 1rem;
            }

            .section-title {
                font-size: 2rem;
            }

            .services-grid {
                grid-template-columns: 1fr;
            }

            .pricing-grid {
                grid-template-columns: 1fr;
            }

            .pricing-card.popular {
                transform: scale(1);
            }

            .pricing-card.popular:hover {
                transform: scale(1) translateY(-10px);
            }

            .process-grid::before {
                display: none;
            }

            .process-grid {
                gap: 20px;
            }

            .process-step {
                margin-bottom: 20px;
            }
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <!-- Page Header -->
    <section class="page-header">
        <h1>Our Services</h1>
        <p>Comprehensive event management solutions for your college community</p>
    </section>

    <!-- Main Services Section -->
    <section class="services-section">
        <h2 class="section-title">What We Offer</h2>
        <p class="section-subtitle">Everything you need to discover, organize, and participate in college events</p>
        
        <div class="services-grid">
            <!-- Service 1: Event Discovery -->
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-search"></i>
                </div>
                <h3>Event Discovery</h3>
                <p>Find the perfect events that match your interests with our smart discovery system.</p>
                <ul class="service-features">
                    <li><i class="fas fa-check"></i> Personalized event recommendations</li>
                    <li><i class="fas fa-check"></i> Advanced search filters</li>
                    <li><i class="fas fa-check"></i> Category-based browsing</li>
                    <li><i class="fas fa-check"></i> Calendar integration</li>
                </ul>
            </div>

            <!-- Service 2: Event Registration -->
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-ticket-alt"></i>
                </div>
                <h3>Event Registration</h3>
                <p>Seamless registration process for all types of college events.</p>
                <ul class="service-features">
                    <li><i class="fas fa-check"></i> One-click registration</li>
                    <li><i class="fas fa-check"></i> Digital tickets & QR codes</li>
                    <li><i class="fas fa-check"></i> Group registrations</li>
                    <li><i class="fas fa-check"></i> Waitlist management</li>
                </ul>
            </div>

            <!-- Service 3: Event Organization -->
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-calendar-plus"></i>
                </div>
                <h3>Event Organization</h3>
                <p>Powerful tools for students and faculty to create and manage events.</p>
                <ul class="service-features">
                    <li><i class="fas fa-check"></i> Easy event creation</li>
                    <li><i class="fas fa-check"></i> Venue booking system</li>
                    <li><i class="fas fa-check"></i> Budget management</li>
                    <li><i class="fas fa-check"></i> Volunteer coordination</li>
                </ul>
            </div>

            <!-- Service 4: Certificate Generation -->
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-certificate"></i>
                </div>
                <h3>Certificate Generation</h3>
                <p>Automatic certificate generation and distribution for event participants.</p>
                <ul class="service-features">
                    <li><i class="fas fa-check"></i> Auto-generated certificates</li>
                    <li><i class="fas fa-check"></i> Custom templates</li>
                    <li><i class="fas fa-check"></i> Digital signatures</li>
                    <li><i class="fas fa-check"></i> Easy download & sharing</li>
                </ul>
            </div>

            <!-- Service 5: Feedback & Analytics -->
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-chart-bar"></i>
                </div>
                <h3>Feedback & Analytics</h3>
                <p>Gather insights and improve future events with detailed analytics.</p>
                <ul class="service-features">
                    <li><i class="fas fa-check"></i> Post-event surveys</li>
                    <li><i class="fas fa-check"></i> Attendance tracking</li>
                    <li><i class="fas fa-check"></i> Engagement metrics</li>
                    <li><i class="fas fa-check"></i> Detailed reports</li>
                </ul>
            </div>

            <!-- Service 6: Communication Tools -->
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-bullhorn"></i>
                </div>
                <h3>Communication Tools</h3>
                <p>Stay connected with participants through integrated communication features.</p>
                <ul class="service-features">
                    <li><i class="fas fa-check"></i> Email notifications</li>
                    <li><i class="fas fa-check"></i> SMS reminders</li>
                    <li><i class="fas fa-check"></i> In-app messaging</li>
                    <li><i class="fas fa-check"></i> Announcement broadcasts</li>
                </ul>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section class="process-section">
        <h2 class="section-title">How It Works</h2>
        <p class="section-subtitle">Simple steps to get started with our services</p>
        
        <div class="process-grid">
            <div class="process-step">
                <div class="step-number">1</div>
                <h3>Create Account</h3>
                <p>Sign up with your college email to access all features</p>
            </div>
            <div class="process-step">
                <div class="step-number">2</div>
                <h3>Browse Events</h3>
                <p>Explore upcoming events based on your interests</p>
            </div>
            <div class="process-step">
                <div class="step-number">3</div>
                <h3>Register & Participate</h3>
                <p>Register for events and start participating</p>
            </div>
            <div class="process-step">
                <div class="step-number">4</div>
                <h3>Get Certificates</h3>
                <p>Receive certificates and track your achievements</p>
            </div>
        </div>
    </section>

    <!-- Pricing Section -->
    <section class="pricing-section">
        <h2 class="section-title">Pricing Plans</h2>
        <p class="section-subtitle">Choose the perfect plan for your needs</p>
        
        <div class="pricing-grid">
            <!-- Basic Plan -->
            <div class="pricing-card">
                <div class="pricing-header">
                    <h3>Student</h3>
                    <div class="price">₹0<span>/year</span></div>
                </div>
                <ul class="pricing-features">
                    <li><i class="fas fa-check"></i> Browse all events</li>
                    <li><i class="fas fa-check"></i> Register for free events</li>
                    <li><i class="fas fa-check"></i> Get participation certificates</li>
                    <li><i class="fas fa-check"></i> Basic notifications</li>
                    <li class="disabled"><i class="fas fa-times"></i> Create events</li>
                    <li class="disabled"><i class="fas fa-times"></i> Advanced analytics</li>
                </ul>
                <a href="register.php" class="pricing-btn">Get Started</a>
            </div>

            <!-- Popular Plan -->
            <div class="pricing-card popular">
                <div class="pricing-header">
                    <h3>Event Organizer</h3>
                    <div class="price">₹499<span>/year</span></div>
                </div>
                <ul class="pricing-features">
                    <li><i class="fas fa-check"></i> All Student features</li>
                    <li><i class="fas fa-check"></i> Create unlimited events</li>
                    <li><i class="fas fa-check"></i> Venue booking</li>
                    <li><i class="fas fa-check"></i> Participant management</li>
                    <li><i class="fas fa-check"></i> Certificate generation</li>
                    <li><i class="fas fa-check"></i> Basic analytics</li>
                </ul>
                <a href="register.php?plan=organizer" class="pricing-btn">Choose Plan</a>
            </div>

            <!-- Premium Plan -->
            <div class="pricing-card">
                <div class="pricing-header">
                    <h3>Department/Faculty</h3>
                    <div class="price">₹999<span>/year</span></div>
                </div>
                <ul class="pricing-features">
                    <li><i class="fas fa-check"></i> All Organizer features</li>
                    <li><i class="fas fa-check"></i> Multiple organizers</li>
                    <li><i class="fas fa-check"></i> Advanced analytics</li>
                    <li><i class="fas fa-check"></i> Custom branding</li>
                    <li><i class="fas fa-check"></i> API access</li>
                    <li><i class="fas fa-check"></i> Priority support</li>
                </ul>
                <a href="contact.php" class="pricing-btn">Contact Us</a>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="faq-section">
        <h2 class="section-title">Frequently Asked Questions</h2>
        <p class="section-subtitle">Got questions? We've got answers!</p>
        
        <div class="faq-container">
            <div class="faq-item">
                <div class="faq-question">
                    <h3>How do I register for events?</h3>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>Simply create a free account, browse through our events, and click the "Register" button on any event you're interested in. You'll receive a confirmation email with all the details.</p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <h3>Can I organize my own events?</h3>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>Yes! Students and faculty can organize events. You'll need to upgrade to the Event Organizer plan or contact us for department-level access. Once approved, you can create events, manage registrations, and generate certificates.</p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <h3>Are certificates provided for all events?</h3>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>Most events provide digital certificates to participants. The certificate availability is mentioned on each event page. You can download your certificates from your dashboard after the event.</p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <h3>How do I get a refund if I can't attend?</h3>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>For paid events, refunds are handled on a case-by-case basis. Please contact the event organizer directly or reach out to our support team for assistance with refund requests.</p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <h3>Can I collaborate with other departments?</h3>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>Absolutely! Our platform supports multi-department collaborations. You can invite co-organizers from different departments and manage events together seamlessly.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="cta-content">
            <h2>Ready to Get Started?</h2>
            <p>Join thousands of students already using our platform to discover and organize amazing events!</p>
            <div class="cta-buttons">
                <?php if(!isset($_SESSION['user_id'])): ?>
                    <a href="register.php" class="cta-btn cta-btn-primary">Sign Up Now</a>
                    <a href="contact.php" class="cta-btn cta-btn-secondary">Contact Sales</a>
                <?php else: ?>
                    <a href="events.php" class="cta-btn cta-btn-primary">Browse Events</a>
                    <a href="dashboard.php" class="cta-btn cta-btn-secondary">Go to Dashboard</a>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <script>
        // FAQ Accordion
        document.querySelectorAll('.faq-question').forEach(question => {
            question.addEventListener('click', () => {
                const faqItem = question.parentElement;
                faqItem.classList.toggle('active');
            });
        });
    </script>
</body>
</html>