<?php $STACK=require __DIR__.'/data/tech-stack.php'; ?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1">
    <meta name="description" content="The technology Macincode builds with: LLMs, agent frameworks, evaluation, Python and Node backends, React and Next.js, data stores and cloud platforms." />
    <meta name="keywords" content="tech stack, ai tech stack, langgraph fastapi nextjs, development stack">
    <meta name="author" content="Macincode">
    <meta property="og:type" content="website" />
    <meta property="og:title" content="Our Tech Stack: AI, Backend, Frontend, Cloud | Macincode" />
    <meta property="og:description" content="The technology Macincode builds with: LLMs, agent frameworks, evaluation, Python and Node backends, React and Next.js, data stores and cloud platforms." />
    <meta property="og:site_name" content="Macincode" />
    <title>Our Tech Stack: AI, Backend, Frontend, Cloud | Macincode</title>
    <link rel="shortcut icon" type="image/x-icon" href="images/favicon.webp">
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&amp;display=swap" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet" media="screen">
    <link href="css/slicknav.min.css" rel="stylesheet">
    <link href="css/all.min.css" rel="stylesheet" media="screen">
    <link href="css/animate.css" rel="stylesheet">
    <link rel="stylesheet" href="css/magnific-popup.css">
    <link rel="stylesheet" href="css/mousecursor.css">
    <link href="css/custom.css" rel="stylesheet" media="screen">
<?php include 'seo.php'; ?>
</head>
<body>
    
    <header class="main-header">
        <?php include('header.php'); ?>
    </header><div class="ent-theme" style="--accent-color:#3DA9FC;--accent-secondary-color:#3DA9FC"><section class="ent-hero ent-hero-centered"><div class="ent-orb"></div><div class="container"><nav class="ent-crumbs"><a href="index.php">Home</a><span>/</span><a href="free-tools.php">Resources</a><span>/</span><em>Tech Stack</em></nav><div class="ent-hero-copy"><span class="ent-eyebrow">Tech stack</span><h1 class="wow fadeInUp" data-cursor="-opaque">The stack we build with, <span>and why</span></h1><p class="ent-lead wow fadeInUp" data-wow-delay="0.2s">Typical choices across AI, backend, frontend, data and cloud. We adapt to your environment, security policy and existing cloud.</p><div class="hero-btn wow fadeInUp" data-wow-delay="0.4s"><a href="/contact" class="btn-default btn-highlighted">Talk to our engineers</a><a href="ai-models.php" class="btn-default">Compare AI models</a></div></div></div></section><div class="ent-section ent-first"><div class="container"><div class="ent-stackgrid"><?php foreach($STACK as $g): ?>
<div class="ent-stackcard wow fadeInUp"><div class="ent-stackhead"><span class="ent-card-icon"><i class="fa-solid <?php echo $g['icon']; ?>"></i></span><div><h3><?php echo htmlspecialchars($g['name']); ?></h3><p><?php echo htmlspecialchars($g['blurb']); ?></p></div></div>
<ul class="ent-stackitems"><?php foreach($g['items'] as $it): ?><li><?php if(!empty($it[1])): ?><i class="fa-brands <?php echo $it[1]; ?>"></i><?php else: ?><i class="fa-solid fa-circle-check"></i><?php endif; ?><span><?php echo htmlspecialchars($it[0]); ?><?php if(!empty($it[2])): ?><small><?php echo htmlspecialchars($it[2]); ?></small><?php endif; ?></span></li><?php endforeach; ?></ul></div>
<?php endforeach; ?></div></div></div><div class="ent-section ent-alt"><div class="container"><div class="row section-row"><div class="col-lg-12"><div class="section-title section-title-center"><h3 class="wow fadeInUp">How we choose</h3><h2 class="wow fadeInUp" data-wow-delay="0.2s" data-cursor="-opaque">Four rules <span>behind every stack decision</span></h2></div></div></div><div class="row"><div class="col-lg-3 col-md-6"><div class="ent-card wow fadeInUp" data-wow-delay="0.0s"><div class="ent-card-icon"><i class="fa-solid fa-bullseye"></i></div><h3>Fit over fashion</h3><p>The simplest tool that meets the requirement, not the newest one.</p></div></div><div class="col-lg-3 col-md-6"><div class="ent-card wow fadeInUp" data-wow-delay="0.1s"><div class="ent-card-icon"><i class="fa-solid fa-shield-halved"></i></div><h3>Security and data policy first</h3><p>Where data lives, who can see it and which providers are approved come before model choice.</p></div></div><div class="col-lg-3 col-md-6"><div class="ent-card wow fadeInUp" data-wow-delay="0.3s"><div class="ent-card-icon"><i class="fa-solid fa-arrows-left-right"></i></div><h3>Avoid lock-in</h3><p>Model and vendor calls sit behind thin interfaces so you can switch with tested changes.</p></div></div><div class="col-lg-3 col-md-6"><div class="ent-card wow fadeInUp" data-wow-delay="0.4s"><div class="ent-card-icon"><i class="fa-solid fa-chart-line"></i></div><h3>Measured, not assumed</h3><p>Every AI component ships with an evaluation set and thresholds.</p></div></div></div></div></div><div class="ent-section"><div class="container"><div class="ent-feature-banner wow fadeInUp"><div class="row align-items-center"><div class="col-lg-8"><span class="ent-eyebrow">Explore more</span><h2>Choosing models and tools?</h2><p>Compare current AI models, browse tools by category, or run the numbers on cost and savings.</p></div><div class="col-lg-4 text-lg-end"><a href="ai-models.php" class="btn-default btn-highlighted">AI model directory</a> <a href="ai-tools.php" class="btn-default" style="margin-top:10px">AI tools directory</a></div></div></div></div></div></div><div class="cta-box"><div class="container"><div class="cta-box-box"><div class="cta-box-content"><div class="section-title"><h3 class="wow fadeInUp">Let's build</h3><h2 class="wow fadeInUp" data-wow-delay="0.2s">Need help building with this stack?</h2><p class="wow fadeInUp" data-wow-delay="0.4s">Tell us what you are building. Our engineers will recommend the right components and a first release.</p></div><div class="cta-box-body wow fadeInUp" data-wow-delay="0.6s"><a href="/contact" class="btn-default btn-highlighted">Talk to our engineers</a><a href="estimator.php" class="btn-default">Estimate your project</a></div></div></div></div></div><?php include 'footer.php'; ?>
    <script src="js/jquery-3.7.1.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.slicknav.js"></script>
    <script src="js/jquery.waypoints.min.js"></script>
    <script src="js/jquery.counterup.min.js"></script>
    <script src="js/jquery.magnific-popup.min.js"></script>
    <script src="js/parallaxie.js"></script>
    <script src="js/gsap.min.js"></script>
    <script src="js/magiccursor.js"></script>
    <script src="js/SplitText.js"></script>
    <script src="js/ScrollTrigger.min.js"></script>
    <script src="js/wow.min.js"></script>
    <script src="js/function.js"></script>
</body>
</html>
