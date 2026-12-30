<?php $M=require __DIR__.'/data/models.php'; $models=$M['models']; $asOf=$M['asOf']; $srcs=$M['sources']; $providers=array_values(array_unique(array_column($models,'provider'))); ?><?php function mcp($v){return $v===null?'See provider':'$'.rtrim(rtrim(number_format((float)$v,2),'0'),'.');} ?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1">
    <meta name="description" content="Compare flagship AI models from Anthropic, OpenAI and Google by purpose, context window and price, with a model picker and LLM cost calculator." />
    <meta name="keywords" content="ai model directory, llm comparison, claude vs gpt vs gemini, llm pricing, which ai model to use">
    <meta name="author" content="Macincode">
    <meta property="og:type" content="website" />
    <meta property="og:title" content="AI Model Directory: Compare Claude, GPT and Gemini | Macincode" />
    <meta property="og:description" content="Compare flagship AI models from Anthropic, OpenAI and Google by purpose, context window and price, with a model picker and LLM cost calculator." />
    <meta property="og:site_name" content="Macincode" />
    <title>AI Model Directory: Compare Claude, GPT and Gemini | Macincode</title>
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
    </header><div class="ent-theme" style="--accent-color:#8B7CFF;--accent-secondary-color:#8B7CFF"><section class="ent-hero ent-hero-centered"><div class="ent-orb"></div><div class="container"><nav class="ent-crumbs"><a href="index.php">Home</a><span>/</span><a href="free-tools.php">Resources</a><span>/</span><em>AI Model Directory</em></nav><div class="ent-hero-copy"><span class="ent-eyebrow">AI model directory</span><h1 class="wow fadeInUp" data-cursor="-opaque">Pick the right AI model <span>for the job</span></h1><p class="ent-lead wow fadeInUp" data-wow-delay="0.2s">Flagship models from Anthropic, OpenAI and Google, compared on what they are for, context size and price. Use the picker for a starting recommendation, then validate on your own data.</p><div class="hero-btn wow fadeInUp" data-wow-delay="0.4s"><a href="#picker" class="btn-default btn-highlighted">Open the model picker</a><a href="llm-cost-calculator.php" class="btn-default">Estimate LLM costs</a></div></div></div></section><div class="ent-section ent-tight" style="padding-top:0"><div class="container"><div class="ent-facts"><div><b><?php echo count($models); ?></b><span>models compared</span></div><div><b><?php echo count($providers); ?></b><span>providers</span></div><div><b><?php echo htmlspecialchars($asOf); ?></b><span>prices last checked</span></div><div><b>USD</b><span>per 1M tokens</span></div></div></div></div><div class="ent-section ent-first"><div class="container"><div id="picker"></div><div class="row section-row"><div class="col-lg-12"><div class="section-title section-title-center"><h3 class="wow fadeInUp">Model picker</h3><h2 class="wow fadeInUp" data-wow-delay="0.2s" data-cursor="-opaque">Answer three questions, <span>get a starting point</span></h2><p class="wow fadeInUp" data-wow-delay="0.4s">Rule-based guidance from each provider's own model descriptions. It is a shortlist, not a verdict.</p></div></div></div><div class="row"><div class="col-lg-7"><div class="ent-formcard">
<div class="ent-q"><label>What is the main job?</label><div class="ent-choice" data-pk="task"><button type="button" data-v="code" class="on">Coding and agents</button><button type="button" data-v="reason">Reasoning and analysis</button><button type="button" data-v="volume">High-volume extraction or classification</button><button type="button" data-v="chat">Customer chat and writing</button></div></div>
<div class="ent-q"><label>What matters most?</label><div class="ent-choice" data-pk="pri"><button type="button" data-v="quality">Best quality</button><button type="button" data-v="balanced" class="on">Balance of quality and cost</button><button type="button" data-v="cost">Lowest cost and fastest</button></div></div>
<div class="ent-q" style="margin-bottom:0"><label>Where must it run?</label><div class="ent-choice" data-pk="data"><button type="button" data-v="api" class="on">Provider API is fine</button><button type="button" data-v="cloud">Inside my cloud account</button><button type="button" data-v="onprem">Fully on-premises</button></div></div></div></div>
<div class="col-lg-5"><div class="ent-panel ent-sticky"><div id="pk-out" aria-live="polite"></div>
<div id="pk-ai" class="ent-ai" style="display:none"><h4>AI-written advice</h4>
<textarea id="pk-idea" class="form-control" rows="2" maxlength="500" placeholder="Optional: describe your use case in a sentence or two"></textarea>
<button type="button" id="pk-btn" class="btn-default"><i class="fa-solid fa-wand-magic-sparkles"></i> <span>Get AI-written advice</span></button>
<div id="pk-adv" class="ent-ai-out" aria-live="polite"></div>
<p class="ent-fine">Generated by AI from the shortlist above. A starting point, not a verdict.</p></div></div></div></div></div></div><div class="ent-section ent-alt"><div class="container"><div class="row section-row"><div class="col-lg-12"><div class="section-title section-title-center"><h3 class="wow fadeInUp">Compare</h3><h2 class="wow fadeInUp" data-wow-delay="0.2s" data-cursor="-opaque">All models, <span>side by side</span></h2></div></div></div><div class="ent-tablebar"><input type="search" id="md-search" class="form-control ent-search" placeholder="Search models, e.g. coding, agents, high-volume" aria-label="Search models"><div class="ent-filters" id="md-filter"><button class="on" data-f="all">All</button><?php foreach($providers as $p): ?><button data-f="<?php echo htmlspecialchars($p); ?>"><?php echo htmlspecialchars($p); ?></button><?php endforeach; ?></div></div>
<div style="overflow-x:auto"><table class="ent-compare ent-models" id="md-table"><thead><tr><th>Model</th><th>Provider</th><th>Tier</th><th>Best for</th><th>Context</th><th><button class="ent-sort" data-k="in">Input $/1M</button></th><th><button class="ent-sort" data-k="out">Output $/1M</button></th></tr></thead><tbody><?php foreach($models as $m): ?>
<tr data-provider="<?php echo htmlspecialchars($m['provider']); ?>" data-tier="<?php echo $m['tier']; ?>" data-in="<?php echo $m['in']===null?9999:$m['in']; ?>" data-out="<?php echo $m['out']===null?9999:$m['out']; ?>">
<th><?php echo htmlspecialchars($m['name']); ?><small><?php echo htmlspecialchars($m['id']); ?></small></th>
<td><?php echo htmlspecialchars($m['provider']); ?></td>
<td><span class="ent-pill <?php echo $m['tier']==='flagship'?'on':''; ?>"><?php echo $m['tier']; ?></span></td>
<td><?php echo htmlspecialchars($m['best']); ?><?php if(!empty($m['note'])): ?><small class="ent-note-sm"><?php echo htmlspecialchars($m['note']); ?></small><?php endif; ?></td>
<td><?php echo htmlspecialchars($m['context']); ?></td>
<td><?php echo mcp($m['in']); ?></td><td><?php echo mcp($m['out']); ?></td></tr>
<?php endforeach; ?></tbody></table></div>
<p class="ent-fine" style="margin-top:14px">Prices are USD per million tokens, copied from the providers' official pages on <?php echo htmlspecialchars($asOf); ?>: <?php $i=0; foreach($srcs as $n=>$u){ echo ($i++?', ':'').'<a href="'.htmlspecialchars($u).'" target="_blank" rel="noopener">'.htmlspecialchars($n).'</a>'; } ?>. Prices and promotions change often, so confirm with the provider before committing. Batch discounts, caching, long-context surcharges and tool costs are not included.</p></div></div><div class="ent-section"><div class="container"><div class="row section-row"><div class="col-lg-12"><div class="section-title section-title-center"><h3 class="wow fadeInUp">Beyond the big three</h3><h2 class="wow fadeInUp" data-wow-delay="0.2s" data-cursor="-opaque">When you need <span>open-weight or private models</span></h2></div></div></div><div class="row"><div class="col-lg-4 col-md-6"><div class="ent-card wow fadeInUp" data-wow-delay="0.0s"><div class="ent-card-icon"><i class="fa-solid fa-lock"></i></div><h3>Data cannot leave</h3><p>Open-weight families such as Llama, Mistral, Qwen and Gemma can run inside your own environment.</p></div></div><div class="col-lg-4 col-md-6"><div class="ent-card wow fadeInUp" data-wow-delay="0.1s"><div class="ent-card-icon"><i class="fa-solid fa-bolt"></i></div><h3>Narrow, high-volume tasks</h3><p>A fine-tuned small language model can beat a large general model on one task, at a fraction of the cost. See <a href="slm-development.php">SLM development</a>.</p></div></div><div class="col-lg-4 col-md-6"><div class="ent-card wow fadeInUp" data-wow-delay="0.3s"><div class="ent-card-icon"><i class="fa-solid fa-scale-balanced"></i></div><h3>Different trade-offs</h3><p>You take on hosting, scaling and evaluation. We size hardware, test against API models and compare total cost.</p></div></div></div></div></div><div class="ent-section ent-tight"><div class="container"><div class="ent-note"><strong>About this directory:</strong> Macincode is not affiliated with any provider listed and takes no payment for placement. Descriptions paraphrase each provider's own documentation. Benchmarks are deliberately not shown, because public scores rarely match your data. Evaluating on a golden test set from your own data is what our <a href="ai-pilot.php">30-day AI pilot</a> does.</div></div></div><div class="ent-section ent-alt"><div class="container"><div class="row"><div class="col-lg-4"><div class="section-title"><h3>FAQs</h3><h2>Questions we <span>get asked</span></h2></div></div><div class="col-lg-8"><div class="faq-accordion" id="mdfaq"><div class="accordion-item"><h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#mdfaq0">Which model should I start with?</button></h2><div id="mdfaq0" class="accordion-collapse collapse" data-bs-parent="#mdfaq"><div class="accordion-body"><p>Start with a mid-tier model for your task, build an evaluation set from real examples, then test one tier up and one tier down. Pick the cheapest model that clears your accuracy target.</p></div></div></div><div class="accordion-item"><h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#mdfaq1">Why are benchmarks not listed?</button></h2><div id="mdfaq1" class="accordion-collapse collapse" data-bs-parent="#mdfaq"><div class="accordion-body"><p>Public benchmarks measure general ability. Your documents, tools and accuracy targets decide which model wins, so we test on your data.</p></div></div></div><div class="accordion-item"><h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#mdfaq2">Can I switch models later?</button></h2><div id="mdfaq2" class="accordion-collapse collapse" data-bs-parent="#mdfaq"><div class="accordion-body"><p>Yes, if the system is designed for it. We keep model calls behind a thin interface with evaluation in CI, so swapping is a tested change.</p></div></div></div><div class="accordion-item"><h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#mdfaq3">How current is this page?</button></h2><div id="mdfaq3" class="accordion-collapse collapse" data-bs-parent="#mdfaq"><div class="accordion-body"><p>Each price carries the date it was checked at the top of the table. Providers change prices and add models often, so treat it as a starting point.</p></div></div></div></div></div></div></div></div></div><div class="cta-box"><div class="container"><div class="cta-box-box"><div class="cta-box-content"><div class="section-title"><h3 class="wow fadeInUp">Let's build</h3><h2 class="wow fadeInUp" data-wow-delay="0.2s">Want this built for your business?</h2><p class="wow fadeInUp" data-wow-delay="0.4s">Tell us the outcome you need. We will recommend the right models, tools and team, and a first step.</p></div><div class="cta-box-body wow fadeInUp" data-wow-delay="0.6s"><a href="/contact" class="btn-default btn-highlighted">Book a scoping session</a><a href="ai-pilot.php" class="btn-default">See the 30-day AI pilot</a></div></div></div></div></div><script>window.MC_MODELS=<?php echo json_encode($models, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES); ?>;</script><script>
(function(){
var M=window.MC_MODELS||[];var st={task:'code',pri:'balanced',data:'api'};window.mcPickState=st;window.mcPick=[];var out=document.getElementById('pk-out');
var tierRank={flagship:0,balanced:1,fast:2,budget:3};
function money(v){return v===null?'See provider':'$'+(+v).toFixed(2).replace(/\.?0+$/,'')}
function recommend(){
  if(st.data==='onprem'){window.mcPick=[];out.innerHTML='<h4>Open-weight and on-prem</h4><p style="color:var(--text-color)">Fully on-prem means open-weight models such as Llama, Mistral, Qwen or Gemma, hosted on your own hardware.</p><ul class="ent-check"><li>You control data, but take on hosting and scaling</li><li>Small models fine-tuned for one task often win on cost</li><li>We benchmark them against API models on your data first</li></ul><a href="slm-development.php" class="btn-default" style="margin-top:10px">See SLM development</a>';return;}
  var tiers;
  if(st.task==='volume')tiers=['budget','fast'];
  else if(st.pri==='quality')tiers=['flagship'];
  else if(st.pri==='cost')tiers=(st.task==='chat')?['budget','fast']:['balanced','fast'];
  else tiers=(st.task==='reason')?['balanced','flagship']:['balanced','fast'];
  var best={};
  M.filter(function(m){return tiers.indexOf(m.tier)>-1}).forEach(function(m){
    var s=tiers.indexOf(m.tier)*1000+(m.in===null?999:m.in);
    if(!best[m.provider]||s<best[m.provider].s)best[m.provider]={s:s,m:m};
  });
  var list=Object.keys(best).map(function(k){return best[k]}).sort(function(a,b){return a.s-b.s}).slice(0,3);
  window.mcPick=list.map(function(x){return x.m.id});
  var why={flagship:'Top tier for demanding work. Highest cost, so check the quality gain on your data.',balanced:'Strong all-rounder: close to flagship quality at a much lower price.',fast:'Fast and efficient. Good for visual reasoning, drafting and interactive use.',budget:'Cheapest tier. Built for high-volume, repetitive tasks.'};
  var cloudNote=st.data==='cloud'?'<p class="ent-fine">Running inside your cloud account: confirm each model is offered on your cloud (for example Amazon Bedrock, Google Cloud or Microsoft Foundry for Claude) and in your region.</p>':'';
  var h='<h4>Suggested shortlist</h4>';
  list.forEach(function(x,i){var m=x.m;h+='<div class="ent-rec"><span class="n">'+(i+1)+'</span><div><strong>'+m.name+'</strong><small>'+m.provider+' &middot; '+m.tier+'</small><p>'+why[m.tier]+'</p><em>'+money(m.in)+' in / '+money(m.out)+' out per 1M tokens</em></div></div>'});
  h+=cloudNote+'<p class="ent-fine">Next step: test these on a golden set from your own data. <a href="ai-pilot.php">That is what our 30-day pilot does.</a></p>';
  out.innerHTML=h;
}
document.querySelectorAll('[data-pk]').forEach(function(g){g.addEventListener('click',function(e){var b=e.target.closest('button');if(!b)return;g.querySelectorAll('button').forEach(function(x){x.classList.remove('on')});b.classList.add('on');st[g.getAttribute('data-pk')]=b.getAttribute('data-v');recommend();if(window.mcClearAdvice)mcClearAdvice();if(window.mcTrack)mcTrack('model_picker',st)})});
recommend();
// table: search, provider filter, sort
var rows=[].slice.call(document.querySelectorAll('#md-table tbody tr'));var q=document.getElementById('md-search');var pf='all';
function apply(){var t=(q.value||'').toLowerCase();rows.forEach(function(r){var ok=(pf==='all'||r.getAttribute('data-provider')===pf)&&(!t||r.textContent.toLowerCase().indexOf(t)>-1);r.style.display=ok?'':'none'})}
q.addEventListener('input',apply);
document.getElementById('md-filter').addEventListener('click',function(e){var b=e.target.closest('button');if(!b)return;this.querySelectorAll('button').forEach(function(x){x.classList.remove('on')});b.classList.add('on');pf=b.getAttribute('data-f');apply()});
var dir={};document.querySelectorAll('.ent-sort').forEach(function(btn){btn.addEventListener('click',function(){var k=btn.getAttribute('data-k');dir[k]=!dir[k];var tb=document.querySelector('#md-table tbody');rows.sort(function(a,b){return(dir[k]?1:-1)*(parseFloat(a.getAttribute('data-'+k))-parseFloat(b.getAttribute('data-'+k)))});rows.forEach(function(r){tb.appendChild(r)})})});
})();
</script><?php include_once 'config.php'; ?>
<script>
(function(){
var enabled=<?php echo !empty($OPENAI_API_KEY)?'true':'false'; ?>;
if(!enabled)return;
var box=document.getElementById('pk-ai');if(!box)return;box.style.display='';
var btn=document.getElementById('pk-btn'),out=document.getElementById('pk-adv'),idea=document.getElementById('pk-idea');
window.mcClearAdvice=function(){out.textContent='';out.className='ent-ai-out';};
btn.addEventListener('click',function(){
  var st=window.mcPickState||{};btn.disabled=true;btn.querySelector('span').textContent='Writing...';out.textContent='';out.className='ent-ai-out';
  fetch('model-advice.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({task:st.task,pri:st.pri,data:st.data,models:window.mcPick||[],idea:idea.value})})
   .then(function(r){return r.json().catch(function(){return{ok:false}})})
   .then(function(j){
     if(j&&j.ok){out.textContent=j.advice;out.className='ent-ai-out on';if(window.mcTrack)mcTrack('model_advice',{task:st.task,pri:st.pri});}
     else{var m={rate_limited:'You have reached the hourly limit. Please try again later.',busy:'The advice service is busy. Please try again tomorrow.'}[j&&j.error]||'The advice is unavailable right now. Your shortlist above is still valid.';out.textContent=m;out.className='ent-ai-out err';}
   }).catch(function(){out.textContent='The advice is unavailable right now. Your shortlist above is still valid.';out.className='ent-ai-out err';})
   .then(function(){btn.disabled=false;btn.querySelector('span').textContent='Regenerate advice';});
});
})();
</script>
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
