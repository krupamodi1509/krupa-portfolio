
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Krupa Modi | Software Developer</title>
    <meta name="description" content="Krupa Modi is a PHP Laravel and Full Stack Developer specializing in backend systems, Shopify applications and modern web development.">

    <style>
        :root {
            --bg: #090b12;
            --surface: #111521;
            --surface-light: #171d2c;
            --text: #f5f5fa;
            --muted: #9ca5b7;
            --purple: #a78bfa;
            --blue: #67d5ff;
            --border: rgba(255,255,255,.09);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 85px;
        }

        body {
            background: var(--bg);
            color: var(--text);
            font-family: Inter, Arial, sans-serif;
            line-height: 1.7;
            overflow-x: hidden;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .container {
            width: min(1120px, 90%);
            margin: auto;
        }

        /* Navigation */

        header {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(9,11,18,.88);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border);
        }

        nav {
            min-height: 76px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .logo {
            font-size: 23px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .logo span {
            color: var(--purple);
        }

        .nav-links {
            display: flex;
            gap: 28px;
            list-style: none;
        }

        .nav-links a {
            color: var(--muted);
            font-size: 13px;
            transition: .3s;
        }

        .nav-links a:hover {
            color: var(--purple);
        }

        .nav-contact {
            border: 1px solid var(--purple);
            padding: 9px 17px;
            border-radius: 30px;
            font-size: 13px;
            transition: .3s;
        }

        .nav-contact:hover {
            background: var(--purple);
            color: #090b12;
        }

        /* Hero */

        .hero {
            min-height: 660px;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        .glow {
            position: absolute;
            width: 480px;
            height: 480px;
            border-radius: 50%;
            background: rgba(139,92,246,.13);
            filter: blur(110px);
            right: -120px;
            top: 60px;
            pointer-events: none;
        }

        .hero-content {
            position: relative;
            z-index: 1;
            max-width: 850px;
        }

        .availability {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: #b8c4d8;
            background: rgba(255,255,255,.04);
            border: 1px solid var(--border);
            border-radius: 40px;
            padding: 8px 15px;
            font-size: 12px;
            margin-bottom: 30px;
        }

        .dot {
            width: 8px;
            height: 8px;
            background: #65db9a;
            border-radius: 50%;
            box-shadow: 0 0 12px #65db9a;
        }

        .eyebrow {
            color: var(--purple);
            font-size: 13px;
            letter-spacing: 3px;
            text-transform: uppercase;
            font-weight: 700;
        }

        h1 {
            font-size: clamp(43px, 7vw, 82px);
            line-height: 1.08;
            letter-spacing: -4px;
            margin: 22px 0;
        }

        h1 span {
            background: linear-gradient(100deg, #a78bfa, #67d5ff);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
        }

        .hero-description {
            max-width: 660px;
            color: var(--muted);
            font-size: 17px;
            margin-bottom: 32px;
        }

        .buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 13px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 13px 22px;
            border-radius: 8px;
            background: linear-gradient(110deg, #8b5cf6, #6366f1);
            color: white;
            font-weight: 700;
            font-size: 13px;
            transition: .3s;
        }

        .btn:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 30px rgba(139,92,246,.25);
        }

        .btn.secondary {
            background: transparent;
            border: 1px solid var(--border);
        }

        /* Shared sections */

        section {
            padding: 105px 0;
            border-top: 1px solid var(--border);
        }

        .section-label {
            color: var(--purple);
            text-transform: uppercase;
            letter-spacing: 3px;
            font-size: 11px;
            font-weight: 800;
        }

        .section-title {
            font-size: clamp(30px, 5vw, 46px);
            letter-spacing: -1.5px;
            margin: 12px 0;
        }

        .section-description {
            color: var(--muted);
            max-width: 650px;
            margin-bottom: 40px;
        }

        /* About */

        .about-grid {
            display: grid;
            grid-template-columns: 1.4fr .8fr;
            gap: 50px;
            align-items: center;
        }

        .about-copy {
            color: var(--muted);
        }

        .about-copy p + p {
            margin-top: 17px;
        }

        .highlight {
            color: var(--text);
        }

        .focus-card {
            background: linear-gradient(140deg, #171d30, #101521);
            border: 1px solid var(--border);
            border-radius: 17px;
            padding: 30px;
        }

        .focus-card h3 {
            color: var(--purple);
            margin-bottom: 17px;
        }

        .focus-card li {
            list-style: none;
            color: #c4cada;
            padding: 9px 0;
            border-bottom: 1px solid var(--border);
            font-size: 14px;
        }

        /* Skills */

        .skill-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
        }

        .skill-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 13px;
            padding: 24px;
            transition: .3s;
        }

        .skill-card:hover {
            transform: translateY(-6px);
            border-color: var(--purple);
            background: var(--surface-light);
        }

        .skill-icon {
            font-size: 25px;
            margin-bottom: 14px;
        }

        .skill-card h3 {
            font-size: 16px;
            margin-bottom: 10px;
        }

        .skill-card p {
            color: var(--muted);
            font-size: 13px;
        }

        /* Projects */

        .project-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .project-card {
            background: linear-gradient(145deg, #151b2a, #0e1320);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 30px;
            transition: .35s;
        }

        .project-card:hover {
            transform: translateY(-7px);
            border-color: var(--purple);
            box-shadow: 0 15px 45px rgba(0,0,0,.2);
        }

        .project-number {
            color: var(--purple);
            font-size: 12px;
            letter-spacing: 2px;
            font-weight: bold;
        }

        .project-card h3 {
            margin: 18px 0 10px;
            font-size: 21px;
        }

        .project-card p {
            color: var(--muted);
            font-size: 14px;
        }

        .tech-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 22px;
        }

        .tech-tags span {
            font-size: 11px;
            color: #c4b5fd;
            background: rgba(167,139,250,.09);
            padding: 6px 10px;
            border-radius: 30px;
        }

        .project-status {
            display: inline-block;
            margin-top: 18px;
            font-size: 11px;
            color: #f4cf8a;
        }
/* Professional Journey */

.journey-heading {
    margin-bottom: 45px;
}

.journey-subtitle {
    color: var(--muted);
    font-size: 14px;
    margin-bottom: 18px;
}

.journey-group-title {
    font-size: 23px;
    margin: 45px 0 25px;
    letter-spacing: -.5px;
}

.timeline {
    max-width: 900px;
    border-left: 1px solid rgba(167,139,250,.45);
    margin-left: 9px;
    padding-left: 32px;
}

.timeline-item {
    position: relative;
    margin-bottom: 28px;
    padding: 25px 28px;
    background: linear-gradient(145deg, #151b2a, #0e1320);
    border: 1px solid var(--border);
    border-radius: 14px;
    transition: .35s ease;
}

.timeline-item:hover {
    transform: translateX(5px);
    border-color: var(--purple);
    box-shadow: 0 12px 35px rgba(139,92,246,.10);
}

.timeline-item::before {
    content: "";
    position: absolute;
    width: 11px;
    height: 11px;
    border-radius: 50%;
    background: var(--purple);
    left: -39px;
    top: 32px;
    box-shadow: 0 0 15px var(--purple);
}

.timeline-date {
    display: inline-block;
    color: var(--blue);
    font-size: 12px;
    font-weight: 700;
    letter-spacing: .5px;
    margin-bottom: 9px;
}

.timeline-item h3 {
    font-size: 19px;
    margin-bottom: 5px;
}

.timeline-company {
    color: var(--purple);
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 15px;
}

.timeline-item ul {
    padding-left: 19px;
    color: var(--muted);
    font-size: 13px;
}

.timeline-item li {
    padding: 4px 0;
}

.journey-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 17px;
}

.journey-tags span {
    font-size: 10px;
    color: #c4b5fd;
    background: rgba(167,139,250,.09);
    border: 1px solid rgba(167,139,250,.12);
    padding: 5px 10px;
    border-radius: 30px;
}

.journey-project-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 17px;
}

.journey-project-card {
    background: linear-gradient(145deg, #151b2a, #0e1320);
    border: 1px solid var(--border);
    border-radius: 14px;
    padding: 24px;
    transition: .35s ease;
}

.journey-project-card:hover {
    transform: translateY(-5px);
    border-color: var(--purple);
}

.journey-project-card .project-number {
    color: var(--purple);
    font-size: 11px;
    letter-spacing: 2px;
    font-weight: 700;
}

.journey-project-card h4 {
    font-size: 16px;
    margin: 12px 0 8px;
}

.journey-project-card p {
    color: var(--muted);
    font-size: 13px;
}

.education-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 17px;
}

.education-card {
    background: linear-gradient(145deg, #171d30, #101521);
    border: 1px solid var(--border);
    border-radius: 14px;
    padding: 25px;
    transition: .3s ease;
}

.education-card:hover {
    border-color: var(--purple);
    transform: translateY(-5px);
}

.education-card .education-year {
    color: var(--blue);
    font-size: 12px;
    font-weight: 700;
}

.education-card h3 {
    font-size: 17px;
    margin: 12px 0 8px;
}

.education-card p {
    color: var(--muted);
    font-size: 13px;
}

@media (max-width: 600px) {
    .timeline {
        padding-left: 23px;
    }

    .timeline-item {
        padding: 20px;
    }

    .timeline-item::before {
        left: -30px;
    }

    .journey-project-grid,
    .education-grid {
        grid-template-columns: 1fr;
    }
}

        /* Contact */

        .contact-box {
            text-align: center;
            max-width: 750px;
            margin: auto;
            padding: 55px 25px;
            border-radius: 20px;
            border: 1px solid var(--border);
            background: radial-gradient(ellipse at top, rgba(139,92,246,.14), transparent 65%);
        }

        .contact-box p {
            color: var(--muted);
            margin: 18px auto 28px;
        }

        .social-links {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 25px;
            margin-top: 30px;
            font-size: 13px;
            color: #c4b5fd;
        }

        footer {
            padding: 30px 0;
            text-align: center;
            color: var(--muted);
            border-top: 1px solid var(--border);
            font-size: 12px;
        }

        /* Animations */

        .reveal {
            opacity: 0;
            transform: translateY(28px);
            transition: opacity .75s ease, transform .75s ease;
        }

        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .hero-content {
            animation: heroEnter 1s ease both;
        }

        @keyframes heroEnter {
            from {
                opacity: 0;
                transform: translateY(25px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 850px) {
            .skill-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .about-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {
            nav {
                flex-wrap: wrap;
                padding: 15px 0;
            }

            .nav-links {
                order: 3;
                width: 100%;
                justify-content: center;
                gap: 16px;
            }

            .nav-contact {
                font-size: 11px;
            }

            h1 {
                letter-spacing: -2px;
            }

            .hero {
                min-height: 590px;
            }

            section {
                padding: 75px 0;
            }

            .skill-grid,
            .project-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                scroll-behavior: auto !important;
                animation-duration: .01ms !important;
                transition-duration: .01ms !important;
            }

            .reveal {
                opacity: 1;
                transform: none;
            }
        }
    </style>
</head>

<body>

<header>
    <div class="container">
        <nav>
            <a class="logo" href="#home">KM<span>.</span></a>

            <ul class="nav-links">
                <li><a href="#about">About</a></li>
                <li><a href="#skills">Skills</a></li>
                <li><a href="#projects">Projects</a></li>
                <li><a href="#experience">Experience</a></li>
            </ul>

            <a href="#contact" class="nav-contact">Let's Talk ↗</a>
        </nav>
    </div>
</header>

<main>

    <section class="hero" id="home">
        <div class="glow"></div>

        <div class="container">
            <div class="hero-content">

                <div class="availability">
                    <span class="dot"></span>
                    Software Developer | Based in GTA, Canada
                </div>

                <div class="eyebrow">PHP · Laravel · Shopify · Full Stack</div>

                <h1>
                    Building digital<br>
                    solutions with<br>
                    <span>purpose & precision.</span>
                </h1>

                <p class="hero-description">
                    I'm Krupa Modi, a software developer specializing in
                    PHP and Laravel backend development, Shopify applications
                    and modern web technologies. I turn ideas into practical,
                    scalable web experiences.
                </p>

                <div class="buttons">
                    <a href="#projects" class="btn">Explore My Projects ↗</a>
                    <a href="#contact" class="btn secondary">Get In Touch</a>
                    <a href="{{ asset('Krupa_Modi_Resume.pdf') }}" class="btn secondary" download>Download My Resume ↓</a>
                </div>

            </div>
        </div>
    </section>

    <section id="about">
        <div class="container reveal">

            <div class="about-grid">

                <div>
                    <div class="section-label">01 / About Me</div>

                    <h2 class="section-title">
                        Thoughtful development.<br>
                        Practical solutions.
                    </h2>

                    <div class="about-copy">
                        <p>
                            I'm a PHP and Laravel developer with over four
                            years of professional software development experience.
                            My work has involved backend development, REST APIs,
                            database management and custom Shopify applications.
                        </p>

                        <p>
                            I also have hands-on experience with React.js and
                            Node.js. I enjoy understanding business requirements
                            and translating them into reliable, maintainable
                            software solutions.
                        </p>

                        <p>
                            My focus is on writing clean code, solving technical
                            problems and continuously improving my development skills.
                        </p>
                    </div>
                </div>

                <div class="focus-card">
                    <h3>What I Focus On</h3>
                    <ul>
                        <li>↗ Backend Architecture</li>
                        <li>↗ REST API Development</li>
                        <li>↗ Database Design</li>
                        <li>↗ Shopify Integrations</li>
                        <li>↗ Full Stack Applications</li>
                    </ul>
                </div>

            </div>
        </div>
    </section>

    <section id="skills">
        <div class="container reveal">

            <div class="section-label">02 / Technical Expertise</div>
            <h2 class="section-title">My Tech Stack</h2>
            <p class="section-description">
                Technologies and tools I use to build web applications.
            </p>

            <div class="skill-grid">

                <div class="skill-card">
                    <div class="skill-icon">⚙️</div>
                    <h3>Backend</h3>
                    <p>PHP 8, Laravel, REST APIs, Authentication, MySQL</p>
                </div>

                <div class="skill-card">
                    <div class="skill-icon">◈</div>
                    <h3>Frontend</h3>
                    <p>HTML5, CSS3, JavaScript, React.js</p>
                </div>

                <div class="skill-card">
                    <div class="skill-icon">🛍️</div>
                    <h3>E-Commerce</h3>
                    <p>Shopify, Admin API, Custom Shopify Apps</p>
                </div>

                <div class="skill-card">
                    <div class="skill-icon">▣</div>
                    <h3>Tools & Platforms</h3>
                    <p>Git, GitHub, Node.js, Composer, VS Code</p>
                </div>

            </div>
        </div>
    </section>

    <section id="projects">
        <div class="container reveal">

            <div class="section-label">03 / Selected Work</div>
            <h2 class="section-title">Projects & Experiments</h2>

            <p class="section-description">
                Independent demonstration projects that I am developing
                to explore real-world software engineering challenges.
            </p>

            <div class="project-grid">

                <article class="project-card">
                    <div class="project-number">PROJECT 01</div>
                    <h3>Laravel CRM & Lead Management</h3>
                    <p>
                        A planned customer management system with lead tracking,
                        authentication, contact records and reporting.
                    </p>
                    <div class="tech-tags">
                        <span>Laravel</span>
                        <span>PHP</span>
                        <span>MySQL</span>
                    </div>
                    <div class="project-status">● In Development</div>
                </article>

                <article class="project-card">
                    <div class="project-number">PROJECT 02</div>
                    <h3>Shopify Quote Management</h3>
                    <p>
                        An independent e-commerce demonstration exploring
                        product quote requests, customer workflows and API integration.
                    </p>
                    <div class="tech-tags">
                        <span>Laravel</span>
                        <span>Shopify API</span>
                        <span>PHP</span>
                    </div>
                    <div class="project-status">● Planned</div>
                </article>

                <article class="project-card">
                    <div class="project-number">PROJECT 03</div>
                    <h3>React Admin Dashboard</h3>
                    <p>
                        A responsive management interface exploring
                        dashboard components, data visualization and API integration.
                    </p>
                    <div class="tech-tags">
                        <span>React</span>
                        <span>JavaScript</span>
                        <span>REST API</span>
                    </div>
                    <div class="project-status">● Planned</div>
                </article>

                <article class="project-card">
                    <div class="project-number">PROJECT 04</div>
                    <h3>Laravel REST API</h3>
                    <p>
                        An API development project exploring structured
                        endpoints, validation, authentication and database operations.
                    </p>
                    <div class="tech-tags">
                        <span>Laravel</span>
                        <span>REST</span>
                        <span>MySQL</span>
                    </div>
                    <div class="project-status">● Planned</div>
                </article>

            </div>
        </div>
    </section>

   <section id="experience">
    <div class="container reveal">

        <div class="section-label">04 / Professional Journey</div>
        <h2 class="section-title">Experience & Education</h2>

        <p class="section-description">
            My professional journey in backend development, Shopify
            applications and building practical software solutions.
        </p>

        <!-- Professional Experience -->

        <h3 class="journey-group-title">Professional Experience</h3>

        <div class="timeline">

            <article class="timeline-item">
                <span class="timeline-date">JUN 2025 — MAR 2026</span>
                <h3>Shopify Laravel Developer</h3>
                <div class="timeline-company">
                    Setubridge Technolab · Ahmedabad, India
                </div>

                <ul>
                    <li>Designed, developed and maintained Laravel backend applications and custom Shopify apps for e-commerce requirements.</li>
                    <li>Built Shopify solutions using Admin API, Storefront API, Liquid and Dawn theme customization.</li>
                    <li>Developed REST APIs and integrations for payment gateways, shipping providers, CRM systems and automation workflows.</li>
                    <li>Created custom Shopify apps including Age Verification, Coming Soon Product, Request a Quote, Prescription Eye Lens and Estimate Delivery Date.</li>
                    <li>Worked on database optimization, caching, queue management and Laravel application performance.</li>
                </ul>

                <div class="journey-tags">
                    <span>PHP</span>
                    <span>Laravel</span>
                    <span>Shopify</span>
                    <span>REST APIs</span>
                    <span>MySQL</span>
                </div>
            </article>

            <article class="timeline-item">
                <span class="timeline-date">NOV 2022 — JUN 2025</span>
                <h3>PHP Laravel Developer</h3>
                <div class="timeline-company">
                    Ruling Growth Venture · Gandhinagar, India
                </div>

                <ul>
                    <li>Developed and maintained web applications using PHP, Laravel, MySQL, JavaScript, AJAX, HTML5, CSS3 and Bootstrap.</li>
                    <li>Designed REST APIs and backend services for web and Flutter mobile applications.</li>
                    <li>Built custom CRM systems, business management applications and workflow automation solutions.</li>
                    <li>Integrated payment gateways, notification systems and third-party APIs.</li>
                    <li>Worked on debugging, testing, application security and performance improvements.</li>
                </ul>

                <div class="journey-tags">
                    <span>PHP</span>
                    <span>Laravel</span>
                    <span>MySQL</span>
                    <span>JavaScript</span>
                    <span>Flutter APIs</span>
                </div>
            </article>

            <article class="timeline-item">
                <span class="timeline-date">MAR 2021 — OCT 2022</span>
                <h3>Core PHP Developer</h3>
                <div class="timeline-company">
                    Rebirth Webonetix · Visnagar, India
                </div>

                <ul>
                    <li>Developed dynamic web applications using Core PHP, MySQL, HTML5, CSS3, JavaScript, jQuery and AJAX.</li>
                    <li>Created reusable backend modules and database-driven business solutions using MVC architecture.</li>
                    <li>Designed and optimized MySQL databases, SQL queries, stored procedures and backend logic.</li>
                    <li>Worked on third-party API integrations, payment integrations, debugging, testing and application maintenance.</li>
                </ul>

                <div class="journey-tags">
                    <span>Core PHP</span>
                    <span>MySQL</span>
                    <span>JavaScript</span>
                    <span>jQuery</span>
                    <span>MVC</span>
                </div>
            </article>

        </div>

        <!-- Technical Projects -->

        <h3 class="journey-group-title">Selected Technical Projects</h3>

        <div class="journey-project-grid">

            <article class="journey-project-card">
                <div class="project-number">PROJECT 01</div>
                <h4>Request a Quote Shopify App</h4>
                <p>
                    Developed a custom Shopify application using Laravel,
                    PHP, Shopify Admin API and REST APIs for merchant
                    quote management and product-based request workflows.
                </p>
                <div class="journey-tags">
                    <span>Laravel</span>
                    <span>Shopify API</span>
                    <span>PHP</span>
                </div>
            </article>

            <article class="journey-project-card">
                <div class="project-number">PROJECT 02</div>
                <h4>Age Verification Shopify App</h4>
                <p>
                    Built a configurable age-verification solution with
                    merchant settings, validation rules and Shopify
                    storefront theme integration.
                </p>
                <div class="journey-tags">
                    <span>Laravel</span>
                    <span>Shopify</span>
                    <span>Liquid</span>
                </div>
            </article>

            <article class="journey-project-card">
                <div class="project-number">PROJECT 03</div>
                <h4>Prescription Eye Lens Shopify App</h4>
                <p>
                    Developed product customization features for eyewear
                    stores, managing prescription data through Laravel
                    backend services and Shopify storefront integration.
                </p>
                <div class="journey-tags">
                    <span>PHP</span>
                    <span>Laravel</span>
                    <span>Shopify API</span>
                </div>
            </article>

            <article class="journey-project-card">
                <div class="project-number">PROJECT 04</div>
                <h4>Estimate Delivery Date Shopify App</h4>
                <p>
                    Built delivery-date calculation and scheduling
                    features using Laravel, Shopify APIs, shipping
                    logic and merchant configuration settings.
                </p>
                <div class="journey-tags">
                    <span>Laravel</span>
                    <span>REST APIs</span>
                    <span>Shopify</span>
                </div>
            </article>

            <article class="journey-project-card">
                <div class="project-number">PROJECT 05</div>
                <h4>Laravel CRM & Business Management System</h4>
                <p>
                    Developed CRM modules for customer management,
                    reporting, user administration, role-based access,
                    REST APIs and MySQL database solutions.
                </p>
                <div class="journey-tags">
                    <span>Laravel</span>
                    <span>MySQL</span>
                    <span>Authentication</span>
                </div>
            </article>

            <article class="journey-project-card">
                <div class="project-number">PROJECT 06</div>
                <h4>Flutter Backend APIs</h4>
                <p>
                    Developed Laravel REST APIs for Flutter applications,
                    including authentication, user management, MySQL
                    data services and third-party integrations.
                </p>
                <div class="journey-tags">
                    <span>Laravel</span>
                    <span>Flutter</span>
                    <span>REST APIs</span>
                </div>
            </article>

        </div>

        <!-- Education -->

        <h3 class="journey-group-title">Education</h3>

        <div class="education-grid">

            <article class="education-card">
                <span class="education-year">JUNE 2019</span>
                <h3>Bachelor in Computer Engineering</h3>
                <p>
                    Sankalchand Patel College of Engineering<br>
                    Visnagar, Gujarat, India
                </p>
                <div class="journey-tags">
                    <span>Bachelor's Degree</span>
                    <span>Computer Engineering</span>
                </div>
            </article>

            <article class="education-card">
                <span class="education-year">JUNE 2016</span>
                <h3>Diploma in Computer Engineering</h3>
                <p>
                    Swami Sachchidanand Polytechnic College<br>
                    Visnagar, Gujarat, India
                </p>
                <div class="journey-tags">
                    <span>Diploma</span>
                    <span>Computer Engineering</span>
                </div>
            </article>

        </div>

    </div>
</section>
    <section id="contact">
        <div class="container reveal">

            <div class="contact-box">

                <div class="section-label">05 / Contact</div>

                <h2 class="section-title">
                    Have an interesting<br>
                    opportunity?
                </h2>

                <p>
                    I'm open to discussing software development opportunities,
                    technical projects and collaboration.
                </p>

                <a href="mailto:krupamodi52@gmail.com" class="btn">
                    Send Me an Email ↗
                </a>

                <div class="social-links">
                    <a href="https://github.com/krupamodi1509"
                       target="_blank" rel="noopener noreferrer">GitHub ↗</a>

                    <a href="https://www.linkedin.com/in/krupa-modi-755174141/"
                       target="_blank" rel="noopener noreferrer">LinkedIn ↗</a>

                    <a href="mailto:krupamodi52@gmail.com">Email ↗</a>
                </div>

            </div>
        </div>
    </section>

</main>

<footer>
    <div class="container">
        © 2026 Krupa Modi. Designed and developed with Laravel.
    </div>
</footer>

<script>
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.12
    });

    document.querySelectorAll('.reveal').forEach(element => {
        observer.observe(element);
    });
</script>

</body>
</html>
