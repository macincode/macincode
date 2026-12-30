<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Meta -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1">
    <meta name="description"
        content="We can help businesses with AI development services to modernize existing systems, build new digital businesses and fuel growth." />
    <meta name="keywords" content="">
    <meta name="author" content="Macincode">
    <meta property="og:type" content="website" />
    <meta property="og:title" content="Leadership Team | Macincode" />
    <meta property="og:description"
        content="We can help businesses with AI development services to modernize existing systems, build new digital businesses and fuel growth." />
    <meta property="og:site_name" content="Macincode" />
    <meta name="twitter:title" content="AI Development Services | AI Development Company" />
    <meta name="twitter:description"
        content="Unlock your data value with enterprise-grade AI development services. Partner with Macincode to accelerate your AI development." />


    <!-- Page Title -->
    <title>Leadership Team | Macincode</title>
    <!-- Favicon Icon -->
    <link rel="shortcut icon" type="image/x-icon" href="images/favicon.webp">
    <!-- Google Fonts Css-->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&amp;display=swap" rel="stylesheet">
    <!-- Bootstrap Css -->
    <link href="css/bootstrap.min.css" rel="stylesheet" media="screen">
    <!-- SlickNav Css -->
    <link href="css/slicknav.min.css" rel="stylesheet">
    <!-- Swiper Css -->
    <!-- Font Awesome Icon Css-->
    <link href="css/all.min.css" rel="stylesheet" media="screen">
    <!-- Animated Css -->
    <link href="css/animate.css" rel="stylesheet">
    <!-- Magnific Popup Core Css File -->
    <link rel="stylesheet" href="css/magnific-popup.css">
    <!-- Mouse Cursor Css File -->
    <link rel="stylesheet" href="css/mousecursor.css">
    <!-- Main Custom Css -->
    <link href="css/custom.css" rel="stylesheet" media="screen">
<?php include 'seo.php'; ?>
</head>

<body>

    <!-- Preloader Start -->
    
    <!-- Preloader End -->

    <!-- Header Start -->
    <header class="main-header">
        <?php
        include('header.php');
        ?>
    </header>
    <!-- Header End -->

    <div class="ent-theme" style="--accent-color:#F14F44;--accent-secondary-color:#F14F44"><section class="ent-hero ent-hero-centered"><div class="ent-orb"></div><div class="container"><nav class="ent-crumbs"><a href="index.php">Home</a><span>/</span><a href="about.php">About</a><span>/</span><em>Leadership</em></nav><div class="ent-hero-copy"><span class="ent-eyebrow">Leadership</span><h1 class="wow fadeInUp" data-cursor="-opaque">The people <span>behind Macincode</span></h1><p class="ent-lead wow fadeInUp" data-wow-delay="0.2s">Founders and leaders who stay close to delivery. Select a profile to read more.</p><div class="hero-btn"><a href="/contact" class="btn-default btn-highlighted">Work with us</a></div></div></div></section></div>

    <!-- Team Profile Modal CSS -->
    <style>
        .team-modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 9999;
            background: rgba(10, 10, 20, 0.75);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            align-items: center;
            justify-content: center;
            padding: 20px;
            overflow-y: auto;
        }
        .team-modal-overlay.active {
            display: flex;
        }
        .team-modal-card {
            background: #0f0f1a;
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 20px;
            max-width: 820px;
            width: 100%;
            position: relative;
            overflow: hidden;
            box-shadow: 0 40px 80px rgba(0,0,0,0.6);
            animation: modalSlideIn 0.35s cubic-bezier(0.34,1.56,0.64,1) both;
        }
        @keyframes modalSlideIn {
            from { opacity: 0; transform: translateY(40px) scale(0.95); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }
        .team-modal-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            background: linear-gradient(90deg, #6c63ff, #f64f59, #c471ed, #12c2e9);
        }
        .team-modal-inner {
            display: flex;
            gap: 0;
        }
        .team-modal-photo {
            flex: 0 0 280px;
            max-width: 280px;
            position: relative;
            overflow: hidden;
        }
        .team-modal-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .team-modal-photo-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(108,99,255,0.3) 0%, transparent 60%);
        }
        .team-modal-body {
            flex: 1;
            padding: 40px 36px;
            overflow-y: auto;
        }
        .team-modal-role {
            display: inline-block;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #6c63ff;
            background: rgba(108,99,255,0.12);
            border: 1px solid rgba(108,99,255,0.3);
            border-radius: 50px;
            padding: 4px 14px;
            margin-bottom: 14px;
        }
        .team-modal-name {
            font-size: 30px;
            font-weight: 800;
            color: #ffffff;
            margin: 0 0 6px;
            line-height: 1.2;
        }
        .team-modal-tagline {
            font-size: 14px;
            color: rgba(255,255,255,0.45);
            margin-bottom: 22px;
            font-style: italic;
        }
        .team-modal-bio {
            font-size: 14.5px;
            line-height: 1.8;
            color: rgba(255,255,255,0.65);
            margin-bottom: 28px;
        }
        .team-modal-section-title {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: rgba(255,255,255,0.3);
            margin-bottom: 12px;
        }
        .team-modal-skills {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 28px;
        }
        .team-modal-skill-tag {
            font-size: 12px;
            font-weight: 600;
            color: rgba(255,255,255,0.75);
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 6px;
            padding: 5px 12px;
            transition: all 0.2s;
        }
        .team-modal-skill-tag:hover {
            background: rgba(108,99,255,0.18);
            border-color: rgba(108,99,255,0.4);
            color: #a89dff;
        }
        .team-modal-social {
            display: flex;
            gap: 10px;
            margin-bottom: 8px;
        }
        .team-modal-social a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.1);
            color: rgba(255,255,255,0.6);
            font-size: 14px;
            text-decoration: none;
            transition: all 0.25s;
        }
        .team-modal-social a:hover {
            background: #6c63ff;
            border-color: #6c63ff;
            color: #fff;
            transform: translateY(-2px);
        }
        .team-modal-close {
            position: absolute;
            top: 16px;
            right: 16px;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.12);
            color: rgba(255,255,255,0.6);
            font-size: 18px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
            z-index: 10;
            line-height: 1;
        }
        .team-modal-close:hover {
            background: rgba(246,79,89,0.25);
            border-color: rgba(246,79,89,0.5);
            color: #f64f59;
        }
        .team-member-trigger {
            cursor: pointer;
        }
        @media (max-width: 640px) {
            .team-modal-inner { flex-direction: column; }
            .team-modal-photo { flex: none; max-width: 100%; height: 240px; }
            .team-modal-body { padding: 28px 24px; }
            .team-modal-name { font-size: 24px; }
        }
    </style>

    <!-- Page Team Section Start -->
    <div class="page-team">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6">
                    <!-- Team Member Item Start -->
                    <div class="team-item wow fadeInUp">
                        <!-- team Image Start -->
                        <div class="team-image">
                            <a href="#" class="image-anime team-member-trigger" data-cursor-text="View" data-modal="modal-team-1">
                                <figure>
                                    <img loading="lazy" decoding="async" src="images/team-1.webp" alt="Lenin Prakash">
                                </figure>
                            </a>
                        </div>
                        <!-- team Image End -->

                        <!-- Team Body Start -->
                        <div class="team-body">
                            <!-- Team Content Start -->
                            <div class="team-content">
                                <h3><a href="#" class="team-member-trigger" data-modal="modal-team-1">Lenin Prakash</a></h3>
                                <p>Founder &amp; CEO</p>
                            </div>
                            <!-- Team Content End -->

                            <!-- Team Social List Start -->
                            <div class="team-social-list">
                                <ul>
                                    <li><a href="#"><i class="fa-brands fa-facebook-f"></i></a></li>
                                    <li><a href="#"><i class="fa-brands fa-linkedin-in"></i></a></li>
                                    <li><a href="#"><i class="fa-brands fa-x-twitter"></i></a></li>
                                </ul>
                            </div>
                            <!-- Team Social List End -->
                        </div>
                        <!-- Team Body End -->
                    </div>
                    <!-- Team Member Item End -->
                </div>

                <div class="col-lg-3 col-md-6">
                    <!-- Team Member Item Start -->
                    <div class="team-item wow fadeInUp" data-wow-delay="0.2s">
                        <!-- team Image Start -->
                        <div class="team-image">
                            <a href="#" class="image-anime team-member-trigger" data-cursor-text="View" data-modal="modal-team-2">
                                <figure>
                                    <img loading="lazy" decoding="async" src="images/Karthiga.webp" alt="Karthiga Rajendran">
                                </figure>
                            </a>
                        </div>
                        <!-- team Image End -->

                        <!-- Team Body Start -->
                        <div class="team-body">
                            <!-- Team Content Start -->
                            <div class="team-content">
                                <h3><a href="#" class="team-member-trigger" data-modal="modal-team-2">Karthiga Rajendran</a></h3>
                                <p>Co-Founder</p>
                            </div>
                            <!-- Team Content End -->

                            <!-- Team Social List Start -->
                            <div class="team-social-list">
                                <ul>
                                    <li><a href="#"><i class="fa-brands fa-facebook-f"></i></a></li>
                                    <li><a href="#"><i class="fa-brands fa-linkedin-in"></i></a></li>
                                    <li><a href="#"><i class="fa-brands fa-x-twitter"></i></a></li>
                                </ul>
                            </div>
                            <!-- Team Social List End -->
                        </div>
                        <!-- Team Body End -->
                    </div>
                    <!-- Team Member Item End -->
                </div>

                <div class="col-lg-3 col-md-6">
                    <!-- Team Member Item Start -->
                    <div class="team-item wow fadeInUp" data-wow-delay="0.4s">
                        <!-- team Image Start -->
                        <div class="team-image">
                            <a href="#" class="image-anime team-member-trigger" data-cursor-text="View" data-modal="modal-team-3">
                                <figure>
                                    <img loading="lazy" decoding="async" src="images/Praveen.webp" alt="Praveen Kumar">
                                </figure>
                            </a>
                        </div>
                        <!-- team Image End -->

                        <!-- Team Body Start -->
                        <div class="team-body">
                            <!-- Team Content Start -->
                            <div class="team-content">
                                <h3><a href="#" class="team-member-trigger" data-modal="modal-team-3">Praveen Kumar</a></h3>
                                <p>CTO</p>
                            </div>
                            <!-- Team Content End -->

                            <!-- Team Social List Start -->
                            <div class="team-social-list">
                                <ul>
                                    <li><a href="#"><i class="fa-brands fa-facebook-f"></i></a></li>
                                    <li><a href="#"><i class="fa-brands fa-linkedin-in"></i></a></li>
                                    <li><a href="#"><i class="fa-brands fa-github"></i></a></li>
                                </ul>
                            </div>
                            <!-- Team Social List End -->
                        </div>
                        <!-- Team Body End -->
                    </div>
                    <!-- Team Member Item End -->
                </div>

                <div class="col-lg-3 col-md-6">
                    <!-- Team Member Item Start -->
                    <div class="team-item wow fadeInUp" data-wow-delay="0.6s">
                        <!-- team Image Start -->
                        <div class="team-image">
                            <a href="#" class="image-anime team-member-trigger" data-cursor-text="View" data-modal="modal-team-4">
                                <figure>
                                    <img loading="lazy" decoding="async" src="images/team-4.webp" alt="Ragavendran Baskar">
                                </figure>
                            </a>
                        </div>
                        <!-- team Image End -->

                        <!-- Team Body Start -->
                        <div class="team-body">
                            <!-- Team Content Start -->
                            <div class="team-content">
                                <h3><a href="#" class="team-member-trigger" data-modal="modal-team-4">Ragavendran Baskar</a></h3>
                                <p>Independent Director</p>
                            </div>
                            <!-- Team Content End -->

                            <!-- Team Social List Start -->
                            <div class="team-social-list">
                                <ul>
                                    <li><a href="#"><i class="fa-brands fa-facebook-f"></i></a></li>
                                    <li><a href="#"><i class="fa-brands fa-linkedin-in"></i></a></li>
                                    <li><a href="#"><i class="fa-brands fa-x-twitter"></i></a></li>
                                </ul>
                            </div>
                            <!-- Team Social List End -->
                        </div>
                        <!-- Team Body End -->
                    </div>
                    <!-- Team Member Item End -->
                </div>

                <div class="col-lg-3 col-md-6">
                    <!-- Team Member Item Start -->
                    <div class="team-item wow fadeInUp" data-wow-delay="0.8s">
                        <!-- team Image Start -->
                        <div class="team-image">
                            <a href="#" class="image-anime team-member-trigger" data-cursor-text="View" data-modal="modal-team-5">
                                <figure>
                                    <img loading="lazy" decoding="async" src="images/Jegin.webp" alt="Jegin Kumar">
                                </figure>
                            </a>
                        </div>
                        <!-- team Image End -->

                        <!-- Team Body Start -->
                        <div class="team-body">
                            <!-- Team Content Start -->
                            <div class="team-content">
                                <h3><a href="#" class="team-member-trigger" data-modal="modal-team-5">Jegin Kumar</a></h3>
                                <p>Operations Manager</p>
                            </div>
                            <!-- Team Content End -->

                            <!-- Team Social List Start -->
                            <div class="team-social-list">
                                <ul>
                                    <li><a href="#"><i class="fa-brands fa-facebook-f"></i></a></li>
                                    <li><a href="#"><i class="fa-brands fa-linkedin-in"></i></a></li>
                                    <li><a href="#"><i class="fa-brands fa-x-twitter"></i></a></li>
                                </ul>
                            </div>
                            <!-- Team Social List End -->
                        </div>
                        <!-- Team Body End -->
                    </div>
                    <!-- Team Member Item End -->
                </div>

                <div class="col-lg-3 col-md-6">
                    <!-- Team Member Item Start -->
                    <div class="team-item wow fadeInUp" data-wow-delay="1s">
                        <!-- team Image Start -->
                        <div class="team-image">
                            <a href="#" class="image-anime team-member-trigger" data-cursor-text="View" data-modal="modal-team-6">
                                <figure>
                                    <img loading="lazy" decoding="async" src="images/team-6.webp" alt="Santhoshraj Saravanan">
                                </figure>
                            </a>
                        </div>
                        <!-- team Image End -->

                        <!-- Team Body Start -->
                        <div class="team-body">
                            <!-- Team Content Start -->
                            <div class="team-content">
                                <h3><a href="#" class="team-member-trigger" data-modal="modal-team-6">Santhoshraj Saravanan</a></h3>
                                <p>Marketing Head</p>
                            </div>
                            <!-- Team Content End -->

                            <!-- Team Social List Start -->
                            <div class="team-social-list">
                                <ul>
                                    <li><a href="#"><i class="fa-brands fa-facebook-f"></i></a></li>
                                    <li><a href="#"><i class="fa-brands fa-linkedin-in"></i></a></li>
                                    <li><a href="#"><i class="fa-brands fa-instagram"></i></a></li>
                                </ul>
                            </div>
                            <!-- Team Social List End -->
                        </div>
                        <!-- Team Body End -->
                    </div>
                    <!-- Team Member Item End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Team Section End -->

    <!-- ===================== TEAM PROFILE MODALS ===================== -->

    <!-- Modal: Lenin Prakash -->
    <div class="team-modal-overlay" id="modal-team-1" role="dialog" aria-modal="true" aria-labelledby="modal-team-1-name">
        <div class="team-modal-card">
            <button class="team-modal-close" aria-label="Close">&times;</button>
            <div class="team-modal-inner">
                <div class="team-modal-photo">
                    <img loading="lazy" decoding="async" src="images/team-1.webp" alt="Lenin Prakash">
                    <div class="team-modal-photo-overlay"></div>
                </div>
                <div class="team-modal-body">
                    <span class="team-modal-role">Founder &amp; CEO</span>
                    <h2 class="team-modal-name" id="modal-team-1-name">Lenin Prakash</h2>
                    <p class="team-modal-tagline">"Building intelligent technology that truly matters."</p>
                    <p class="team-modal-bio">Lenin Prakash is a visionary entrepreneur and technologist with over 15 years of experience in AI and digital product development. As the Founder &amp; CEO of Macincode, he drives the company's strategic direction—bridging the gap between cutting-edge AI research and real-world business impact. Under his leadership, Macincode has delivered 200+ AI-driven solutions across fintech, healthcare, retail, and enterprise sectors. Lenin is passionate about responsible AI, ethical technology, and empowering businesses to innovate at scale.</p>
                    <p class="team-modal-section-title">Areas of Expertise</p>
                    <div class="team-modal-skills">
                        <span class="team-modal-skill-tag">AI Strategy</span>
                        <span class="team-modal-skill-tag">Product Vision</span>
                        <span class="team-modal-skill-tag">Business Development</span>
                        <span class="team-modal-skill-tag">Digital Transformation</span>
                        <span class="team-modal-skill-tag">Team Leadership</span>
                        <span class="team-modal-skill-tag">Fundraising &amp; Investor Relations</span>
                    </div>
                    <p class="team-modal-section-title">Connect</p>
                    <div class="team-modal-social">
                        <a href="#" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                        <a href="#" aria-label="Twitter / X"><i class="fa-brands fa-x-twitter"></i></a>
                        <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: Karthiga Rajendran -->
    <div class="team-modal-overlay" id="modal-team-2" role="dialog" aria-modal="true" aria-labelledby="modal-team-2-name">
        <div class="team-modal-card">
            <button class="team-modal-close" aria-label="Close">&times;</button>
            <div class="team-modal-inner">
                <div class="team-modal-photo">
                    <img loading="lazy" decoding="async" src="images/Karthiga.webp" alt="Karthiga Rajendran">
                    <div class="team-modal-photo-overlay"></div>
                </div>
                <div class="team-modal-body">
                    <span class="team-modal-role">Co-Founder</span>
                    <h2 class="team-modal-name" id="modal-team-2-name">Karthiga Rajendran</h2>
                    <p class="team-modal-tagline">"Designing the human side of artificial intelligence."</p>
                    <p class="team-modal-bio">Karthiga Rajendran is the Co-Founder of Macincode and the driving force behind the company's operational excellence and client success culture. With a strong background in UX strategy, product design, and human-centred AI, she ensures that every solution Macincode builds is not just technically superior but delightfully intuitive. Karthiga brings a unique blend of empathy and analytical thinking to her work, helping clients translate complex business problems into elegant, AI-powered experiences that users genuinely love.</p>
                    <p class="team-modal-section-title">Areas of Expertise</p>
                    <div class="team-modal-skills">
                        <span class="team-modal-skill-tag">UX Strategy</span>
                        <span class="team-modal-skill-tag">Human-Centred Design</span>
                        <span class="team-modal-skill-tag">Client Success</span>
                        <span class="team-modal-skill-tag">Product Management</span>
                        <span class="team-modal-skill-tag">Brand Identity</span>
                        <span class="team-modal-skill-tag">AI Product Design</span>
                    </div>
                    <p class="team-modal-section-title">Connect</p>
                    <div class="team-modal-social">
                        <a href="#" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                        <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#" aria-label="Twitter / X"><i class="fa-brands fa-x-twitter"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: Praveen Kumar -->
    <div class="team-modal-overlay" id="modal-team-3" role="dialog" aria-modal="true" aria-labelledby="modal-team-3-name">
        <div class="team-modal-card">
            <button class="team-modal-close" aria-label="Close">&times;</button>
            <div class="team-modal-inner">
                <div class="team-modal-photo">
                    <img loading="lazy" decoding="async" src="images/Praveen.webp" alt="Praveen Kumar">
                    <div class="team-modal-photo-overlay"></div>
                </div>
                <div class="team-modal-body">
                    <span class="team-modal-role">Chief Technology Officer</span>
                    <h2 class="team-modal-name" id="modal-team-3-name">Praveen Kumar</h2>
                    <p class="team-modal-tagline">"Engineering the future, one intelligent system at a time."</p>
                    <p class="team-modal-bio">Praveen Kumar is Macincode's Chief Technology Officer and the architect behind the company's technical backbone. With deep expertise in machine learning, cloud-native architecture, and large-scale AI systems, Praveen leads a talented engineering team that turns ambitious AI concepts into robust, production-ready platforms. He has a proven track record of building scalable AI infrastructure for Fortune 500 clients and high-growth startups alike. Praveen champions engineering best practices, MLOps maturity, and a culture of continuous innovation within the tech team.</p>
                    <p class="team-modal-section-title">Areas of Expertise</p>
                    <div class="team-modal-skills">
                        <span class="team-modal-skill-tag">Machine Learning</span>
                        <span class="team-modal-skill-tag">MLOps &amp; AI Infrastructure</span>
                        <span class="team-modal-skill-tag">Cloud Architecture (AWS / GCP)</span>
                        <span class="team-modal-skill-tag">NLP &amp; Computer Vision</span>
                        <span class="team-modal-skill-tag">API Design</span>
                        <span class="team-modal-skill-tag">Engineering Leadership</span>
                    </div>
                    <p class="team-modal-section-title">Connect</p>
                    <div class="team-modal-social">
                        <a href="#" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                        <a href="#" aria-label="GitHub"><i class="fa-brands fa-github"></i></a>
                        <a href="#" aria-label="Twitter / X"><i class="fa-brands fa-x-twitter"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: Ragavendran Baskar -->
    <div class="team-modal-overlay" id="modal-team-4" role="dialog" aria-modal="true" aria-labelledby="modal-team-4-name">
        <div class="team-modal-card">
            <button class="team-modal-close" aria-label="Close">&times;</button>
            <div class="team-modal-inner">
                <div class="team-modal-photo">
                    <img loading="lazy" decoding="async" src="images/team-4.webp" alt="Ragavendran Baskar">
                    <div class="team-modal-photo-overlay"></div>
                </div>
                <div class="team-modal-body">
                    <span class="team-modal-role">Independent Director</span>
                    <h2 class="team-modal-name" id="modal-team-4-name">Ragavendran Baskar</h2>
                    <p class="team-modal-tagline">"Governance that builds trust and fuels growth."</p>
                    <p class="team-modal-bio">Ragavendran Baskar serves as Independent Director on Macincode's board, bringing over two decades of experience in corporate governance, strategic advisory, and technology investment. A seasoned industry leader, he has guided multiple technology companies through high-growth phases, regulatory landscapes, and international expansions. Ragavendran provides Macincode with independent oversight, strategic counsel, and access to a vast network of enterprise and institutional partners. His commitment to ethical AI governance and transparent corporate practices strengthens trust with clients and investors alike.</p>
                    <p class="team-modal-section-title">Areas of Expertise</p>
                    <div class="team-modal-skills">
                        <span class="team-modal-skill-tag">Corporate Governance</span>
                        <span class="team-modal-skill-tag">Strategic Advisory</span>
                        <span class="team-modal-skill-tag">Technology Investment</span>
                        <span class="team-modal-skill-tag">Regulatory Compliance</span>
                        <span class="team-modal-skill-tag">Risk Management</span>
                        <span class="team-modal-skill-tag">Board Leadership</span>
                    </div>
                    <p class="team-modal-section-title">Connect</p>
                    <div class="team-modal-social">
                        <a href="#" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                        <a href="#" aria-label="Twitter / X"><i class="fa-brands fa-x-twitter"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: Jegin Kumar -->
    <div class="team-modal-overlay" id="modal-team-5" role="dialog" aria-modal="true" aria-labelledby="modal-team-5-name">
        <div class="team-modal-card">
            <button class="team-modal-close" aria-label="Close">&times;</button>
            <div class="team-modal-inner">
                <div class="team-modal-photo">
                    <img loading="lazy" decoding="async" src="images/Jegin.webp" alt="Jegin Kumar">
                    <div class="team-modal-photo-overlay"></div>
                </div>
                <div class="team-modal-body">
                    <span class="team-modal-role">Operations Manager</span>
                    <h2 class="team-modal-name" id="modal-team-5-name">Jegin Kumar</h2>
                    <p class="team-modal-tagline">"Operational precision that powers every delivery."</p>
                    <p class="team-modal-bio">Jegin Kumar is the operational heartbeat of Macincode. As Operations Manager, he ensures that every project runs on time, within budget, and to the highest quality standards. With a sharp eye for process optimisation and a talent for cross-functional coordination, Jegin bridges the gap between strategy and execution—keeping clients informed, teams aligned, and workflows seamless. He has streamlined delivery pipelines that reduced project lead times by 35%, enabling Macincode to consistently exceed client expectations at scale.</p>
                    <p class="team-modal-section-title">Areas of Expertise</p>
                    <div class="team-modal-skills">
                        <span class="team-modal-skill-tag">Project Management</span>
                        <span class="team-modal-skill-tag">Process Optimisation</span>
                        <span class="team-modal-skill-tag">Agile &amp; Scrum</span>
                        <span class="team-modal-skill-tag">Resource Planning</span>
                        <span class="team-modal-skill-tag">Quality Assurance</span>
                        <span class="team-modal-skill-tag">Vendor &amp; Contract Management</span>
                    </div>
                    <p class="team-modal-section-title">Connect</p>
                    <div class="team-modal-social">
                        <a href="#" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                        <a href="#" aria-label="Twitter / X"><i class="fa-brands fa-x-twitter"></i></a>
                        <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: Santhoshraj Saravanan -->
    <div class="team-modal-overlay" id="modal-team-6" role="dialog" aria-modal="true" aria-labelledby="modal-team-6-name">
        <div class="team-modal-card">
            <button class="team-modal-close" aria-label="Close">&times;</button>
            <div class="team-modal-inner">
                <div class="team-modal-photo">
                    <img loading="lazy" decoding="async" src="images/team-6.webp" alt="Santhoshraj Saravanan">
                    <div class="team-modal-photo-overlay"></div>
                </div>
                <div class="team-modal-body">
                    <span class="team-modal-role">Marketing Head</span>
                    <h2 class="team-modal-name" id="modal-team-6-name">Santhoshraj Saravanan</h2>
                    <p class="team-modal-tagline">"Turning innovation into stories the world wants to hear."</p>
                    <p class="team-modal-bio">Santhoshraj Saravanan leads Macincode's marketing function with a data-driven, creativity-first mindset. As Marketing Head, he is responsible for building Macincode's brand presence, driving demand generation, and crafting compelling narratives around the company's AI capabilities. With expertise spanning digital marketing, content strategy, SEO, and growth hacking, Santhoshraj has grown Macincode's inbound pipeline by over 4× in two years. He also spearheads thought leadership initiatives, positioning Macincode as a trusted voice in the global AI industry.</p>
                    <p class="team-modal-section-title">Areas of Expertise</p>
                    <div class="team-modal-skills">
                        <span class="team-modal-skill-tag">Brand Strategy</span>
                        <span class="team-modal-skill-tag">Digital Marketing</span>
                        <span class="team-modal-skill-tag">Content &amp; SEO</span>
                        <span class="team-modal-skill-tag">Demand Generation</span>
                        <span class="team-modal-skill-tag">Social Media &amp; PR</span>
                        <span class="team-modal-skill-tag">Growth Hacking</span>
                    </div>
                    <p class="team-modal-section-title">Connect</p>
                    <div class="team-modal-social">
                        <a href="#" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                        <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Team Modal Script -->
    <script>
    (function () {
        var triggers = document.querySelectorAll('.team-member-trigger');
        var overlays = document.querySelectorAll('.team-modal-overlay');
        var closeButtons = document.querySelectorAll('.team-modal-close');

        function openModal(id) {
            var overlay = document.getElementById(id);
            if (!overlay) return;
            overlay.classList.add('active');
            document.body.style.overflow = 'hidden';
            overlay.querySelector('.team-modal-close').focus();
        }

        function closeModal(overlay) {
            overlay.classList.remove('active');
            document.body.style.overflow = '';
        }

        triggers.forEach(function (trigger) {
            trigger.addEventListener('click', function (e) {
                e.preventDefault();
                openModal(this.getAttribute('data-modal'));
            });
        });

        closeButtons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                closeModal(this.closest('.team-modal-overlay'));
            });
        });

        overlays.forEach(function (overlay) {
            overlay.addEventListener('click', function (e) {
                if (e.target === this) closeModal(this);
            });
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                overlays.forEach(function (overlay) {
                    if (overlay.classList.contains('active')) closeModal(overlay);
                });
            }
        });
    })();
    </script>

    <!-- Footer Start -->
    <?php include 'footer.php'; ?>
    <!-- Footer End -->

    <!-- Jquery Library File -->
    <script src="js/jquery-3.7.1.min.js"></script>
    <!-- Bootstrap js file -->
    <script src="js/bootstrap.min.js"></script>
    <!-- Validator js file -->
    <!-- SlickNav js file -->
    <script src="js/jquery.slicknav.js"></script>
    <!-- Swiper js file -->
    <!-- Counter js file -->
    <script src="js/jquery.waypoints.min.js"></script>
    <script src="js/jquery.counterup.min.js"></script>
    <!-- Magnific js file -->
    <script src="js/jquery.magnific-popup.min.js"></script>
    <!-- Parallax js -->
    <script src="js/parallaxie.js"></script>
    <!-- MagicCursor js file -->
    <script src="js/gsap.min.js"></script>
    <script src="js/magiccursor.js"></script>
    <!-- Text Effect js file -->
    <script src="js/SplitText.js"></script>
    <script src="js/ScrollTrigger.min.js"></script>
    <!-- SmoothScroll -->
    <!-- YTPlayer js File -->
    <!-- Wow js file -->
    <script src="js/wow.min.js"></script>
    <!-- Main Custom js file -->
    <script src="js/function.js"></script>
</body>

</html>