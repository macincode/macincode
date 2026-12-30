<?php $M=require __DIR__.'/data/models.php'; $models=$M['models']; $asOf=$M['asOf']; ?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1">
    <meta name="description" content="Free LLM cost calculator. Enter requests and tokens to compare monthly API cost across current Claude, GPT and Gemini models." />
    <meta name="keywords" content="llm cost calculator, ai api cost, token cost calculator, claude gpt gemini pricing">
    <meta name="author" content="Macincode">
    <meta property="og:type" content="website" />
    <meta property="og:title" content="LLM Cost Calculator: Monthly API Cost by Model | Macincode" />
    <meta property="og:description" content="Free LLM cost calculator. Enter requests and tokens to compare monthly API cost across current Claude, GPT and Gemini models." />
    <meta property="og:site_name" content="Macincode" />
    <title>LLM Cost Calculator: Monthly API Cost by Model | Macincode</title>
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
    </header><div class="ent-theme" style="--accent-color:#8B7CFF;--accent-secondary-color:#8B7CFF"><section class="ent-hero ent-hero-centered"><div class="ent-orb"></div><div class="container"><nav class="ent-crumbs"><a href="index.php">Home</a><span>/</span><a href="free-tools.php">Resources</a><span>/</span><em>LLM Cost Calculator</em></nav><div class="ent-hero-copy"><span class="ent-eyebrow">LLM cost calculator</span><h1 class="wow fadeInUp" data-cursor="-opaque">What will your AI feature <span>cost to run?</span></h1><p class="ent-lead wow fadeInUp" data-wow-delay="0.2s">Enter your volume. See the monthly API cost for each current model, side by side.</p><div class="hero-btn wow fadeInUp" data-wow-delay="0.4s"><a href="ai-models.php" class="btn-default btn-highlighted">Compare model capabilities</a></div></div></div></section><div class="ent-section ent-first"><div class="container"><div class="row"><div class="col-lg-7"><div class="ent-formcard ent-calc"><div class="row g-3">
<div class="col-md-6"><label for="c-req">Requests per day</label><input type="number" id="c-req" class="form-control" value="2000" min="0"></div>
<div class="col-md-6"><label for="c-days">Days per month</label><input type="number" id="c-days" class="form-control" value="30" min="1" max="31"></div>
<div class="col-md-6"><label for="c-in">Average input tokens per request</label><input type="number" id="c-in" class="form-control" value="1500" min="0"><small class="hint">Prompt, context and retrieved documents. 1,000 tokens is roughly 750 words.</small></div>
<div class="col-md-6"><label for="c-out">Average output tokens per request</label><input type="number" id="c-out" class="form-control" value="400" min="0"></div>
<div class="col-md-6"><label for="c-fx">USD to INR rate</label><input type="number" id="c-fx" class="form-control" value="85" min="1" step="0.5"><small class="hint">Edit to today's rate. Used only for the rupee column.</small></div>
<div class="col-md-6"><label for="c-sel">Highlight a model</label><select id="c-sel" class="form-control"><?php foreach($models as $i=>$m): ?><option value="<?php echo $i; ?>"><?php echo htmlspecialchars($m['name']); ?></option><?php endforeach; ?></select></div></div></div></div><div class="col-lg-5"><div class="ent-panel ent-sticky ent-out"><h4>Monthly cost by model</h4><div class="ent-ranking" id="c-rank"></div>
<p class="ent-fine">Token volume per month: <strong id="c-tok" style="color:var(--primary-color)"></strong>. Prices are USD per 1M tokens from the providers' official pages, checked <?php echo htmlspecialchars($asOf); ?>. Excludes prompt caching, batch discounts, long-context surcharges, tool or search fees and hosting. <a href="ai-models.php">See the model directory</a>.</p></div></div></div></div></div><div class="ent-section ent-alt"><div class="container"><div class="row section-row"><div class="col-lg-12"><div class="section-title section-title-center"><h3 class="wow fadeInUp">Reading the result</h3><h2 class="wow fadeInUp" data-wow-delay="0.2s" data-cursor="-opaque">Ways to <span>bring the cost down</span></h2></div></div></div><div class="row"><div class="col-lg-4 col-md-6"><div class="ent-card wow fadeInUp" data-wow-delay="0.0s"><div class="ent-card-icon"><i class="fa-solid fa-layer-group"></i></div><h3>Right-size the model</h3><p>Use a budget tier for classification and extraction, and reserve flagships for hard reasoning.</p></div></div><div class="col-lg-4 col-md-6"><div class="ent-card wow fadeInUp" data-wow-delay="0.1s"><div class="ent-card-icon"><i class="fa-solid fa-scissors"></i></div><h3>Trim the prompt</h3><p>Retrieve fewer, better passages. Tokens in are most of the bill for retrieval systems.</p></div></div><div class="col-lg-4 col-md-6"><div class="ent-card wow fadeInUp" data-wow-delay="0.3s"><div class="ent-card-icon"><i class="fa-solid fa-recycle"></i></div><h3>Cache and batch</h3><p>Providers discount cached prompts and batch jobs. Check each provider for current terms.</p></div></div></div></div></div></div><div class="cta-box"><div class="container"><div class="cta-box-box"><div class="cta-box-content"><div class="section-title"><h3 class="wow fadeInUp">Let's build</h3><h2 class="wow fadeInUp" data-wow-delay="0.2s">Want a cost model for your system?</h2><p class="wow fadeInUp" data-wow-delay="0.4s">We design AI features with cost in mind, from model choice to caching and routing.</p></div><div class="cta-box-body wow fadeInUp" data-wow-delay="0.6s"><a href="/contact" class="btn-default btn-highlighted">Book a scoping session</a><a href="ai-models.php" class="btn-default">See the AI model directory</a></div></div></div></div></div><script>window.MC_MODELS=<?php echo json_encode($models, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES); ?>;</script><script>
(function(){
var M=window.MC_MODELS||[];function v(id){return parseFloat(document.getElementById(id).value)||0}
function usd(x){return x>=100?'$'+Math.round(x).toLocaleString():'$'+x.toFixed(2)}
function inr(x){x=Math.round(x);if(x>=1e7)return '\u20b9'+(x/1e7).toFixed(2)+' cr';if(x>=1e5)return '\u20b9'+(x/1e5).toFixed(2)+' L';return '\u20b9'+x.toLocaleString('en-IN')}
function run(){
  var req=v('c-req'),days=v('c-days'),tin=v('c-in'),tout=v('c-out'),fx=v('c-fx')||85,sel=parseInt(document.getElementById('c-sel').value,10);
  var inTok=req*days*tin,outTok=req*days*tout;document.getElementById('c-tok').textContent=((inTok+outTok)/1e6).toFixed(1)+'M tokens';
  var rows=M.map(function(m,i){return{i:i,m:m,c:(m.in===null||m.out===null)?null:(inTok/1e6)*m.in+(outTok/1e6)*m.out}}).filter(function(r){return r.c!==null}).sort(function(a,b){return a.c-b.c});
  var max=rows.length?rows[rows.length-1].c:1;
  document.getElementById('c-rank').innerHTML=rows.map(function(r){return '<div class="'+(r.i===sel?'sel':'')+'"><strong style="font-weight:600">'+r.m.name+'</strong><i style="width:'+Math.max(2,(r.c/max)*100)+'%"></i><span>'+usd(r.c)+'<br><small style="color:var(--text-color)">'+inr(r.c*fx)+'</small></span></div>'}).join('');
}
['c-req','c-days','c-in','c-out','c-fx','c-sel'].forEach(function(id){document.getElementById(id).addEventListener('input',run)});run();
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
