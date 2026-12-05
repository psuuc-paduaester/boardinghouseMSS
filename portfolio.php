<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Portfolio of Ester Ebron Padua, Information Technology student at Pangasinan State University Asingan Campus.">
    <meta name="theme-color" content="#f5f7f4">
    <title>Ester Ebron Padua | Portfolio</title>
    <style>
        :root {
            color-scheme: light;
            --ink: #17231f;
            --muted: #64716c;
            --paper: #f5f7f4;
            --white: #fff;
            --green: #245c49;
            --green-dark: #193f33;
            --lime: #d7ed9f;
            --line: #e2e8e2;
            --serif: Georgia, "Times New Roman", serif;
            --sans: "Segoe UI", Arial, sans-serif;
        }

        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            margin: 0;
            background: var(--paper);
            color: var(--ink);
            font-family: var(--sans);
            line-height: 1.6;
        }
        a { color: inherit; }
        .shell { width: min(1120px, calc(100% - 48px)); margin: 0 auto; }
        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-height: 86px;
            border-bottom: 1px solid var(--line);
        }
        .brand {
            display: inline-flex;
            align-items: center;
            gap: 11px;
            color: var(--ink);
            font-size: .96rem;
            font-weight: 750;
            letter-spacing: -.03em;
            text-decoration: none;
        }
        .brand-mark {
            display: grid;
            width: 36px;
            height: 36px;
            place-items: center;
            border-radius: 12px;
            background: var(--green);
            color: white;
            font-family: var(--serif);
            font-size: 1.2rem;
        }
        .nav-links { display: flex; align-items: center; gap: 30px; }
        .nav-links a {
            color: var(--muted);
            font-size: .88rem;
            font-weight: 600;
            text-decoration: none;
            transition: color .2s ease;
        }
        .nav-links a:hover { color: var(--green); }
        .nav-links .nav-contact {
            padding: 10px 17px;
            border: 1px solid #cbd6cc;
            border-radius: 999px;
            color: var(--ink);
        }
        .hero {
            display: grid;
            grid-template-columns: 1.06fr .94fr;
            align-items: center;
            gap: 74px;
            min-height: 610px;
            padding: 70px 0 84px;
        }
        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            margin: 0 0 22px;
            color: var(--green);
            font-size: .75rem;
            font-weight: 800;
            letter-spacing: .14em;
            text-transform: uppercase;
        }
        .eyebrow::before {
            width: 23px;
            height: 2px;
            background: #8cae70;
            content: "";
        }
        h1, h2, h3, p { margin-top: 0; }
        h1 {
            max-width: 650px;
            margin-bottom: 22px;
            font-family: var(--serif);
            font-size: clamp(3.55rem, 7vw, 6.35rem);
            font-weight: 500;
            letter-spacing: -.075em;
            line-height: .99;
        }
        h1 span { color: var(--green); font-style: italic; }
        .hero-copy {
            max-width: 510px;
            margin-bottom: 31px;
            color: var(--muted);
            font-size: 1.08rem;
        }
        .hero-actions { display: flex; flex-wrap: wrap; align-items: center; gap: 13px; }
        .button {
            display: inline-flex;
            min-height: 50px;
            align-items: center;
            justify-content: center;
            gap: 11px;
            padding: 0 21px;
            border: 1px solid transparent;
            border-radius: 999px;
            font-size: .9rem;
            font-weight: 700;
            text-decoration: none;
            transition: background .2s ease, transform .2s ease, border-color .2s ease;
        }
        .button:hover { transform: translateY(-2px); }
        .button-primary { background: var(--green); color: white; }
        .button-primary:hover { background: var(--green-dark); }
        .button-secondary { border-color: #ccd7ce; color: var(--ink); }
        .button-secondary:hover { border-color: var(--green); }
        .arrow { font-size: 1.1rem; line-height: 1; }
        .portrait-wrap {
            position: relative;
            width: min(100%, 430px);
            justify-self: end;
            padding: 0 20px 20px 0;
        }
        .portrait-wrap::before {
            position: absolute;
            z-index: 0;
            top: 24px;
            right: 0;
            bottom: 0;
            left: 24px;
            border: 1px solid #b9c9b8;
            border-radius: 48% 48% 22px 22px;
            content: "";
        }
        .portrait {
            position: relative;
            z-index: 1;
            display: block;
            width: 100%;
            aspect-ratio: 1;
            border-radius: 48% 48% 22px 22px;
            background: #dce8d8;
            object-fit: cover;
            object-position: center;
        }
        .portrait-note {
            position: absolute;
            z-index: 2;
            right: -12px;
            bottom: 44px;
            max-width: 205px;
            padding: 15px 18px;
            border: 1px solid #e8ede7;
            border-radius: 15px;
            background: white;
            box-shadow: 0 14px 35px #20372a17;
            font-size: .82rem;
            font-weight: 650;
            line-height: 1.45;
        }
        .portrait-note span { display: block; color: var(--muted); font-size: .73rem; font-weight: 500; }
        .section { padding: 90px 0; }
        .section-white { background: var(--white); }
        .section-heading {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 32px;
            margin-bottom: 38px;
        }
        .section-heading h2 {
            max-width: 530px;
            margin-bottom: 0;
            font-family: var(--serif);
            font-size: clamp(2.35rem, 4vw, 3.55rem);
            font-weight: 500;
            letter-spacing: -.06em;
            line-height: 1.08;
        }
        .section-heading > p { max-width: 355px; margin-bottom: 3px; color: var(--muted); }
        .about-grid { display: grid; grid-template-columns: .8fr 1.2fr; gap: 70px; }
        .about-label { color: var(--green); font-size: .8rem; font-weight: 800; letter-spacing: .1em; text-transform: uppercase; }
        .about-copy { max-width: 660px; color: var(--muted); font-size: 1.04rem; }
        .about-copy p:last-child { margin-bottom: 0; }
        .values { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-top: 36px; }
        .value-card {
            min-height: 150px;
            padding: 22px;
            border: 1px solid var(--line);
            border-radius: 16px;
            background: #fbfcfa;
        }
        .value-number { display: block; margin-bottom: 19px; color: #8cae70; font-family: var(--serif); font-size: 1.7rem; }
        .value-card strong { display: block; margin-bottom: 5px; font-size: .94rem; }
        .value-card span:last-child { color: var(--muted); font-size: .83rem; }
        .project-card {
            display: grid;
            grid-template-columns: 1fr 1fr;
            overflow: hidden;
            border: 1px solid var(--line);
            border-radius: 24px;
            background: #f8faf6;
        }
        .project-art {
            display: grid;
            min-height: 380px;
            place-items: center;
            padding: 36px;
            background: #e5eddc;
        }
        .browser-card {
            width: min(100%, 390px);
            overflow: hidden;
            border: 1px solid #d5dfd0;
            border-radius: 15px;
            background: white;
            box-shadow: 0 25px 55px #2943311c;
            transform: rotate(-2deg);
        }
        .browser-bar { display: flex; gap: 5px; padding: 12px; border-bottom: 1px solid #edf0eb; }
        .browser-bar i { width: 7px; height: 7px; border-radius: 50%; background: #d6dfd3; }
        .browser-body { padding: 20px; }
        .mock-heading { width: 48%; height: 11px; margin-bottom: 17px; border-radius: 6px; background: #285d48; }
        .mock-line { width: 70%; height: 6px; margin-bottom: 7px; border-radius: 5px; background: #e1e8df; }
        .mock-line.short { width: 47%; }
        .mock-panels { display: grid; grid-template-columns: repeat(3, 1fr); gap: 9px; margin-top: 19px; }
        .mock-panel { height: 81px; border-radius: 9px; background: #eef4e9; }
        .mock-panel:nth-child(2) { background: #e8f0e2; }
        .project-info { align-self: center; padding: 48px clamp(28px, 5vw, 60px); }
        .project-tag {
            display: inline-block;
            margin-bottom: 18px;
            padding: 6px 11px;
            border-radius: 999px;
            background: #e9f1e2;
            color: var(--green);
            font-size: .75rem;
            font-weight: 750;
        }
        .project-info h3 {
            margin-bottom: 14px;
            font-family: var(--serif);
            font-size: clamp(2.1rem, 4vw, 3.15rem);
            font-weight: 500;
            letter-spacing: -.055em;
            line-height: 1.05;
        }
        .project-info p { margin-bottom: 23px; color: var(--muted); }
        .project-points { display: grid; gap: 10px; margin: 0 0 27px; padding: 0; list-style: none; }
        .project-points li { display: flex; align-items: flex-start; gap: 10px; font-size: .88rem; }
        .check { color: var(--green); font-weight: 800; }
        .skills-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; }
        .skill-card { padding: 21px; border: 1px solid var(--line); border-radius: 15px; background: white; }
        .skill-card span { display: block; margin-bottom: 10px; color: var(--green); font-size: 1.15rem; }
        .skill-card strong { font-size: .9rem; }
        .skill-card small { display: block; margin-top: 5px; color: var(--muted); font-size: .76rem; }
        .contact-band {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 30px;
            padding: 39px 44px;
            border-radius: 22px;
            background: var(--green-dark);
            color: white;
        }
        .contact-band .eyebrow { margin-bottom: 12px; color: var(--lime); }
        .contact-band .eyebrow::before { background: var(--lime); }
        .contact-band h2 { margin: 0; font-family: var(--serif); font-size: clamp(1.9rem, 4vw, 2.8rem); font-weight: 500; letter-spacing: -.05em; }
        .contact-band .button { flex-shrink: 0; background: var(--lime); color: var(--ink); }
        .footer { padding: 26px 0 35px; color: var(--muted); font-size: .8rem; }
        .footer-inner { display: flex; justify-content: space-between; gap: 20px; border-top: 1px solid var(--line); padding-top: 22px; }

        @media (max-width: 760px) {
            .shell { width: min(100% - 36px, 600px); }
            .topbar { min-height: 72px; }
            .nav-links { gap: 15px; }
            .nav-links a:not(.nav-contact) { display: none; }
            .nav-links .nav-contact { padding: 8px 13px; font-size: .8rem; }
            .hero { grid-template-columns: 1fr; gap: 42px; min-height: 0; padding: 67px 0 75px; }
            .hero-copy { font-size: 1rem; }
            .portrait-wrap { width: min(82%, 350px); justify-self: center; }
            .section { padding: 68px 0; }
            .section-heading { align-items: flex-start; flex-direction: column; gap: 16px; }
            .about-grid { grid-template-columns: 1fr; gap: 15px; }
            .project-card { grid-template-columns: 1fr; }
            .project-art { min-height: 285px; }
            .project-info { padding: 34px 27px 38px; }
            .skills-grid { grid-template-columns: repeat(2, 1fr); }
            .contact-band { align-items: flex-start; flex-direction: column; padding: 30px 26px; }
        }
        @media (max-width: 440px) {
            .shell { width: calc(100% - 30px); }
            .brand { font-size: .86rem; }
            h1 { font-size: 3.45rem; }
            .hero-actions { align-items: stretch; flex-direction: column; }
            .hero-actions .button { width: 100%; }
            .values { grid-template-columns: 1fr; }
            .value-card { min-height: 0; }
            .value-number { margin-bottom: 10px; }
            .skills-grid { gap: 10px; }
            .skill-card { padding: 16px; }
            .footer-inner { flex-direction: column; gap: 4px; }
        }
        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            *, *::before, *::after { transition-duration: .01ms !important; }
        }
    </style>
</head>
<body>
    <header class="shell topbar">
        <a class="brand" href="#top" aria-label="My Portfolio home">
            <span class="brand-mark" aria-hidden="true">M</span>
            <span>MY PORTFOLIO</span>
        </a>
        <nav class="nav-links" aria-label="Main navigation">
            <a href="#about">About</a>
            <a href="#project">Project</a>
            <a href="#skills">Skills</a>
            <a class="nav-contact" href="#contact">Let’s connect <span aria-hidden="true">↗</span></a>
        </nav>
    </header>

    <main id="top">
        <section class="shell hero" aria-labelledby="hero-title">
            <div>
                <p class="eyebrow">Information Technology Student</p>
                <h1 id="hero-title">Ester Ebron <span>Padua.</span></h1>
                <p class="hero-copy">Bachelor of Science in Information Technology student at Pangasinan State University Asingan Campus. I’m interested in creating useful digital experiences and solving everyday problems with technology.</p>
                <div class="hero-actions">
                    <a class="button button-primary" href="index.php?page=home">My Project <span class="arrow" aria-hidden="true">↗</span></a>
                    <a class="button button-secondary" href="#about">About me <span class="arrow" aria-hidden="true">↓</span></a>
                </div>
            </div>
            <div class="portrait-wrap">
                <img class="portrait" src="assets/images/ester-ebron-padua.png" alt="Portrait of Ester Ebron Padua" width="768" height="768">
                <div class="portrait-note">BOSH S01<span>Training &amp; achievement</span></div>
            </div>
        </section>

        <section class="section section-white" id="about">
            <div class="shell">
                <div class="section-heading">
                    <div>
                        <p class="eyebrow">About me</p>
                        <h2>Learning, growing, and building with technology.</h2>
                    </div>
                    <p>I’m an IT student at Pangasinan State University Asingan Campus, developing my skills and working toward technology that is practical and approachable.</p>
                </div>
                <div class="about-grid">
                    <p class="about-label">My background</p>
                    <div class="about-copy">
                        <p>I enjoy learning how technology can make daily tasks easier. My portfolio features BHMSS, a boarding-house management platform that helps students find accommodation and supports owners and administrators.</p>
                        <p>Outside my studies, I have completed BOSH S01 training as part of my professional development.</p>
                    </div>
                </div>
                <div class="values">
                    <article class="value-card">
                        <span class="value-number">01</span>
                        <strong>Program</strong>
                        <span>Bachelor of Science in Information Technology</span>
                    </article>
                    <article class="value-card">
                        <span class="value-number">02</span>
                        <strong>School</strong>
                        <span>Pangasinan State University Asingan Campus</span>
                    </article>
                    <article class="value-card">
                        <span class="value-number">03</span>
                        <strong>Address</strong>
                        <span>San Miguel, San Manuel, Tarlac</span>
                    </article>
                </div>
            </div>
        </section>

        <section class="section" id="project">
            <div class="shell">
                <div class="section-heading">
                    <div>
                        <p class="eyebrow">Featured work</p>
                        <h2>One platform, many better connections.</h2>
                    </div>
                    <p>A closer look at the project that brings the portfolio’s purpose to life.</p>
                </div>
                <article class="project-card">
                    <div class="project-art" role="img" aria-label="Illustration of the BHMSS web application interface">
                        <div class="browser-card" aria-hidden="true">
                            <div class="browser-bar"><i></i><i></i><i></i></div>
                            <div class="browser-body">
                                <div class="mock-heading"></div>
                                <div class="mock-line"></div>
                                <div class="mock-line short"></div>
                                <div class="mock-panels"><div class="mock-panel"></div><div class="mock-panel"></div><div class="mock-panel"></div></div>
                            </div>
                        </div>
                    </div>
                    <div class="project-info">
                        <span class="project-tag">Featured project · Web application</span>
                        <h3>Boarding House Management System</h3>
                        <p>BHMSS connects students with accredited boarding houses and gives owners and administrators a shared place to manage the process.</p>
                        <ul class="project-points">
                            <li><span class="check" aria-hidden="true">✓</span> Search and explore verified accommodation</li>
                            <li><span class="check" aria-hidden="true">✓</span> Coordinate reservations, rooms, and payments</li>
                            <li><span class="check" aria-hidden="true">✓</span> Support students, owners, and administrators</li>
                        </ul>
                        <a class="button button-primary" href="index.php?page=home">Visit BHMSS <span class="arrow" aria-hidden="true">↗</span></a>
                    </div>
                </article>
            </div>
        </section>

        <section class="section section-white" id="skills">
            <div class="shell">
                <div class="section-heading">
                    <div>
                        <p class="eyebrow">Skills &amp; achievement</p>
                        <h2>Knowledge that keeps growing.</h2>
                    </div>
                    <p>Skills developed through my Information Technology studies and a recent occupational safety achievement.</p>
                </div>
                <div class="skills-grid">
                    <div class="skill-card"><span aria-hidden="true">✳</span><strong>Interface design</strong></div>
                    <div class="skill-card"><span aria-hidden="true">⌘</span><strong>Frontend development</strong></div>
                    <div class="skill-card"><span aria-hidden="true">⌁</span><strong>Backend development</strong></div>
                    <div class="skill-card"><span aria-hidden="true">✓</span><strong>BOSH S01</strong><small>Training &amp; achievement</small></div>
                </div>
            </div>
        </section>

        <section class="section" id="contact">
            <div class="shell contact-band">
                <div>
                    <p class="eyebrow">Thanks for stopping by</p>
                    <h2>Curious about the project?</h2>
                </div>
                <a class="button" href="index.php?page=home">Explore BHMSS <span class="arrow" aria-hidden="true">↗</span></a>
            </div>
        </section>
    </main>

    <footer class="shell footer">
        <div class="footer-inner">
            <span>My Portfolio · A showcase of thoughtful digital work</span>
            <span>&copy; <?php echo date('Y'); ?> BHMSS Project Portfolio</span>
        </div>
    </footer>
</body>
</html>
