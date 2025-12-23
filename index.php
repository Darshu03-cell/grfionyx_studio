<?php
/**
 * Grafionyx Studio - Main Index Page
 * Professional Digital Agency Website
 */

include 'includes/header.php';
?>

    <!-- ========================================
         HERO SECTION
         ======================================== -->
    <section class="hero" id="home">
        <div class="section-container">
            <div class="hero-content">
                <h1>
                    Transform Your <span class="highlight">Digital Vision</span> Into Reality
                </h1>
                <p>
                    We are a creative digital agency specializing in cutting-edge solutions 
                    for modern businesses. From strategic marketing to stunning design, 
                    we deliver excellence at every step.
                </p>
                <div class="hero-buttons">
                    <a href="#contact" class="btn btn-primary btn-lg">
                        Get Started Today
                    </a>
                    <a href="#services" class="btn btn-outline btn-lg">
                        Explore Services
                    </a>
                </div>
            </div>
        </div>
        <div class="scroll-indicator">
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 5v14M5 12l7 7 7-7" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
    </section>

    <!-- ========================================
         ABOUT SECTION
         ======================================== -->
    <section class="about" id="about">
        <div class="section-container">
            <div class="section-title">
                <div class="section-divider"></div>
                <h2>About Grafionyx Studio</h2>
                <p>Discover who we are and what drives our passion for digital excellence</p>
            </div>

            <div class="about-grid">
                <div class="about-content scroll-animate slide-left">
                    <h3>Who We Are</h3>
                    <p>
                        Grafionyx Studio is a forward-thinking digital agency dedicated to transforming 
                        businesses through innovative solutions and creative excellence. With a team of 
                        talented professionals, we combine strategic thinking with technical expertise 
                        to deliver outstanding results.
                    </p>
                    <p>
                        Since our founding, we've worked with hundreds of clients across various industries, 
                        helping them achieve their digital goals and exceed their expectations. Our commitment 
                        to quality, innovation, and client satisfaction sets us apart.
                    </p>
                    <p>
                        We believe in building long-term partnerships with our clients, understanding their 
                        unique challenges, and providing tailored solutions that drive real business growth 
                        and measurable success.
                    </p>
                    <a href="#contact" class="btn btn-primary" style="margin-top: var(--spacing-lg);">
                        Let's Work Together
                    </a>
                </div>

                <div class="about-image scroll-animate slide-right">
                    <span class="about-image-placeholder">🎨</span>
                </div>
            </div>

            <div class="about-stats">
                <div class="stat scroll-animate scale">
                    <div class="stat-number">500</div>
                    <div class="stat-label">Projects Completed</div>
                </div>
                <div class="stat scroll-animate scale">
                    <div class="stat-number">200</div>
                    <div class="stat-label">Happy Clients</div>
                </div>
                <div class="stat scroll-animate scale">
                    <div class="stat-number">10</div>
                    <div class="stat-label">Years Experience</div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================
         SERVICES SECTION
         ======================================== -->
    <section class="services" id="services">
        <div class="section-container">
            <div class="section-title">
                <div class="section-divider"></div>
                <h2>Our Services</h2>
                <p>Comprehensive digital solutions tailored to your business needs</p>
            </div>

            <div class="services-grid">
                <!-- Digital Marketing -->
                <div class="service-card scroll-animate">
                    <div class="service-icon">📊</div>
                    <h3>Digital Marketing</h3>
                    <p>
                        Boost your online presence with our strategic digital marketing services. 
                        We create data-driven campaigns that increase visibility, engagement, 
                        and conversions across all digital channels.
                    </p>
                    <ul style="margin-bottom: var(--spacing-lg); color: var(--text-light); font-size: 0.9rem;">
                        <li>✓ SEO Optimization</li>
                        <li>✓ Social Media Marketing</li>
                        <li>✓ Content Marketing</li>
                        <li>✓ PPC Advertising</li>
                    </ul>
                    <a href="#contact" class="service-link">
                        Get Started <span>→</span>
                    </a>
                </div>

                <!-- Graphic Design -->
                <div class="service-card scroll-animate">
                    <div class="service-icon">🎨</div>
                    <h3>Graphic Design</h3>
                    <p>
                        Create stunning visual content that captures attention and communicates 
                        your brand message effectively. Our designers craft unique, memorable designs 
                        that resonate with your audience.
                    </p>
                    <ul style="margin-bottom: var(--spacing-lg); color: var(--text-light); font-size: 0.9rem;">
                        <li>✓ Logo Design</li>
                        <li>✓ Brand Identity</li>
                        <li>✓ Print Design</li>
                        <li>✓ Packaging Design</li>
                    </ul>
                    <a href="#contact" class="service-link">
                        Get Started <span>→</span>
                    </a>
                </div>

                <!-- UI/UX Design -->
                <div class="service-card scroll-animate">
                    <div class="service-icon">🎯</div>
                    <h3>UI/UX Design</h3>
                    <p>
                        Design intuitive and beautiful user experiences that delight users. 
                        We focus on user-centered design principles to create interfaces that 
                        are both functional and visually appealing.
                    </p>
                    <ul style="margin-bottom: var(--spacing-lg); color: var(--text-light); font-size: 0.9rem;">
                        <li>✓ User Research</li>
                        <li>✓ Wireframing</li>
                        <li>✓ Prototyping</li>
                        <li>✓ Usability Testing</li>
                    </ul>
                    <a href="#contact" class="service-link">
                        Get Started <span>→</span>
                    </a>
                </div>

                <!-- Mobile App Development -->
                <div class="service-card scroll-animate">
                    <div class="service-icon">📱</div>
                    <h3>Mobile App Development</h3>
                    <p>
                        Build powerful, scalable mobile applications that engage users and drive 
                        business growth. We develop native and cross-platform apps that deliver 
                        exceptional performance and user experience.
                    </p>
                    <ul style="margin-bottom: var(--spacing-lg); color: var(--text-light); font-size: 0.9rem;">
                        <li>✓ iOS Development</li>
                        <li>✓ Android Development</li>
                        <li>✓ Cross-Platform Apps</li>
                        <li>✓ App Maintenance</li>
                    </ul>
                    <a href="#contact" class="service-link">
                        Get Started <span>→</span>
                    </a>
                </div>

                <!-- Website Development -->
                <div class="service-card scroll-animate">
                    <div class="service-icon">🌐</div>
                    <h3>Website Development</h3>
                    <p>
                        Create responsive, fast-loading websites that convert visitors into customers. 
                        We build modern web solutions using the latest technologies and best practices 
                        for maximum impact.
                    </p>
                    <ul style="margin-bottom: var(--spacing-lg); color: var(--text-light); font-size: 0.9rem;">
                        <li>✓ Responsive Design</li>
                        <li>✓ E-Commerce Solutions</li>
                        <li>✓ CMS Development</li>
                        <li>✓ Web Optimization</li>
                    </ul>
                    <a href="#contact" class="service-link">
                        Get Started <span>→</span>
                    </a>
                </div>

                <!-- Branding -->
                <div class="service-card scroll-animate">
                    <div class="service-icon">✨</div>
                    <h3>Branding Strategy</h3>
                    <p>
                        Build a strong, consistent brand identity that stands out in the market. 
                        We develop comprehensive branding strategies that reflect your values and 
                        resonate with your target audience.
                    </p>
                    <ul style="margin-bottom: var(--spacing-lg); color: var(--text-light); font-size: 0.9rem;">
                        <li>✓ Brand Strategy</li>
                        <li>✓ Visual Identity</li>
                        <li>✓ Brand Guidelines</li>
                        <li>✓ Messaging</li>
                    </ul>
                    <a href="#contact" class="service-link">
                        Get Started <span>→</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================
         WHY CHOOSE US SECTION
         ======================================== -->
    <section class="why-choose" id="why-choose">
        <div class="section-container">
            <div class="section-title">
                <div class="section-divider"></div>
                <h2>Why Choose Grafionyx Studio</h2>
                <p>Partner with the experts who deliver results that matter</p>
            </div>

            <div class="why-grid">
                <div class="why-image scroll-animate">
                    <span class="why-image-placeholder">💡</span>
                </div>

                <div class="why-features">
                    <div class="feature scroll-animate slide-right">
                        <div class="feature-icon">🚀</div>
                        <div class="feature-content">
                            <h4>Proven Track Record</h4>
                            <p>With over a decade of experience, we've successfully delivered 500+ projects for diverse clients worldwide.</p>
                        </div>
                    </div>

                    <div class="feature scroll-animate slide-right">
                        <div class="feature-icon">👥</div>
                        <div class="feature-content">
                            <h4>Expert Team</h4>
                            <p>Our talented team of designers, developers, and strategists are dedicated to excellence and innovation.</p>
                        </div>
                    </div>

                    <div class="feature scroll-animate slide-right">
                        <div class="feature-icon">⚡</div>
                        <div class="feature-content">
                            <h4>Fast Turnaround</h4>
                            <p>We work efficiently without compromising quality, delivering projects on time and within budget.</p>
                        </div>
                    </div>

                    <div class="feature scroll-animate slide-right">
                        <div class="feature-icon">🔍</div>
                        <div class="feature-content">
                            <h4>Custom Solutions</h4>
                            <p>Every project is unique. We create customized solutions tailored to your specific business needs.</p>
                        </div>
                    </div>

                    <div class="feature scroll-animate slide-right">
                        <div class="feature-icon">📈</div>
                        <div class="feature-content">
                            <h4>Results-Driven</h4>
                            <p>We focus on measurable outcomes, helping you achieve your business goals through data-driven strategies.</p>
                        </div>
                    </div>

                    <div class="feature scroll-animate slide-right">
                        <div class="feature-icon">🤝</div>
                        <div class="feature-content">
                            <h4>Long-Term Partnership</h4>
                            <p>We build lasting relationships with our clients, providing ongoing support and strategic guidance.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================
         CONTACT SECTION
         ======================================== -->
    <section class="contact" id="contact">
        <div class="section-container">
            <div class="contact-title scroll-animate">
                <div class="section-divider"></div>
                <h2>Let's Create Something Amazing</h2>
            </div>

            <div class="contact-description scroll-animate">
                Have a project in mind? We'd love to hear about it. Get in touch with us today 
                and let's discuss how we can help transform your vision into reality.
            </div>

            <form id="contact-form" class="contact-form scroll-animate" method="POST">
                <div class="form-group">
                    <label for="name">Your Name *</label>
                    <input 
                        type="text" 
                        id="name" 
                        name="name" 
                        placeholder="John Doe" 
                        required 
                        aria-required="true"
                    >
                </div>

                <div class="form-group">
                    <label for="email">Your Email *</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        placeholder="john@example.com" 
                        required 
                        aria-required="true"
                    >
                </div>

                <div class="form-group">
                    <label for="subject">Subject</label>
                    <input 
                        type="text" 
                        id="subject" 
                        name="subject" 
                        placeholder="Tell us what it's about" 
                        value="Website Inquiry"
                    >
                </div>

                <div class="form-group">
                    <label for="message">Message *</label>
                    <textarea 
                        id="message" 
                        name="message" 
                        placeholder="Tell us about your project..." 
                        required 
                        aria-required="true"
                    ></textarea>
                </div>

                <div class="contact-buttons">
                    <button type="submit" class="btn btn-primary btn-lg">
                        Send Message
                    </button>
                    <button type="reset" class="btn btn-secondary btn-lg">
                        Clear Form
                    </button>
                </div>
            </form>

            <div class="contact-info scroll-animate">
                <div class="contact-item">
                    <h4>📧 Email</h4>
                    <p><a href="mailto:info@grafionyx.com">info@grafionyx.com</a></p>
                </div>
                <div class="contact-item">
                    <h4>📞 Phone</h4>
                    <p><a href="tel:+1234567890">+1 (234) 567-890</a></p>
                </div>
                <div class="contact-item">
                    <h4>📍 Address</h4>
                    <p>123 Digital Avenue<br>Tech City, TC 12345</p>
                </div>
            </div>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>
