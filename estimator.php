<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1">
    <meta name="description" content="Get an indicative cost and timeline for your software, SaaS, AI or automation idea, in INR or USD, in under a minute." />
    <meta name="keywords" content="software project cost estimator, mvp cost calculator india, app development cost estimate">
    <meta name="author" content="Macincode">
    <meta property="og:type" content="website" />
    <meta property="og:title" content="Project Cost & Timeline Estimator | Macincode" />
    <meta property="og:description" content="Get an indicative cost and timeline for your software, SaaS, AI or automation idea, in INR or USD, in under a minute." />
    <meta property="og:site_name" content="Macincode" />
    <title>Project Cost & Timeline Estimator | Macincode</title>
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
    </header>
<div class="ent-theme" style="--accent-color:#F14F44;--accent-secondary-color:#F14F44"><section class="ent-hero ent-hero-centered"><div class="ent-orb"></div><div class="container"><nav class="ent-crumbs"><a href="index.php">Home</a><span>/</span><a href="services.php">Services</a><span>/</span><em>Estimator</em></nav><div class="ent-hero-copy"><span class="ent-eyebrow">Project estimator</span><h1 class="wow fadeInUp" data-cursor="-opaque">What could your idea <span>cost and how long could it take?</span></h1><p class="ent-lead wow fadeInUp" data-wow-delay="0.2s">Answer six quick questions for an indicative range in rupees or dollars. No sign-up needed.</p><div class="hero-btn wow fadeInUp" data-wow-delay="0.4s"><a href="/contact" class="btn-default btn-highlighted">Skip to a scoping session</a></div></div></div></section><div class="ent-section ent-first"><div class="container"><div class="row"><div class="col-lg-7"><div class="ent-formcard">
<div class="ent-q"><label>What are you building?</label><div class="ent-choice" data-k="type"><button type="button" data-v="web">Web app</button><button type="button" data-v="mobile">Mobile app</button><button type="button" data-v="saas" class="on">SaaS platform</button><button type="button" data-v="ai">AI feature or agent</button><button type="button" data-v="automation">Business automation</button><button type="button" data-v="trading">Trading platform</button><button type="button" data-v="integration">Integration / data platform</button></div></div>
<div class="ent-q"><label>How far do you want to go?</label><div class="ent-choice" data-k="scope"><button type="button" data-v="prototype">Prototype</button><button type="button" data-v="mvp" class="on">MVP</button><button type="button" data-v="full">Full product</button><button type="button" data-v="enterprise">Enterprise grade</button></div></div>
<div class="ent-q" id="e-plat"><label>Platforms</label><div class="ent-choice" data-k="plat"><button type="button" data-v="single" class="on">One platform</button><button type="button" data-v="both">Web and mobile</button></div></div>
<div class="ent-q"><label>Integrations with other systems</label><div class="ent-choice" data-k="integ"><button type="button" data-v="0" class="on">0 to 1</button><button type="button" data-v="1">2 to 4</button><button type="button" data-v="2">5 or more</button></div></div>
<div class="ent-q"><label>AI features</label><div class="ent-choice" data-k="ai"><button type="button" data-v="0" class="on">None</button><button type="button" data-v="1">Basic (chat, search, classification)</button><button type="button" data-v="2">Advanced (agents, private-data RAG, custom models)</button></div></div>
<div class="ent-q"><label>Security and compliance</label><div class="ent-choice" data-k="sec"><button type="button" data-v="1" class="on">Standard</button><button type="button" data-v="2">Elevated (SSO, audit logs)</button><button type="button" data-v="3">Regulated domain</button></div></div>
<div class="ent-q"><label>Currency</label><div class="ent-choice" data-k="cur"><button type="button" data-v="inr" class="on">INR</button><button type="button" data-v="usd">USD</button></div></div></div></div><div class="col-lg-5"><div class="ent-panel ent-sticky ent-result"><h4>Your indicative estimate</h4>
<div class="ent-big" id="e-cost">&nbsp;</div><div class="ent-sub">Indicative cost range, excluding GST and third-party costs</div>
<dl><dt>Timeline</dt><dd id="e-weeks"></dd><dt>Effort</dt><dd id="e-effort"></dd><dt>Team</dt><dd id="e-team"></dd></dl>
<div class="ent-phases"><div class="e-phase" data-p="10"><span>Discovery 10%</span><i></i></div><div class="e-phase" data-p="15"><span>Design 15%</span><i></i></div><div class="e-phase" data-p="55"><span>Build 55%</span><i></i></div><div class="e-phase" data-p="20"><span>QA &amp; launch 20%</span><i></i></div></div>
<div id="ai-box" class="ent-ai" style="display:none"><h4>AI-written summary</h4>
<textarea id="ai-idea" class="form-control" rows="2" maxlength="500" placeholder="Optional: describe your idea in a sentence or two"></textarea>
<button type="button" id="ai-btn" class="btn-default"><i class="fa-solid fa-wand-magic-sparkles"></i> <span>Get an AI-written summary</span></button>
<div id="ai-out" class="ent-ai-out" aria-live="polite"></div>
<p class="ent-fine">Generated by AI from your selections. Indicative only, not a commitment.</p></div>
<form id="e-form" class="ent-form" novalidate><h4 style="margin-top:20px">Get this reviewed by an engineer</h4>
<input type="hidden" id="e-summary" name="summary"><div class="ent-hp"><input type="text" name="website" tabindex="-1" autocomplete="off"></div>
<div class="row g-2"><div class="col-6"><input class="form-control" name="name" placeholder="Name" required></div><div class="col-6"><input class="form-control" type="email" name="email" placeholder="Work email" required></div><div class="col-12"><textarea class="form-control" name="notes" rows="2" placeholder="Anything we should know? (optional)"></textarea></div>
<div class="col-12"><label class="ent-consent"><input type="checkbox" name="consent" value="1" required> I agree Macincode may contact me about this estimate. <a href="privacy-policy.php">Privacy</a></label></div>
<div class="col-12"><button type="submit" class="btn-default btn-highlighted"><span>Send for review</span></button> <span id="e-msg" role="status"></span></div></div></form>
<p class="ent-fine">This is a rule-based estimate from typical effort and Indian delivery rates, not a quote. A real proposal follows a scoping conversation.</p></div></div></div></div></div></div><script>
(function(){
// ----- Edit these assumptions to match your commercial model -----
var BASE={web:14,mobile:16,saas:22,ai:8,automation:8,trading:26,integration:10};            // person-weeks for an MVP-level scope
var SCOPE={prototype:.3,mvp:1,full:1.9,enterprise:3};
var PLAT={single:1,both:1.3};
var INTEG={0:0,1:3,2:7};                                                                     // added person-weeks
var AI={0:0,1:4,2:10};
var SEC={1:1,2:1.12,3:1.3};
var TEAM={prototype:2,mvp:3,full:4,enterprise:6};
var RATE={inr:[55000,80000],usd:[1300,2000]};                                                 // blended cost per person-week (low, high)
var SPREAD=[.85,1.25];
// ------------------------------------------------------------------
var s={type:'saas',scope:'mvp',plat:'single',integ:0,ai:0,sec:1,cur:'inr'};
function $(q){return document.querySelector(q)}
function fmtINR(v){if(v>=1e7)return '&#8377;'+(v/1e7).toFixed(1).replace(/\.0$/,'')+' crore';if(v>=1e5)return '&#8377;'+(v/1e5).toFixed(1).replace(/\.0$/,'')+' lakh';return '&#8377;'+Math.round(v/1000)*1000;}
function fmtUSD(v){if(v>=1e3)return '$'+Math.round(v/500)*0.5+'k';return '$'+Math.round(v)}
function calc(){
  var pw=BASE[s.type]*SCOPE[s.scope];
  var multi=(s.type==='web'||s.type==='mobile'||s.type==='saas');
  if(multi&&s.plat==='both')pw*=PLAT.both;
  pw+=INTEG[s.integ]+AI[s.ai];
  pw*=SEC[s.sec];
  var lo=pw*SPREAD[0],hi=pw*SPREAD[1],t=TEAM[s.scope];
  var wlo=Math.max(2,Math.round(lo/t)),whi=Math.max(wlo+1,Math.round(hi/t));
  var r=RATE[s.cur],clo=lo*r[0],chi=hi*r[1],f=s.cur==='inr'?fmtINR:fmtUSD;
  return {pw:[Math.round(lo),Math.round(hi)],weeks:[wlo,whi],team:t,cost:f(clo)+' to '+f(chi),clo:clo,chi:chi};
}
function render(){
  var r=calc();
  $('#e-cost').innerHTML=r.cost;
  $('#e-weeks').textContent=r.weeks[0]+' to '+r.weeks[1]+' weeks';
  $('#e-effort').textContent=r.pw[0]+' to '+r.pw[1]+' person-weeks';
  $('#e-team').textContent='About '+r.team+' people (engineers, design, QA, delivery lead)';
  var t={prototype:'Prototype',mvp:'MVP',full:'Full product',enterprise:'Enterprise grade'}[s.scope];
  $('#e-summary').value='Project estimator result\n'+'Type: '+s.type+' | Scope: '+t+' | Platforms: '+s.plat+' | Integrations: '+['0-1','2-4','5+'][s.integ]+' | AI: '+['none','basic','advanced'][s.ai]+' | Security: '+['standard','elevated','regulated'][s.sec-1]+'\nIndicative cost: '+$('#e-cost').textContent+' ('+s.cur.toUpperCase()+')\nTimeline: '+$('#e-weeks').textContent+'\nEffort: '+$('#e-effort').textContent;
  document.querySelectorAll('.e-phase').forEach(function(el){var p=parseFloat(el.getAttribute('data-p'));el.querySelector('i').style.width=p+'%'});
  if(window.mcTrack&&!render.once){} 
}
window.mcEstimate=function(){return{s:s,r:calc(),summary:$('#e-summary').value}};
function bind(){
  document.querySelectorAll('[data-k]').forEach(function(g){
    g.addEventListener('click',function(e){
      var b=e.target.closest('button');if(!b||!g.contains(b))return;
      g.querySelectorAll('button').forEach(function(x){x.classList.remove('on')});b.classList.add('on');
      var k=g.getAttribute('data-k'),v=b.getAttribute('data-v');s[k]=(k==='integ'||k==='ai'||k==='sec')?parseInt(v,10):v;
      var multi=(s.type==='web'||s.type==='mobile'||s.type==='saas');$('#e-plat').style.display=multi?'':'none';
      render();if(window.mcTrack){clearTimeout(bind.t);bind.t=setTimeout(function(){mcTrack('estimator_used',{type:s.type,scope:s.scope,currency:s.cur})},800)}
    });
  });
}
document.addEventListener('DOMContentLoaded',function(){bind();render();
  var f=$('#e-form');if(f)f.addEventListener('submit',function(ev){ev.preventDefault();
    var btn=f.querySelector('button[type=submit]'),msg=$('#e-msg');btn.disabled=true;msg.textContent='Sending...';
    var d=new URLSearchParams(new FormData(f));d.set('message',$('#e-summary').value+(window.mcAiText?'\n\nAI summary:\n'+window.mcAiText:'')+'\n\nNotes: '+(f.querySelector('[name=notes]').value||'-'));d.set('service','Other / not sure');
    fetch('form-process.php',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:d.toString()}).then(function(r){return r.text()}).then(function(t){
      if(t==='success'){msg.textContent='Thank you. We will review your estimate and reply within one business day.';msg.className='ok';f.reset();if(window.mcTrack)mcTrack('generate_lead',{form:'estimator'})}
      else{msg.textContent=t;msg.className='err'}btn.disabled=false}).catch(function(){msg.textContent='Could not send. Please email sales@macincode.com.';msg.className='err';btn.disabled=false});
  });
});
})();
</script><div class="cta-box"><div class="container"><div class="cta-box-box"><div class="cta-box-content"><div class="section-title">
<h3 class="wow fadeInUp">Let's build</h3><h2 class="wow fadeInUp" data-wow-delay="0.2s">Want a firm number?</h2><p class="wow fadeInUp" data-wow-delay="0.4s">Share the estimate with our team. We will refine it into a proposal after a short scoping call.</p></div>
<div class="cta-box-body wow fadeInUp" data-wow-delay="0.6s"><a href="/contact" class="btn-default btn-highlighted">Book a scoping session</a><a href="estimator.php" class="btn-default">Estimate your project</a></div></div></div></div></div>
    <?php include 'footer.php'; ?>
    <script src="js/jquery-3.7.1.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/validator.min.js"></script>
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
<?php include_once 'config.php'; ?>
<script>
(function(){
var enabled=<?php echo !empty($OPENAI_API_KEY)?'true':'false'; ?>;
if(!enabled)return;
var box=document.getElementById('ai-box');if(!box)return;box.style.display='';
var btn=document.getElementById('ai-btn'),out=document.getElementById('ai-out'),idea=document.getElementById('ai-idea');
function clearOut(){out.textContent='';window.mcAiText='';}
document.querySelectorAll('[data-k]').forEach(function(g){g.addEventListener('click',clearOut)});
btn.addEventListener('click',function(){
  var e=window.mcEstimate();if(!e)return;
  btn.disabled=true;btn.querySelector('span').textContent='Writing...';out.textContent='';
  var body={type:e.s.type,scope:e.s.scope,plat:e.s.plat,integ:e.s.integ,ai:e.s.ai,sec:e.s.sec,
    cost:document.getElementById('e-cost').textContent,weeks:document.getElementById('e-weeks').textContent,
    effort:document.getElementById('e-effort').textContent,team:document.getElementById('e-team').textContent,idea:idea.value};
  fetch('estimate-summary.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(body)})
   .then(function(r){return r.json().catch(function(){return{ok:false}})})
   .then(function(j){
     if(j&&j.ok){out.textContent=j.summary;out.className='ent-ai-out on';window.mcAiText=j.summary;if(window.mcTrack)mcTrack('ai_summary',{type:e.s.type});}
     else{var m={rate_limited:'You have reached the hourly limit. Please try again later.',busy:'The summary service is busy. Please try again tomorrow.'}[j&&j.error]||'The summary is unavailable right now. Your estimate above is still valid.';out.textContent=m;out.className='ent-ai-out err';}
   }).catch(function(){out.textContent='The summary is unavailable right now. Your estimate above is still valid.';out.className='ent-ai-out err';})
   .then(function(){btn.disabled=false;btn.querySelector('span').textContent='Regenerate summary';});
});
})();
</script>

</body>
</html>
