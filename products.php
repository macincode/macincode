<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Meta -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1">
    <meta name="description" content="Discover our comprehensive suite of business applications and AI-powered solutions. From CRM and project management to marketing automation and infrastructure monitoring." />
    <meta name="keywords" content="business apps, ai solutions, crm, project management, marketing automation, infrastructure monitoring, saas products">
    <meta name="author" content="Macincode">
    <meta property="og:type" content="website" />
    <meta property="og:title" content="Business Apps & AI Solutions | Macincode Products" />
    <meta property="og:description" content="Discover our comprehensive suite of business applications and AI-powered solutions. From CRM and project management to marketing automation and infrastructure monitoring." />
    <meta property="og:site_name" content="Macincode" />
    <meta name="twitter:title" content="Business Apps & AI Solutions | Macincode Products" />
    <meta name="twitter:description" content="Discover our comprehensive suite of business applications and AI-powered solutions. From CRM and project management to marketing automation and infrastructure monitoring." />

    <!-- Page Title -->
    <title>Business Apps & AI Solutions | Macincode Products</title>
    <!-- Favicon Icon -->
    <link rel="shortcut icon" type="image/x-icon" href="images/favicon.webp">
    <!-- Google Fonts Css-->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&display=swap" rel="stylesheet">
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
    <link href="css/custom.css" rel="stylesheet" media="screen">
    
    <!-- Custom Products Styles -->
    <style>
        .products-hero {
            padding: 120px 0 80px;
            background: #ffffff;
            background-image: 
                linear-gradient(to right, rgba(0,0,0,0.03) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(0,0,0,0.03) 1px, transparent 1px);
            background-size: 40px 40px;
            text-align: center;
        }

        .products-section {
            padding: 80px 0;
            background: #ffffff;
        }

        .category-section {
            margin-bottom: 8rem;
        }

        .category-header {
            text-align: center;
            margin-bottom: 5rem;
        }

        .category-title {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 1rem;
            color: #1e293b;
        }

        .category-desc {
            font-size: 1.2rem;
            color: #64748b;
            max-width: 600px;
            margin: 0 auto;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
        }

        @media (min-width: 1200px) {
            .products-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        .product-card {
            background: #ffffff;
            border-radius: 24px;
            padding: 3rem;
            border: 1px solid #e2e8f0;
            transition: all 0.4s ease;
            cursor: pointer;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        }

        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 80px rgba(0, 0, 0, 0.15);
            border-color: #000000;
        }

        .product-icon {
            width: 160px;
            height: 80px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 2rem;
            font-size: 2rem;
        }

        .product-icon img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 8px;
        }

        .product-name {
            font-size: 1.75rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: #1e293b;
        }

        .product-tagline {
            color: #64748b;
            margin-bottom: 2rem;
            line-height: 1.6;
            font-size: 1.1rem;
        }

        .product-features {
            list-style: none;
            margin-bottom: 2.5rem;
            padding: 0;
        }

        .product-features li {
            color: #64748b;
            margin-bottom: 0.75rem;
            font-size: 0.95rem;
            position: relative;
            padding-left: 1.5rem;
        }

        .product-features li::before {
            content: '✓';
            color: #000000;
            margin-right: 0.75rem;
            font-weight: bold;
            position: absolute;
            left: 0;
        }

        .product-actions {
            display: flex;
            gap: 1rem;
        }

        .btn-product {
            padding: 0.75rem 1.5rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            text-align: center;
            flex: 1;
            background: linear-gradient(135deg, #000000, #333333);
            color: white;
            border: none;
        }

        .btn-product:hover {
            transform: translateY(-2px);
            color: white;
            text-decoration: none;
        }

        .category-nav {
            position: fixed;
            right: 2rem;
            top: 50%;
            transform: translateY(-50%);
            z-index: 500;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .category-nav-item {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 50px;
            padding: 0.75rem 1.5rem;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            font-size: 0.85rem;
            font-weight: 500;
            color: #64748b;
            white-space: nowrap;
        }

        .category-nav-item.active {
            background: linear-gradient(135deg, #000000, #333333);
            color: white;
            border-color: transparent;
        }

        .category-nav-item:hover:not(.active) {
            background: #f8fafc;
            color: #1e293b;
        }

        .mobile-quick-nav {
            display: none;
            position: fixed;
            bottom: 6rem;
            right: 2rem;
            z-index: 1000;
        }

        .quick-nav-toggle {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, #000000, #333333);
            color: white;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            transition: all 0.3s ease;
        }

        .quick-nav-menu {
            position: absolute;
            bottom: 70px;
            right: 0;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
            transition: all 0.3s ease;
            min-width: 200px;
        }

        .quick-nav-menu.active {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .quick-nav-item {
            display: block;
            padding: 1rem 1.5rem;
            color: #64748b;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            border-bottom: 1px solid #f1f5f9;
            transition: all 0.3s ease;
        }

        .quick-nav-item:last-child {
            border-bottom: none;
        }

        .quick-nav-item:hover {
            background: #f8fafc;
            color: #1e293b;
            text-decoration: none;
        }

        @media (max-width: 768px) {
            .products-grid {
                grid-template-columns: 1fr;
            }
            
            .product-actions {
                flex-direction: column;
            }
            
            .category-nav {
                display: none;
            }
            
            .mobile-quick-nav {
                display: block;
            }
        }
    </style>
<?php include 'seo.php'; ?>
<meta name="robots" content="noindex">
</head>

<body>

    <!-- Preloader Start -->
    
    <!-- Preloader End -->

    <!-- Header Start -->
    <header class="main-header">
        <?php include('header.php'); ?>
    </header>
    <!-- Header End -->

    <!-- Page Header Start -->
    <div class="page-header">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <!-- Page Header Box Start -->
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque" style="font-size: 4rem; font-weight: 900;">Business Apps & Solutions</h1>
                        <nav class="wow fadeInUp" data-wow-delay="0.25s">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">products</li>
                            </ol>
                        </nav>
                    </div>
                    <!-- Page Header Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Header End -->

    <!-- Products Hero Section Start -->
    <div class="products-hero">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title section-title-center">
                        <p class="wow fadeInUp" data-wow-delay="0.4s" style="font-size: 2rem;">Standalone enterprise-grade applications that can be adopted individually based on your specific business needs. Perfect for teams looking for specialized solutions.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Products Hero Section End -->

    <!-- Products Section Start -->
    <div class="products-section">
        <div class="container">

            <!-- Customer & Team Success -->
            <div class="category-section" id="customer-success">
                <div class="category-header">
                    <h2 class="category-title wow fadeInUp">Customer & Team Success</h2>
                    <p class="category-desc wow fadeInUp" data-wow-delay="0.2s">Build stronger relationships and streamline team operations</p>
                </div>
                <div class="products-grid">
                    <div class="product-card wow fadeInUp">
                        <div class="product-icon">
                            <img src="images/logo.svg" alt="ManageSight">
                        </div>
                        <h3 class="product-name">ManageSight</h3>
                        <p class="product-tagline">All-In-One Business Suite for SMB's</p>
                        <ul class="product-features">
                            <li>Project management & tracking</li>
                            <li>Recruitment ATS system</li>
                            <li>Payroll management</li>
                            <li>Team productivity analytics</li>
                        </ul>
                        <div class="product-actions">
                            <a href="https://managesight.com" class="btn-product" target="_blank">Visit ManageSight</a>                            
                        </div>
                    </div>
                    
                    <div class="product-card wow fadeInUp" data-wow-delay="0.2s">
                        <div class="product-icon">  
                            <img src="images/logo.svg" alt="AIO Agent" width="120" height="40">
                        </div>
                        <h3 class="product-name">AIO Agent</h3>
                        <p class="product-tagline">No-Code Agent Workflow Builder</p>
                        <ul class="product-features">
                            <li>Smart Agent Builder</li>
                            <li>Advanced nodes library</li>
                            <li>Build AI agents faster</li>
                            <li>Built-in compliance features</li>
                        </ul>
                        <div class="product-actions">
                            <a href="https://aioagent.ai" class="btn-product" target="_blank">Visit AIO Agent</a>                           
                        </div>
                    </div>

                    <div class="product-card wow fadeInUp" data-wow-delay="0.4s">
                        <div class="product-icon">
                            <img src="images/logo.svg" alt="CloveCRM">
                        </div>
                        <h3 class="product-name">CloveCRM</h3>
                        <p class="product-tagline">Deal Management CRM for Sales Teams</p>
                        <ul class="product-features">
                            <li>Advanced deal pipeline management</li>
                            <li>Customer relationship tracking</li>
                            <li>Sales analytics and reporting</li>
                            <li>Team collaboration tools</li>
                        </ul>
                        <div class="product-actions">
                            <a href="https://clovecrm.com" class="btn-product" target="_blank">Visit CloveCRM</a>                           
                        </div>
                    </div>

                    <div class="product-card wow fadeInUp" data-wow-delay="0.6s">
                        <div class="product-icon">
                            <img src="images/logo.svg" alt="RecCrux" width="120" height="40">
                        </div>
                        <h3 class="product-name">RecCrux</h3>
                        <p class="product-tagline">Subscription Billing Management</p>
                        <ul class="product-features">
                            <li>Customizable subscription plans</li>
                            <li>Automatic payment processing</li>
                            <li>One-Time & Recurring Solution</li>
                            <li>Dynamic product, Customizable Checkout</li>
                        </ul>
                        <div class="product-actions">
                            <a href="https://reccrux.macincode.com" class="btn-product" target="_blank">Visit RecCrux</a>                        
                        </div>
                    </div>

                    <div class="product-card wow fadeInUp" data-wow-delay="0.8s">
                        <div class="product-icon">
                            <img src="images/logo.svg" alt="HelpDesk360" width="120" height="40">
                        </div>
                        <h3 class="product-name">HelpDesk360</h3>
                        <p class="product-tagline">Customer Support & Ticketing Solution</p>
                        <ul class="product-features">
                            <li>Advanced ticketing system</li>
                            <li>Multi-channel support</li>
                            <li>Knowledge base management</li>
                            <li>Customer satisfaction tracking</li>
                        </ul>
                        <div class="product-actions">
                            <a href="https://support360.macincode.com" class="btn-product" target="_blank">Visit HelpDesk360</a>                        
                        </div>
                    </div>
                </div>
            </div>

            <!-- Marketing & Growth Tools -->
            <div class="category-section" id="marketing-tools">
                <div class="category-header">
                    <h2 class="category-title wow fadeInUp">Marketing & Growth Tools</h2>
                    <p class="category-desc wow fadeInUp" data-wow-delay="0.2s">AI-powered marketing solutions that drive growth</p>
                </div>                
                <div class="products-grid">
                    <div class="product-card wow fadeInUp">
                        <div class="product-icon">
                            <img src="images/logo.svg" alt="Clops Suite" width="120" height="40">
                        </div>
                        <h3 class="product-name">Clops Suite</h3>
                        <p class="product-tagline">Integrated Advertising Platform</p>
                        <ul class="product-features">
                            <li>Run campaigns on digital displays and screens</li>
                            <li>Brand Discovery, Interactive boards & showcases</li>
                            <li>Run ads on local shop TVs and screens</li>
                            <li>Run ads and videos at events</li>
                        </ul>
                        <div class="product-actions">
                            <a href="https://clopsai.com" class="btn-product" target="_blank">Visit Clops Suite</a>                        
                        </div>
                    </div>

                    <div class="product-card wow fadeInUp" data-wow-delay="0.2s">
                        <div class="product-icon">
                            <img src="images/logo.svg" alt="Wot247" width="120" height="40">
                        </div>
                        <h3 class="product-name">Wot247</h3>
                        <p class="product-tagline">WhatsApp Marketing & Engagement Automation</p>
                        <ul class="product-features">
                            <li>WhatsApp marketing automation</li>
                            <li>Customer engagement tools</li>
                            <li>Campaign analytics</li>
                            <li>Multi-channel messaging</li>
                        </ul>
                        <div class="product-actions">
                            <a href="https://wot247.com" class="btn-product" target="_blank">Visit Wot247</a>                        
                        </div>
                    </div>

                    <div class="product-card wow fadeInUp" data-wow-delay="0.4s">
                        <div class="product-icon">
                            <img src="images/logo.svg" alt="DynoQR" width="120" height="40">
                        </div>
                        <h3 class="product-name">DynoQR</h3>
                        <p class="product-tagline">Dynamic, Customizable & Trackable QR Codes</p>
                        <ul class="product-features">
                            <li>Convert your social media followers</li>
                            <li>Customizable QR code generation</li>
                            <li>Real-Time Campaign analytics</li>
                            <li>Bio Link Management</li>
                        </ul>
                        <div class="product-actions">
                            <a href="https://bio.hypexstudio.com" class="btn-product" target="_blank">Visit DynoQR</a>                        
                        </div>
                    </div>

                    <div class="product-card wow fadeInUp" data-wow-delay="0.8s">
                        <div class="product-icon">
                            <img src="images/logo.svg" alt="HorizoAI">
                        </div>
                        <h3 class="product-name">HorizoAI</h3>
                        <p class="product-tagline">A Unified AI tools for Marketing Team</p>
                        <ul class="product-features">
                            <li>AI content generation</li>
                            <li>Campaign optimization</li>
                            <li>Marketing strategy insights</li>
                            <li>Performance analytics</li>
                        </ul>
                        <div class="product-actions">
                            <a href="https://www.horizoai.com" class="btn-product" target="_blank">Visit Horizo</a>                       
                        </div>
                    </div>

                    <div class="product-card wow fadeInUp" data-wow-delay="1s">
                        <div class="product-icon">
                            <img src="images/logo.svg" alt="Fisma" width="120" height="40">
                        </div>
                        <h3 class="product-name">Fisma</h3>
                        <p class="product-tagline">Social Media Automation Platform</p>
                        <ul class="product-features">
                            <li>Automated social media posting</li>
                            <li>Content scheduling & planning</li>
                            <li>Multi-platform management</li>
                            <li>Analytics and performance tracking</li>
                        </ul>
                        <div class="product-actions">
                            <a href="https://media.clopsai.com/login" class="btn-product" target="_blank">Visit Fisma</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Infrastructure & Dev Tools -->
            <div class="category-section" id="infrastructure">
                <div class="category-header">
                    <h2 class="category-title wow fadeInUp">Infrastructure & Dev Tools</h2>
                    <p class="category-desc wow fadeInUp" data-wow-delay="0.2s">Keep your systems running smoothly</p>
                </div>
                <div class="products-grid">
                    <div class="product-card wow fadeInUp">
                        <div class="product-icon">
                            <img src="images/logo.svg" alt="Matrix" width="120" height="40">
                        </div>
                        <h3 class="product-name">Matrix</h3>
                        <p class="product-tagline">Server, DNS & Infrastructure Monitoring</p>
                        <ul class="product-features">
                            <li>Server monitoring</li>
                            <li>DNS management</li>
                            <li>Real-time alerts</li>
                            <li>Performance analytics</li>
                        </ul>
                        <div class="product-actions">
                            <a href="https://matrix.clopsai.com" class="btn-product" target="_blank">Visit Matrix</a>                            
                        </div>
                    </div>
                    
                    <div class="product-card wow fadeInUp" data-wow-delay="0.2s">
                        <div class="product-icon">
                            <img src="images/logo.svg" alt="MTE Editor" width="120" height="40">
                        </div>
                        <h3 class="product-name">MTE Editor</h3>
                        <p class="product-tagline">AI-Powered Rich Text & WYSIWYG Editor</p>
                        <ul class="product-features">
                            <li>WYSIWYG rich text editor</li>
                            <li>AI writing assistance</li>
                            <li>Content templates</li>
                            <li>Collaboration features</li>
                        </ul>
                        <div class="product-actions">
                            <a href="https://www.icloudtec.com" class="btn-product" target="_blank">Visit MTE Editor</a>
                        </div>
                    </div>

                    <div class="product-card wow fadeInUp" data-wow-delay="0.4s">
                        <div class="product-icon">
                            <img src="images/logo.svg" alt="MSL" width="120" height="40">
                        </div>
                        <h3 class="product-name">MSL</h3>
                        <p class="product-tagline">Modern Systems Language for High-Performance Computing</p>
                        <ul class="product-features">
                            <li>High-performance system programming</li>
                            <li>Memory-safe language design</li>
                            <li>Cross-platform compatibility</li>
                            <li>Modern syntax and tooling</li>
                        </ul>
                        <div class="product-actions">
                            <a href="https://mslang.org" class="btn-product" target="_blank">Visit MSL</a>
                        </div>
                    </div>

                    <div class="product-card wow fadeInUp" data-wow-delay="0.6s">
                        <div class="product-icon">
                            <span style="font-size: 2rem;">🔗</span>
                        </div>
                        <h3 class="product-name">Request Integration</h3>
                        <p class="product-tagline">Need to connect with your existing tools? We'll build the integration you need.</p>
                        <ul class="product-features">
                            <li>Custom API integrations</li>
                            <li>Third-party app connections</li>
                            <li>Data synchronization</li>
                            <li>Seamless workflow automation</li>
                        </ul>
                        <div class="product-actions">
                            <a href="mailto:sales@macincode.com?subject=Integration Request" class="btn-product">Request Integration</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Category Navigation -->
        <div class="category-nav">
            <div class="category-nav-item active" data-category="customer-success">
                <span>Customer & Team Success</span>
            </div>
            <div class="category-nav-item" data-category="marketing-tools">
                <span>Marketing & Growth</span>
            </div>
            <div class="category-nav-item" data-category="infrastructure">
                <span>Infrastructure</span>
            </div>
        </div>

        <!-- Mobile Quick Navigation -->
        <div class="mobile-quick-nav">
            <button class="quick-nav-toggle" id="quickNavToggle">☰</button>
            <div class="quick-nav-menu" id="quickNavMenu">
                <a href="#customer-success" class="quick-nav-item" data-category="customer-success">Customer & Team Success</a>
                <a href="#marketing-tools" class="quick-nav-item" data-category="marketing-tools">Marketing & Growth</a>
                <a href="#infrastructure" class="quick-nav-item" data-category="infrastructure">Infrastructure & Dev Tools</a>
            </div>
        </div>
    </div>
    <!-- Products Section End -->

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

    <!-- Custom Products JavaScript -->
    <script>
        // Category navigation functionality
        document.addEventListener('DOMContentLoaded', () => {
            const categoryNavItems = document.querySelectorAll('.category-nav-item');
            const mobileCategoryBtns = document.querySelectorAll('.mobile-category-btn');
            
            function scrollToCategory(category) {
                const targetSection = document.querySelector(`#${category}`);
                if (targetSection) {
                    targetSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            }
            
            // Desktop navigation
            categoryNavItems.forEach(item => {
                item.addEventListener('click', () => {
                    const category = item.dataset.category;
                    categoryNavItems.forEach(nav => nav.classList.remove('active'));
                    item.classList.add('active');
                    scrollToCategory(category);
                });
            });
            
            // Mobile quick navigation
            const quickNavToggle = document.getElementById('quickNavToggle');
            const quickNavMenu = document.getElementById('quickNavMenu');
            const quickNavItems = document.querySelectorAll('.quick-nav-item');
            
            if (quickNavToggle && quickNavMenu) {
                quickNavToggle.addEventListener('click', () => {
                    quickNavMenu.classList.toggle('active');
                });
                
                quickNavItems.forEach(item => {
                    item.addEventListener('click', (e) => {
                        e.preventDefault();
                        const category = item.dataset.category;
                        scrollToCategory(category);
                        quickNavMenu.classList.remove('active');
                    });
                });
                
                // Close menu when clicking outside
                document.addEventListener('click', (e) => {
                    if (!quickNavToggle.contains(e.target) && !quickNavMenu.contains(e.target)) {
                        quickNavMenu.classList.remove('active');
                    }
                });
            }
        });
    </script>

</body>

</html>