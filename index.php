<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dahlia - UI/UX Designer Portfolio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="click-effect"></div>

    <div class="bg-shapes">
        <div class="shape shape-1"></div>
        <div class="shape shape-2"></div>
        <div class="shape shape-3"></div>
        <div class="shape shape-4"></div>
    </div>

    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <img src="assets/logo-dahlia-nobg.png" alt="Dahlia Logo">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#experience">Experience</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#certificates">Certificates</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#projects">Projects</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="hero-section" id="home">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6" data-aos="fade-right" data-aos-duration="1000">
                    <div class="hero-text">
                        <h1>Hi! I'm Dahlia</h1>
                        <p>A budding UI/UX Designer crafting clean, intuitive, and modern digital experiences. I turn user needs into simple, meaningful solutions. Explore my work and see how I grow with each project.</p>
                        
                        <div class="button-container">
                            <a href="#contact" class="btn btn-primary-custom">Contact Me</a>
                            <a href="assets/CV_Dahlia_Apriliyana.pdf" class="btn btn-secondary-custom" download>Download CV</a>
                        </div>
                        
                        <div class="social-icons">
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#" class="email"><i class="far fa-envelope"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-left" data-aos-duration="1000" data-aos-delay="200">
                    <div class="profile-container">
                        <img src="assets/dahlia-nobg.png" alt="Dahlia Profile" class="profile-image">
                        
                        <div class="skill-cards-container">
                            <div class="skill-card skill-card-1">
                                <div class="skill-icon">
                                    <i class="fab fa-figma"></i>
                                </div>
                                <h6>Figma</h6>
                            </div>
                            
                            <div class="skill-card skill-card-2">
                                <div class="skill-icon">
                                    <i class="fas fa-pencil-ruler"></i>
                                </div>
                                <h6>Prototyping</h6>
                            </div>
                            
                            <div class="skill-card skill-card-3">
                                <div class="skill-icon">
                                    <i class="fas fa-palette"></i>
                                </div>
                                <h6>Wireframing</h6>
                            </div>
                            
                            <div class="skill-card skill-card-4">
                                <div class="skill-icon">
                                    <i class="fas fa-font"></i>
                                </div>
                                <h6>Typography</h6>
                            </div>
                            
                            <div class="skill-card skill-card-5">
                                <div class="skill-icon">
                                    <i class="fas fa-users"></i>
                                </div>
                                <h6>User Research</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="skills-marquee-section">
        <div class="marquee-container">
            <div class="marquee-content">
                <div class="skill-item">
                    <i class="fab fa-html5 skill-icon-marquee"></i>
                    <span>HTML5</span>
                </div>
                <div class="skill-item">
                    <i class="fab fa-css3-alt skill-icon-marquee"></i>
                    <span>CSS3</span>
                </div>
                <div class="skill-item">
                    <i class="fab fa-js skill-icon-marquee"></i>
                    <span>JavaScript</span>
                </div>
                <div class="skill-item">
                    <i class="fab fa-bootstrap skill-icon-marquee"></i>
                    <span>Bootstrap</span>
                </div>
                <div class="skill-item">
                    <i class="fab fa-figma skill-icon-marquee"></i>
                    <span>Figma</span>
                </div>
                <div class="skill-item">
                    <i class="fas fa-database skill-icon-marquee"></i>
                    <span>MySQL</span>
                </div>
                <div class="skill-item">
                    <i class="fab fa-php skill-icon-marquee"></i>
                    <span>PHP</span>
                </div>
                <div class="skill-item">
                    <i class="fas fa-search skill-icon-marquee"></i>
                    <span>User Research</span>
                </div>
                <div class="skill-item">
                    <i class="fas fa-pencil-ruler skill-icon-marquee"></i>
                    <span>Wireframing</span>
                </div>
                <div class="skill-item">
                    <i class="fas fa-cube skill-icon-marquee"></i>
                    <span>Prototyping</span>
                </div>
                <div class="skill-item">
                    <i class="fas fa-clipboard-check skill-icon-marquee"></i>
                    <span>Usability Testing</span>
                </div>
                <div class="skill-item">
                    <i class="fas fa-palette skill-icon-marquee"></i>
                    <span>Interaction & Visual Design</span>
                </div>
                <div class="skill-item">
                    <i class="fas fa-sitemap skill-icon-marquee"></i>
                    <span>Information Architecture</span>
                </div>
                <div class="skill-item">
                    <i class="fas fa-lightbulb skill-icon-marquee"></i>
                    <span>Design Thinking</span>
                </div>
                <div class="skill-item">
                    <i class="fas fa-flag skill-icon-marquee"></i>
                    <span>Leadership</span>
                </div>
                <div class="skill-item">
                    <i class="fas fa-users skill-icon-marquee"></i>
                    <span>Team Collaboration</span>
                </div>
                <div class="skill-item">
                    <i class="fas fa-puzzle-piece skill-icon-marquee"></i>
                    <span>Problem Solving</span>
                </div>
                <div class="skill-item">
                    <i class="fas fa-clock skill-icon-marquee"></i>
                    <span>Time Management</span>
                </div>
                <div class="skill-item">
                    <i class="fas fa-sync-alt skill-icon-marquee"></i>
                    <span>Adaptability</span>
                </div>
                <div class="skill-item">
                    <i class="fas fa-comments skill-icon-marquee"></i>
                    <span>Communication</span>
                </div>
                <div class="skill-item">
                    <i class="fab fa-html5 skill-icon-marquee"></i>
                    <span>HTML5</span>
                </div>
                <div class="skill-item">
                    <i class="fab fa-css3-alt skill-icon-marquee"></i>
                    <span>CSS3</span>
                </div>
                <div class="skill-item">
                    <i class="fab fa-js skill-icon-marquee"></i>
                    <span>JavaScript</span>
                </div>
                <div class="skill-item">
                    <i class="fab fa-bootstrap skill-icon-marquee"></i>
                    <span>Bootstrap</span>
                </div>
                <div class="skill-item">
                    <i class="fab fa-figma skill-icon-marquee"></i>
                    <span>Figma</span>
                </div>
                <div class="skill-item">
                    <i class="fas fa-database skill-icon-marquee"></i>
                    <span>MySQL</span>
                </div>
                <div class="skill-item">
                    <i class="fab fa-php skill-icon-marquee"></i>
                    <span>PHP</span>
                </div>
                <div class="skill-item">
                    <i class="fas fa-search skill-icon-marquee"></i>
                    <span>User Research</span>
                </div>
                <div class="skill-item">
                    <i class="fas fa-pencil-ruler skill-icon-marquee"></i>
                    <span>Wireframing</span>
                </div>
                <div class="skill-item">
                    <i class="fas fa-cube skill-icon-marquee"></i>
                    <span>Prototyping</span>
                </div>
                <div class="skill-item">
                    <i class="fas fa-clipboard-check skill-icon-marquee"></i>
                    <span>Usability Testing</span>
                </div>
                <div class="skill-item">
                    <i class="fas fa-palette skill-icon-marquee"></i>
                    <span>Interaction & Visual Design</span>
                </div>
                <div class="skill-item">
                    <i class="fas fa-sitemap skill-icon-marquee"></i>
                    <span>Information Architecture</span>
                </div>
                <div class="skill-item">
                    <i class="fas fa-lightbulb skill-icon-marquee"></i>
                    <span>Design Thinking</span>
                </div>
                <div class="skill-item">
                    <i class="fas fa-flag skill-icon-marquee"></i>
                    <span>Leadership</span>
                </div>
                <div class="skill-item">
                    <i class="fas fa-users skill-icon-marquee"></i>
                    <span>Team Collaboration</span>
                </div>
                <div class="skill-item">
                    <i class="fas fa-puzzle-piece skill-icon-marquee"></i>
                    <span>Problem Solving</span>
                </div>
                <div class="skill-item">
                    <i class="fas fa-clock skill-icon-marquee"></i>
                    <span>Time Management</span>
                </div>
                <div class="skill-item">
                    <i class="fas fa-sync-alt skill-icon-marquee"></i>
                    <span>Adaptability</span>
                </div>
                <div class="skill-item">
                    <i class="fas fa-comments skill-icon-marquee"></i>
                    <span>Communication</span>
                </div>
            </div>
        </div>
    </div>

    <section id="about">
        <div class="container">
            <h2 class="section-title" data-aos="fade-up">About Me</h2>
            <div class="row align-items-center">
                <div class="col-lg-4" data-aos="fade-right" data-aos-duration="800">
                    <div class="about-image-container">
                        <img src="assets/dahlia-aboutme.png" alt="Dahlia Profile" class="about-image">
                    </div>
                </div>
                <div class="col-lg-8" data-aos="fade-left" data-aos-duration="800" data-aos-delay="200">
                    <div class="about-text-content">
                        <p>As a budding UI/UX Designer, I focus on creating clean, intuitive, and modern digital experiences. I'm advanced in Figma and experienced in user research, wireframing, prototyping, and usability testing.</p>
                        <p>I also have basic front-end skills (HTML, Bootstrap CSS, PHP Native) to support smooth collaboration with developers. Always learning and growing, I strive to deliver functional, engaging, and valuable design solutions.</p>
                        
                        <div class="about-highlights" data-aos="fade-up" data-aos-duration="800" data-aos-delay="400">
                            <div class="highlight-item">
                                <div class="highlight-icon">
                                    <i class="fas fa-palette"></i>
                                </div>
                                <div class="highlight-text">Creative Design</div>
                            </div>
                            <div class="highlight-item">
                                <div class="highlight-icon">
                                    <i class="fas fa-users"></i>
                                </div>
                                <div class="highlight-text">User-Centered</div>
                            </div>
                            <div class="highlight-item">
                                <div class="highlight-icon">
                                    <i class="fas fa-rocket"></i>
                                </div>
                                <div class="highlight-text">Modern & Clean</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="experience">
        <div class="container">
            <h2 class="section-title" data-aos="fade-up">Experience</h2>
            <div class="experience-container">
                <div class="experience-card" data-aos="fade-up" data-aos-duration="800">
                    <div class="timeline-dot"></div>
                    <div class="glass-card experience-content">
                        <div class="experience-date">Jan 2026 – Mar 2026</div>
                        <div class="experience-header">
                            <div class="experience-icon">
                                <img src="assets/logo-ads.png" alt="ADS Logo">
                            </div>
                            <div class="experience-details">
                                <h5>UI/UX Designer Intern at PT Arus Digital Sinergi</h5>
                                <p class="text-muted">Tanjung Pinang, Riau Island</p>
                                <ul class="experience-list">
                                    <li>Redesigned the company profile website, improving navigation clarity and visual consistency, resulting in an estimated 20–30% increase in usability.</li>
                                    <li>Developed an admin dashboard interface to streamline content management workflows and reduce manual update complexity.</li>
                                    <li>Delivered 20+ screens and 10+ reusable components from wireframing to high-fidelity prototypes using Figma.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="experience-card" data-aos="fade-up" data-aos-duration="800">
                    <div class="timeline-dot"></div>
                    <div class="glass-card experience-content">
                        <div class="experience-date">Feb 2024 – Present</div>
                        <div class="experience-header">
                            <div class="experience-icon">
                                <img src="assets/logo-lab.png" alt="Laboratory Logo">
                            </div>
                            <div class="experience-details">
                                <h5>Laboratory Assistant at Department of Informatics</h5>
                                <p class="text-muted">Universitas Pembangunan Nasional "Veteran" Yogyakarta</p>
                                <ul class="experience-list">
                                    <li>Facilitated hands-on learning for ±130 students each semester in Web Development, Database, and Software Engineering courses through structured practice sessions.</li>
                                    <li>Enhanced class performance by ~30–35% through proactive guidance and learning support.</li>
                                    <li>Maintained real-time troubleshooting during labs, resolving 95–98% technical issues to ensure smooth session execution.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="experience-card" data-aos="fade-up" data-aos-duration="800" data-aos-delay="100">
                    <div class="timeline-dot"></div>
                    <div class="glass-card experience-content">
                        <div class="experience-date">Feb 2024 – May 2025</div>
                        <div class="experience-header">
                            <div class="experience-icon">
                                <img src="assets/logo-bem.png" alt="BEM Logo">
                            </div>
                            <div class="experience-details">
                                <h5>Secretary Staff at BEM Faculty of Industrial Technology</h5>
                                <p class="text-muted">Universitas Pembangunan Nasional "Veteran" Yogyakarta</p>
                                <ul class="experience-list">
                                    <li>Created and managed 200+ official documents including room permits, event requests, MoU drafts, and sponsorship letters.</li>
                                    <li>Developed 2 large-scale program proposals and 2 final responsibility reports (LPJ) with 100% compliance to campus SOP.</li>
                                    <li>Coordinated documentation and communication flow across 7–10 student organizations, contributing to 40–50% increase in student participation on faculty events.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="experience-card" data-aos="fade-up" data-aos-duration="800" data-aos-delay="200">
                    <div class="timeline-dot"></div>
                    <div class="glass-card experience-content">
                        <div class="experience-date">Jan 2023 – Apr 2023</div>
                        <div class="experience-header">
                            <div class="experience-icon">
                                <img src="assets/logo-omah-kreasi.png" alt="Omah Kreasi Logo">
                            </div>
                            <div class="experience-details">
                                <h5>Social Media Creative at Omah Kreasi</h5>
                                <p class="text-muted">Bantul, Yogyakarta</p>
                                <ul class="experience-list">
                                    <li>Designed 50+ promotional visuals and product showcase materials for e-commerce & TikTok Shop.</li>
                                    <li>Improved social engagement and catalog visibility by 35–40% through consistent branding campaigns.</li>
                                    <li>Contributed to ~20–25% follower growth in 3 months with content optimization and audience analysis.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="experience-card" data-aos="fade-up" data-aos-duration="800" data-aos-delay="300">
                    <div class="timeline-dot"></div>
                    <div class="glass-card experience-content">
                        <div class="experience-date">Jul 2022 – Dec 2022</div>
                        <div class="experience-header">
                            <div class="experience-icon">
                                <img src="assets/logo-nutrifood.png" alt="Nutrifood Logo">
                            </div>
                            <div class="experience-details">
                                <h5>Maintenance Data Support at PT Nutrifood Indonesia</h5>
                                <p class="text-muted">Bekasi, West Java</p>
                                <ul class="experience-list">
                                    <li>Processed and verified maintenance operational data using Excel improving accuracy of internal reporting.</li>
                                    <li>Collaborated in a team of 4 to develop CodeIgniter dashboard for monitoring (project in progress).</li>
                                    <li>Proposed automation initiatives estimated to reduce manual reporting duration by up to 50% once fully implemented.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="certificates">
        <div class="container">
            <h2 class="section-title" data-aos="fade-up">Certificates</h2>
            
            <div class="certificates-tabs" data-aos="fade-up" data-aos-duration="800">
                <button class="certificates-tab active" data-tab="awards">Awards</button>
                <button class="certificates-tab" data-tab="certifications">Certifications</button>
            </div>
            
            <div class="certificates-content active" id="awards-content">
                <div class="certificates-container">
                    <div class="certificate-card" data-aos="zoom-in" data-aos-duration="800">
                        <div class="certificate-image" data-certificate="sertifikat-mia.png">
                            <img src="assets/sertifikat-mia.png" alt="Achievement Certificate – MIA UI/UX Participant">
                        </div>
                        <div class="certificate-content">
                            <h4 class="certificate-title">MIA UI/UX Participant 2025</h4>
                            <div class="certificate-issuer">
                                <i class="fas fa-university"></i>
                                Universitas Pembangunan Nasional "Veteran" Jakarta
                            </div>
                            <div class="certificate-meta">
                                <div class="certificate-meta-item">
                                    <i class="fas fa-id-badge"></i>
                                    <span class="certificate-id">4359.422/UN61/STF/FIK/2025</span>
                                </div>
                                <div class="certificate-meta-item">
                                    <i class="far fa-calendar-alt"></i>
                                    <span>Issued: November 2025</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="certificate-card" data-aos="zoom-in" data-aos-duration="800">
                        <div class="certificate-image" data-certificate="sertifikat-luminux.png">
                            <img src="assets/sertifikat-luminux.png" alt="Achievement Certificate – 1st Runner-Up UI/UX Luminux 2025">
                        </div>
                        <div class="certificate-content">
                            <h4 class="certificate-title">1st Runner-Up UI/UX Luminux</h4>
                            <div class="certificate-issuer">
                                <i class="fas fa-university"></i>
                                Universitas Negeri Surabaya
                            </div>
                            <div class="certificate-meta">
                                <div class="certificate-meta-item">
                                    <i class="fas fa-id-badge"></i>
                                    <span class="certificate-id">149879 /UN38.9/KM.10.04/2025</span>
                                </div>
                                <div class="certificate-meta-item">
                                    <i class="far fa-calendar-alt"></i>
                                    <span>Issued: October 2025</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="certificate-card" data-aos="zoom-in" data-aos-duration="800" data-aos-delay="100">
                        <div class="certificate-image" data-certificate="sertifikat-techfest.jpeg">
                            <img src="assets/sertifikat-techfest.jpeg" alt="Participation Certificate – Techfest UI/UX 2025">
                        </div>
                        <div class="certificate-content">
                            <h4 class="certificate-title">Techfest UI/UX Participant</h4>
                            <div class="certificate-issuer">
                                <i class="fas fa-university"></i>
                                Bina Nusantara University
                            </div>
                            <div class="certificate-meta">
                                <div class="certificate-meta-item">
                                    <i class="fas fa-id-badge"></i>
                                    <span class="certificate-id">Not Included</span>
                                </div>
                                <div class="certificate-meta-item">
                                    <i class="far fa-calendar-alt"></i>
                                    <span>Issued: July 2025</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="certificates-content" id="certifications-content">
                <div class="certificates-container">
                    <div class="certificate-card" data-aos="zoom-in" data-aos-duration="800">
                        <div class="certificate-image" data-certificate="sertifikat-bnsp.png">
                            <img src="assets/sertifikat-bnsp.png" alt="Junior Web Developer Certification">
                        </div>
                        <div class="certificate-content">
                            <h4 class="certificate-title">Junior Web Developer</h4>
                            <div class="certificate-issuer">
                                <i class="fas fa-certificate"></i>
                                Badan Nasional Sertifikasi Profesi
                            </div>
                            <div class="certificate-meta">
                                <div class="certificate-meta-item">
                                    <i class="fas fa-id-badge"></i>
                                    <span class="certificate-id">62090 2513 3 0154225 2025</span>
                                </div>
                                <div class="certificate-meta-item">
                                    <i class="far fa-calendar-alt"></i>
                                    <span>Issued: September 2025</span>
                                </div>
                                <div class="certificate-meta-item">
                                    <i class="fas fa-hourglass-end"></i>
                                    <span>Expires: September 2028</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="certificate-modal" id="certificateModal">
        <div class="certificate-modal-content">
            <span class="certificate-modal-close">&times;</span>
            <img src="" alt="Certificate" class="certificate-modal-img" id="certificateModalImg">
        </div>
    </div>

    <section id="projects">
        <div class="container">
            <h2 class="section-title" data-aos="fade-up">Projects</h2>
            <div class="projects-container">
                <div class="project-card" data-aos="fade-up" data-aos-duration="800" data-aos-delay="100">
                    <div class="project-image">
                        <img src="assets/mockup-NafasKu.png" alt="NafasKu – Asthma & Environmental Monitoring App">
                    </div>
                    <div class="project-content">
                        <h4 class="project-title">NafasKu – Asthma & Environmental Monitoring App</h4>
                        <p class="project-description">Developed an app to monitor air quality and user's asthma health. Delivered personalized recommendations, exercise tracking, and alerts to help users prevent asthma attacks.</p>
                        <div class="project-tech">
                            <span class="tech-tag">Figma</span>
                            <span class="tech-tag">Health Tech</span>
                            <span class="tech-tag">Data Visualization</span>
                        </div>
                        <div class="project-actions">
                            <a href="https://rebrand.ly/ef9e2c" class="btn-prototype" target="_blank">
                                <i class="fas fa-external-link-alt"></i>
                                Live Prototype
                            </a>
                        </div>
                    </div>
                </div>

                <div class="project-card" data-aos="fade-up" data-aos-duration="800" data-aos-delay="200">
                    <div class="project-image">
                        <img src="assets/mockup-SOBAT.png" alt="SOBAT – Educational Game">
                    </div>
                    <div class="project-content">
                        <h4 class="project-title">SOBAT – Educational Game</h4>
                        <p class="project-description">Created a gamified learning experience focused on preserving Indonesian culture for children with learning disorders. Designed accessible and engaging interfaces tailored to special needs users.</p>
                        <div class="project-tech">
                            <span class="tech-tag">Figma</span>
                            <span class="tech-tag">Mobile UI</span>
                            <span class="tech-tag">Gamification</span>
                        </div>
                        <div class="project-actions">
                            <a href="https://rebrand.ly/d4a487" class="btn-prototype" target="_blank">
                                <i class="fas fa-external-link-alt"></i>
                                Live Prototype
                            </a>
                        </div>
                    </div>
                </div>

                <div class="project-card" data-aos="fade-up" data-aos-duration="800" data-aos-delay="100">
                    <div class="project-image">
                        <i class="fa-solid fa-image"></i>
                    </div>
                    <div class="project-content">
                        <h4 class="project-title">Toko Pojok – Cashier & Inventory System</h4>
                        <p class="project-description">Developed responsive UI/UX design for a retail system managing product inventory and sales at Toko Pojok Mundhak Kencono. Streamlined product tracking and checkout process, enhancing operational efficiency.</p>
                        <div class="project-tech">
                            <span class="tech-tag">Figma</span>
                            <span class="tech-tag">UI Design</span>
                            <span class="tech-tag">User Research</span>
                        </div>
                        <div class="project-actions">
                            <a href="https://rebrand.ly/poxbw5m" class="btn-prototype" target="_blank">
                                <i class="fas fa-external-link-alt"></i>
                                Live Prototype
                            </a>
                        </div>
                    </div>
                </div>

                <div class="project-card" data-aos="fade-up" data-aos-duration="800" data-aos-delay="0">
                    <div class="project-image">
                        <i class="fa-solid fa-image"></i>
                    </div>
                    <div class="project-content">
                        <h4 class="project-title">SIP – Employee Management & Attendance System</h4>
                        <p class="project-description">Designed a user-friendly interface for a company HR system, including a smart attendance tracker that records location and time. Improved employee experience and simplified HR monitoring through intuitive dashboards.</p>
                        <div class="project-tech">
                            <span class="tech-tag">Figma</span>
                            <span class="tech-tag">UI/UX Design</span>
                            <span class="tech-tag">Prototyping</span>
                        </div>
                        <div class="project-actions">
                            <a href="https://rb.gy/vm7ir3" class="btn-prototype" target="_blank">
                                <i class="fas fa-external-link-alt"></i>
                                Live Prototype
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="contact">
        <div class="container">
            <h2 class="section-title" data-aos="fade-up">Contact Me</h2>
            <div class="contact-container">
                <div class="contact-info-wrapper">
                    <div class="contact-info" data-aos="fade-right" data-aos-duration="800">
                        <div class="contact-item" onclick="window.location.href='mailto:dahliaapriliyana@gmail.com'">
                            <div class="contact-icon">
                                <i class="far fa-envelope"></i>
                            </div>
                            <div class="contact-details">
                                <h5>Email</h5>
                                <p>dahliaapriliyana@gmail.com</p>
                            </div>
                        </div>
                        <div class="contact-item" onclick="window.location.href='https://wa.me/6285741571358'">
                            <div class="contact-icon">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div class="contact-details">
                                <h5>Phone</h5>
                                <p>+62857 4157 1358</p>
                            </div>
                        </div>
                        <div class="contact-item" onclick="window.location.href='https://www.linkedin.com/in/dahlia-apriliyana'">
                            <div class="contact-icon">
                                <i class="fab fa-linkedin-in"></i>
                            </div>
                            <div class="contact-details">
                                <h5>LinkedIn</h5>
                                <p>linkedin.com/in/dahlia-apriliyana</p>
                            </div>
                        </div>
                    </div>
                    <div class="contact-form" data-aos="fade-left" data-aos-duration="800" data-aos-delay="200">
                        <div class="glass-card">
                            <form id="contact-form">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <input type="text" class="form-control" id="name" name="from_name" placeholder="Your Name" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <input type="email" class="form-control" id="email" name="reply_to" placeholder="Your Email" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <input type="text" class="form-control" id="subject" name="subject" placeholder="Subject" required>
                                </div>
                                <div class="mb-3">
                                    <textarea class="form-control" id="message" name="message" rows="5" placeholder="Your Message" required></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary-custom">Send Message</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <p>&copy; 2026 Dahlia. All Rights Reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@emailjs/browser@3/dist/email.min.js"></script>
    <script src="script.js"></script>
</body>
</html>