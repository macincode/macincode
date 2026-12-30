<?php $CATS=require __DIR__.'/data/ai-tools.php'; $nt=0; foreach($CATS as $c){$nt+=count($c['tools']);} ?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1">
    <meta name="description" content="An independent directory of AI tools by category, with notes on where point solutions break and when a custom build makes sense." />
    <meta name="keywords" content="ai tools directory, best ai tools for business, ai automation tools, rag tools, agent frameworks, build vs buy ai">
    <meta name="author" content="Macincode">
    <meta property="og:type" content="website" />
    <meta property="og:title" content="AI Tools Directory: Coding, Automation, Agents, RAG | Macincode" />
    <meta property="og:description" content="An independent directory of AI tools by category, with notes on where point solutions break and when a custom build makes sense." />
    <meta property="og:site_name" content="Macincode" />
    <title>AI Tools Directory: Coding, Automation, Agents, RAG | Macincode</title>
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
    </header><div class="ent-theme" style="--accent-color:#2EC4B6;--accent-secondary-color:#2EC4B6"><section class="ent-hero ent-hero-centered"><div class="ent-orb"></div><div class="container"><nav class="ent-crumbs"><a href="index.php">Home</a><span>/</span><a href="free-tools.php">Resources</a><span>/</span><em>AI Tools Directory</em></nav><div class="ent-hero-copy"><span class="ent-eyebrow">AI tools directory</span><h1 class="wow fadeInUp" data-cursor="-opaque">The AI tools worth knowing, <span>and where they stop</span></h1><p class="ent-lead wow fadeInUp" data-wow-delay="0.2s">A curated, independent list of tools across coding, automation, agents, retrieval, voice and documents, with honest notes on where point solutions break and what a custom build adds.</p><div class="hero-btn wow fadeInUp" data-wow-delay="0.4s"><a href="#tools-search" class="btn-default btn-highlighted">Search the directory</a><a href="/contact" class="btn-default">Talk to an engineer</a></div></div></div></section><div class="ent-section ent-tight" style="padding-top:0"><div class="container"><div class="ent-facts"><div><b><?php echo $nt; ?></b><span>tools listed</span></div><div><b><?php echo count($CATS); ?></b><span>categories</span></div><div><b>0</b><span>paid placements</span></div><div><b>Build vs buy</b><span>notes in every category</span></div></div></div></div><div class="ent-section ent-first" id="tools-search"><div class="container">
<div class="ent-tablebar"><input type="search" id="tl-search" class="form-control ent-search" placeholder="Search tools, e.g. vector, voice, n8n  (press / to focus)" aria-label="Search tools"></div>
<div class="ent-chiprow"><?php foreach($CATS as $c): ?><a href="#cat-<?php echo $c['slug']; ?>"><i class="fa-solid <?php echo $c['icon']; ?>"></i> <?php echo htmlspecialchars($c['name']); ?></a><?php endforeach; ?></div>
<?php foreach($CATS as $c): ?>
<section class="ent-cat" id="cat-<?php echo $c['slug']; ?>">
<div class="ent-cat-head"><span class="ent-card-icon"><i class="fa-solid <?php echo $c['icon']; ?>"></i></span><div><h3><?php echo htmlspecialchars($c['name']); ?></h3><p><?php echo htmlspecialchars($c['blurb']); ?></p></div></div>
<div class="ent-cat-grid"><div class="ent-breaks"><h4>Where a point solution breaks</h4><ul><?php foreach($c['breaks'] as $x): ?><li><?php echo htmlspecialchars($x); ?></li><?php endforeach; ?></ul><p>A custom build ties the tool to your data, rules and systems, with evaluation and guardrails.</p><a href="/contact" class="ent-textlink" style="padding:0">Talk to an engineer <i class="fa-solid fa-arrow-right"></i></a></div>
<div class="ent-toolgrid"><?php foreach($c['tools'] as $t): ?>
<a class="ent-toolcard" href="<?php echo htmlspecialchars($t[1]); ?>" target="_blank" rel="noopener nofollow"><b><?php echo htmlspecialchars(strtoupper(mb_substr($t[0],0,1))); ?></b><div><strong><?php echo htmlspecialchars($t[0]); ?></strong><span><?php echo htmlspecialchars($t[2]); ?></span></div><i class="fa-solid fa-arrow-up-right-from-square"></i></a>
<?php endforeach; ?></div></div></section>
<?php endforeach; ?>
<p class="ent-noresults" id="tl-none" style="display:none">No tools match that search. Try a broader term.</p>
</div></div><div class="ent-section ent-tight"><div class="container"><div class="ent-note"><strong>About this directory:</strong> independent and not exhaustive. Macincode takes no payment for listings and is not affiliated with these vendors. Product names and trademarks belong to their owners. Check each vendor for current features and pricing.</div></div></div></div><div class="cta-box"><div class="container"><div class="cta-box-box"><div class="cta-box-content"><div class="section-title"><h3 class="wow fadeInUp">Let's build</h3><h2 class="wow fadeInUp" data-wow-delay="0.2s">Want this built for your business?</h2><p class="wow fadeInUp" data-wow-delay="0.4s">Tell us the outcome you need. We will recommend the right models, tools and team, and a first step.</p></div><div class="cta-box-body wow fadeInUp" data-wow-delay="0.6s"><a href="/contact" class="btn-default btn-highlighted">Book a scoping session</a><a href="ai-pilot.php" class="btn-default">See the 30-day AI pilot</a></div></div></div></div></div><script>
(function(){
var s=document.getElementById('tl-search');var cards=[].slice.call(document.querySelectorAll('.ent-toolcard'));var cats=[].slice.call(document.querySelectorAll('.ent-cat'));var none=document.getElementById('tl-none');
function f(){var t=s.value.toLowerCase().trim();var any=false;cats.forEach(function(c){var catMatch=!t||c.textContent.toLowerCase().indexOf(t)>-1&&false;var vis=0;[].slice.call(c.querySelectorAll('.ent-toolcard')).forEach(function(card){var ok=!t||card.textContent.toLowerCase().indexOf(t)>-1||c.querySelector('.ent-cat-head').textContent.toLowerCase().indexOf(t)>-1;card.style.display=ok?'':'none';if(ok)vis++});c.style.display=vis?'':'none';if(vis)any=true});none.style.display=any?'none':''}
s.addEventListener('input',f);
document.addEventListener('keydown',function(e){if((e.key==='/'&&document.activeElement.tagName!=='INPUT'&&document.activeElement.tagName!=='TEXTAREA')||((e.metaKey||e.ctrlKey)&&e.key.toLowerCase()==='k')){e.preventDefault();s.focus();s.scrollIntoView({block:'center'})}});
})();
</script><?php include 'footer.php'; ?>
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
