<?php
include_once __DIR__ . '/config.php';
$REC = require __DIR__ . '/data/recognition.php';
$meta = $REC['meta'];
$rank = $REC['ranking'];

$govItems = array_values(array_filter($REC['government'], function ($item) use ($SHOW_DPIIT) {
    if ($item['id'] === 'dpiit') {
        return !empty($SHOW_DPIIT) && !empty($item['cert_number']);
    }
    return ($item['status'] ?? '') === 'source_verified';
}));

$academicItems = array_values(array_filter($REC['academic'], function ($item) use ($SHOW_PRIDE_TRAINING) {
    if ($item['id'] === 'pride-sathyabama') {
        return !empty($SHOW_PRIDE_TRAINING);
    }
    return ($item['status'] ?? '') === 'source_verified';
}));
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1">
    <meta name="description" content="Explore Macincode’s startup ecosystem listing, public industry profiles, documented academic consultancy work and professional presence." />
    <meta name="keywords" content="macincode recognition, startupblink salem, macincode clutch, macincode goodfirms, macincode vendry, sathyabama consultancy, macincode profiles">
    <meta name="author" content="Macincode">
    <meta property="og:type" content="website" />
    <meta property="og:title" content="Recognition &amp; Industry Presence | Macincode" />
    <meta property="og:description" content="Explore Macincode’s startup ecosystem listing, public industry profiles, documented academic consultancy work and professional presence." />
    <meta property="og:site_name" content="Macincode" />
    <meta name="twitter:title" content="Recognition &amp; Industry Presence | Macincode" />
    <meta name="twitter:description" content="Explore Macincode’s startup ecosystem listing, public industry profiles, documented academic consultancy work and professional presence." />
    <title>Recognition &amp; Industry Presence | Macincode</title>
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
    <style>
        .rec-figure{margin:0;border:1px solid var(--dark-divider-color);border-radius:18px;overflow:hidden;background:#061224}
        .rec-figure img{display:block;width:100%;height:auto}
        .rec-figure figcaption{padding:14px 18px;font-size:13px;line-height:1.55;color:var(--text-color);background:var(--wb045);border-top:1px solid var(--divider-color)}
        .rec-meta-row{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-top:18px;padding-top:14px;border-top:1px solid var(--divider-color);font-size:12.5px;color:var(--text-color)}
        .rec-meta-row a{color:var(--accent-color);font-weight:600;text-decoration:none}
        .rec-meta-row a:hover{text-decoration:underline}
        .rec-scope{font-size:13.5px;color:var(--text-color);margin-top:12px!important;line-height:1.6}
        .rec-subnote{font-size:12.5px;color:var(--text-color);opacity:.88;margin-top:10px!important;font-style:italic}
        .rec-card-head{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap}
        .rec-links-inline{display:flex;flex-wrap:wrap;gap:16px;margin-top:16px}
        .rec-links-inline a{font-size:14px;font-weight:600;color:var(--accent-color);text-decoration:none}
        .rec-links-inline a:hover{text-decoration:underline}
        .rec-links-inline i{margin-left:5px;font-size:12px}
        .rec-registry-list{display:flex;flex-wrap:wrap;gap:12px;margin-top:14px}
        .rec-registry-link{display:inline-flex;align-items:center;gap:8px;padding:8px 14px;border:1px solid var(--dark-divider-color);border-radius:100px;font-size:13px;font-weight:600;color:var(--primary-color);text-decoration:none;background:var(--wb010);transition:border-color .25s ease,color .25s ease}
        .rec-registry-link:hover{border-color:var(--accent-color);color:var(--accent-color)}
        .rec-registry-link i{font-size:11px;color:var(--accent-color)}
        .rec-section-nav{display:flex;flex-wrap:wrap;justify-content:center;gap:10px;margin-top:26px}
        .rec-section-nav a{padding:8px 14px;border:1px solid var(--dark-divider-color);border-radius:100px;font-size:13px;color:var(--primary-color);text-decoration:none;transition:border-color .25s ease,color .25s ease}
        .rec-section-nav a:hover{border-color:var(--accent-color);color:var(--accent-color)}
        .rec-pill-accent{border-color:var(--accent-color)!important;color:var(--accent-color)!important}
        .rec-project-title{font-size:15.5px;font-weight:600;color:var(--primary-color);margin:14px 0 8px!important;line-height:1.45}
        .rec-academic-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:24px}
        .rec-profile-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:24px}
        @media (max-width:767px){.rec-profile-grid{grid-template-columns:1fr}}
    </style>
<?php include 'seo.php'; ?>
</head>
<body>

    <header class="main-header">
        <?php include('header.php'); ?>
    </header>

<div class="ent-theme" style="--accent-color:#22D3EE;--accent-secondary-color:#22D3EE">
    <!-- Hero -->
    <section class="ent-hero ent-hero-centered">
        <div class="ent-orb"></div>
        <div class="container">
            <nav class="ent-crumbs" aria-label="Breadcrumb">
                <a href="index.php">Home</a><span>/</span><a href="about.php">Company</a><span>/</span><em>Recognition &amp; Presence</em>
            </nav>
            <div class="ent-hero-copy">
                <span class="ent-eyebrow">Recognition &amp; industry presence</span>
                <h1 class="wow fadeInUp" data-cursor="-opaque">Recognised. Listed. <span>Building globally.</span></h1>
                <p class="ent-lead wow fadeInUp" data-wow-delay="0.2s">A transparent record of <?php echo htmlspecialchars($meta['entity']); ?>’s verified startup ecosystem listing, public technology directory profiles, documented academic consultancy work and official channels.</p>
                <div class="hero-btn wow fadeInUp" data-wow-delay="0.35s">
                    <a href="<?php echo htmlspecialchars($rank['url']); ?>" target="_blank" rel="noopener" class="btn-default btn-highlighted"><?php echo htmlspecialchars($rank['cta_label']); ?></a>
                    <a href="about.php" class="btn-default">About Macincode</a>
                </div>
                <nav class="rec-section-nav wow fadeInUp" data-wow-delay="0.45s" aria-label="Page sections">
                    <a href="#startup-ecosystem">Startup ecosystem</a>
                    <?php if (!empty($govItems)): ?><a href="#government-recognition">Government recognition</a><?php endif; ?>
                    <a href="#industry-directories">Industry directories</a>
                    <a href="#academic-work">Academic &amp; research</a>
                    <a href="#public-profiles">Public profiles</a>
                </nav>
            </div>
        </div>
    </section>

    <!-- Section A: Startup ecosystem ranking -->
    <div class="ent-section ent-first" id="startup-ecosystem">
        <div class="container">
            <div class="ent-feature-banner wow fadeInUp">
                <div class="row align-items-center g-4 g-lg-5">
                    <div class="col-lg-6">
                        <div class="rec-card-head" style="margin-bottom:16px">
                            <span class="ent-eyebrow" style="margin-bottom:0"><?php echo htmlspecialchars($rank['display_label']); ?></span>
                            <span class="ent-pill rec-pill-accent">Source verified</span>
                        </div>
                        <h2><?php echo htmlspecialchars($rank['name']); ?></h2>
                        <p><?php echo htmlspecialchars($rank['description']); ?></p>
                        <div class="ent-facts" style="margin-top:24px;margin-bottom:24px">
                            <div><b><?php echo htmlspecialchars($rank['score']); ?></b><span>SB Score</span></div>
                            <div><b>#<?php echo htmlspecialchars($rank['rank']); ?></b><span>Salem directory</span></div>
                            <div><b>Enterprise Tech</b><span>Software &amp; Data</span></div>
                            <div><b>Dec 2026</b><span>Last verified</span></div>
                        </div>
                        <div class="hero-btn">
                            <a href="<?php echo htmlspecialchars($rank['url']); ?>" target="_blank" rel="noopener" class="btn-default btn-highlighted"><?php echo htmlspecialchars($rank['cta_label']); ?> <i class="fa-solid fa-arrow-up-right-from-square" style="margin-left:6px;font-size:12px"></i></a>
                            <a href="<?php echo htmlspecialchars($rank['index_url']); ?>" target="_blank" rel="noopener" class="ent-textlink">StartupBlink Global Index <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <figure class="rec-figure">
                            <img src="<?php echo htmlspecialchars($rank['image']); ?>" width="<?php echo (int)$rank['image_width']; ?>" height="<?php echo (int)$rank['image_height']; ?>" alt="<?php echo htmlspecialchars($rank['image_alt']); ?>" loading="eager" decoding="async">
                            <figcaption><?php echo htmlspecialchars($rank['image_caption']); ?></figcaption>
                        </figure>
                    </div>
                </div>
            </div>
            <div class="ent-note">
                <strong>Scope note:</strong> This snapshot verifies Macincode’s position (#<?php echo htmlspecialchars($rank['rank']); ?>) and SB Score (<?php echo htmlspecialchars($rank['score']); ?>) in StartupBlink’s Salem startup ecosystem directory. Any India or South Asia figures reported by StartupBlink refer to the national/regional ecosystem index, not a company-level rank for Macincode.
            </div>
        </div>
    </div>

    <?php if (!empty($govItems)): ?>
    <!-- Section B: Government recognition (rendered only once verified certificate details exist and $SHOW_DPIIT is true) -->
    <div class="ent-section ent-alt" id="government-recognition">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-12">
                    <div class="section-title section-title-center">
                        <h3 class="wow fadeInUp">Government recognition</h3>
                        <h2 class="wow fadeInUp" data-wow-delay="0.15s" data-cursor="-opaque">Formal startup <span>recognition status</span></h2>
                    </div>
                </div>
            </div>
            <div class="rec-academic-grid">
                <?php foreach ($govItems as $item): ?>
                <div class="ent-card wow fadeInUp" style="height:auto;margin-bottom:0">
                    <div class="rec-card-head">
                        <div class="ent-card-icon"><i class="fa-solid fa-certificate"></i></div>
                        <span class="ent-pill rec-pill-accent"><?php echo htmlspecialchars($item['display_label']); ?></span>
                    </div>
                    <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                    <p><?php echo htmlspecialchars($item['description']); ?></p>
                    <p class="rec-scope"><strong>Entity:</strong> <?php echo htmlspecialchars($item['entity_name']); ?> &middot; <strong>CIN:</strong> <?php echo htmlspecialchars($item['cin']); ?></p>
                    <p class="rec-scope"><strong>Certificate No.:</strong> <?php echo htmlspecialchars($item['cert_number']); ?><?php if (!empty($item['cert_date'])): ?> &middot; <strong>Date:</strong> <?php echo htmlspecialchars($item['cert_date']); ?><?php endif; ?></p>
                    <div class="rec-meta-row">
                        <span>Last verified: <?php echo htmlspecialchars($item['last_verified']); ?></span>
                        <?php if (!empty($item['official_url'])): ?>
                        <a href="<?php echo htmlspecialchars($item['official_url']); ?>" target="_blank" rel="noopener">Verify official record <i class="fa-solid fa-arrow-up-right-from-square"></i></a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Section C: Industry directories -->
    <div class="ent-section ent-alt" id="industry-directories">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-12">
                    <div class="section-title section-title-center">
                        <h3 class="wow fadeInUp">Industry directories</h3>
                        <h2 class="wow fadeInUp" data-wow-delay="0.15s" data-cursor="-opaque">Public technology &amp; <span>agency profiles</span></h2>
                        <p class="wow fadeInUp" data-wow-delay="0.25s">These are public company listings and marketplace profiles—not awards, endorsements, or paid placements.</p>
                    </div>
                </div>
            </div>
            <div class="ent-grid3">
                <?php foreach ($REC['directories'] as $i => $dir): ?>
                <div class="ent-tile wow fadeInUp" data-wow-delay="<?php echo number_format($i * 0.1, 1); ?>s">
                    <div class="rec-card-head">
                        <div class="ent-card-icon"><i class="fa-solid <?php echo htmlspecialchars($dir['icon']); ?>"></i></div>
                        <span class="ent-pill"><?php echo htmlspecialchars($dir['display_label']); ?></span>
                    </div>
                    <h3><?php echo htmlspecialchars($dir['name']); ?></h3>
                    <p><?php echo htmlspecialchars($dir['description']); ?></p>
                    <?php if (!empty($dir['scope'])): ?>
                    <p class="rec-scope"><strong>Focus:</strong> <?php echo htmlspecialchars($dir['scope']); ?></p>
                    <?php endif; ?>
                    <?php if (!empty($dir['note'])): ?>
                    <p class="rec-subnote"><?php echo htmlspecialchars($dir['note']); ?></p>
                    <?php endif; ?>
                    <div class="rec-meta-row">
                        <span>Last verified: <?php echo htmlspecialchars($dir['last_verified']); ?></span>
                        <a href="<?php echo htmlspecialchars($dir['url']); ?>" target="_blank" rel="noopener"><?php echo htmlspecialchars($dir['cta_label']); ?> <i class="fa-solid fa-arrow-up-right-from-square"></i></a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Section D: Academic & research engagement -->
    <div class="ent-section" id="academic-work">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-12">
                    <div class="section-title section-title-center">
                        <h3 class="wow fadeInUp">Academic &amp; research engagement</h3>
                        <h2 class="wow fadeInUp" data-wow-delay="0.15s" data-cursor="-opaque">Documented <span>institutional work</span></h2>
                        <p class="wow fadeInUp" data-wow-delay="0.25s">Publicly indexed institutional publications referencing Macincode Technologies.</p>
                    </div>
                </div>
            </div>
            <div class="rec-academic-grid">
                <?php foreach ($academicItems as $acad): ?>
                <div class="ent-card wow fadeInUp" style="height:auto;margin-bottom:0">
                    <div class="rec-card-head">
                        <div class="ent-card-icon"><i class="fa-solid <?php echo htmlspecialchars($acad['icon']); ?>"></i></div>
                        <span class="ent-pill rec-pill-accent"><?php echo htmlspecialchars($acad['display_label']); ?></span>
                    </div>
                    <h3><?php echo htmlspecialchars($acad['name']); ?></h3>
                    <?php if (!empty($acad['project_title'])): ?>
                    <p class="rec-project-title">“<?php echo htmlspecialchars($acad['project_title']); ?>”</p>
                    <?php endif; ?>
                    <p><?php echo htmlspecialchars($acad['description']); ?></p>
                    <?php if (!empty($acad['source_label'])): ?>
                    <p class="rec-scope"><strong>Source:</strong> <?php echo htmlspecialchars($acad['source_label']); ?></p>
                    <?php endif; ?>
                    <?php if (!empty($acad['note'])): ?>
                    <p class="rec-subnote"><?php echo htmlspecialchars($acad['note']); ?></p>
                    <?php endif; ?>
                    <div class="rec-links-inline">
                        <a href="<?php echo htmlspecialchars($acad['url']); ?>" target="_blank" rel="noopener"><?php echo htmlspecialchars($acad['cta_label']); ?> <i class="fa-solid fa-arrow-up-right-from-square"></i></a>
                        <?php if (!empty($acad['secondary_url'])): ?>
                        <a href="<?php echo htmlspecialchars($acad['secondary_url']); ?>" target="_blank" rel="noopener"><?php echo htmlspecialchars($acad['secondary_label']); ?> <i class="fa-solid fa-arrow-up-right-from-square"></i></a>
                        <?php endif; ?>
                    </div>
                    <div class="rec-meta-row">
                        <span>Last verified: <?php echo htmlspecialchars($acad['last_verified']); ?></span>
                        <span>Public PDF record</span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Section E: Professional presence & corporate reference databases -->
    <div class="ent-section ent-alt" id="public-profiles">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-12">
                    <div class="section-title section-title-center">
                        <h3 class="wow fadeInUp">Professional presence</h3>
                        <h2 class="wow fadeInUp" data-wow-delay="0.15s" data-cursor="-opaque">Official channels &amp; <span>portfolio</span></h2>
                    </div>
                </div>
            </div>
            <div class="rec-profile-grid">
                <?php foreach ($REC['profiles'] as $i => $prof): ?>
                <div class="ent-tile wow fadeInUp" data-wow-delay="<?php echo number_format($i * 0.1, 1); ?>s" style="min-height:auto">
                    <div class="rec-card-head">
                        <div class="ent-card-icon"><i class="<?php echo htmlspecialchars($prof['icon']); ?>"></i></div>
                        <span class="ent-pill"><?php echo htmlspecialchars($prof['display_label']); ?></span>
                    </div>
                    <h3><?php echo htmlspecialchars($prof['name']); ?></h3>
                    <p><?php echo htmlspecialchars($prof['description']); ?></p>
                    <div class="rec-meta-row">
                        <span>Last verified: <?php echo htmlspecialchars($prof['last_verified']); ?></span>
                        <a href="<?php echo htmlspecialchars($prof['url']); ?>" target="_blank" rel="noopener"><?php echo htmlspecialchars($prof['cta_label']); ?> <i class="fa-solid fa-arrow-up-right-from-square"></i></a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="ent-note" style="margin-top:34px">
                <strong>Corporate information databases (reference only):</strong> Third-party registries provide public statutory filing details for <?php echo htmlspecialchars($meta['entity']); ?> (CIN: <?php echo htmlspecialchars($meta['cin']); ?>). They are not award issuers or recognition platforms.
                <div class="rec-registry-list">
                    <?php foreach ($REC['registries'] as $reg): ?>
                    <a class="rec-registry-link" href="<?php echo htmlspecialchars($reg['url']); ?>" target="_blank" rel="noopener"><?php echo htmlspecialchars($reg['name']); ?> <i class="fa-solid fa-arrow-up-right-from-square"></i></a>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="ent-note" style="margin-top:16px">
                <strong>Editorial transparency (snapshot: <?php echo htmlspecialchars($meta['last_verified_label']); ?>):</strong> We distinguish ecosystem rankings from directory listings, documented academic engagements, and public profiles. We do not publish unverified ratings, fabricated awards, or government recognition badges without checking the primary certificate. External links open in a new tab; third-party names and trademarks belong to their respective owners.
            </div>
        </div>
    </div>
</div>

<div class="cta-box">
    <div class="container">
        <div class="cta-box-box">
            <div class="cta-box-content">
                <div class="section-title">
                    <h3 class="wow fadeInUp">Let’s build</h3>
                    <h2 class="wow fadeInUp" data-wow-delay="0.2s">Ready to start a project?</h2>
                    <p class="wow fadeInUp" data-wow-delay="0.4s">We build enterprise software, AI-powered solutions and intelligent automation for teams worldwide.</p>
                </div>
                <div class="cta-box-body wow fadeInUp" data-wow-delay="0.6s">
                    <a href="/contact" class="btn-default btn-highlighted">Talk to our team</a>
                    <a href="portfolio.php" class="btn-default">See case studies</a>
                </div>
            </div>
        </div>
    </div>
</div>

    <?php include 'footer.php'; ?>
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
