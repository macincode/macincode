<?php
// Shared SEO tags: canonical + og:url, plus JSON-LD. Included from each page's <head>.
echo '<script>try{var t=localStorage.getItem("mc_theme");if(t==="light"||t==="dark"){document.documentElement.setAttribute("data-theme",t)}}catch(e){}</script>' . "\n";
$__file = basename($_SERVER['SCRIPT_NAME'] ?? 'index.php');
$__map  = ['talk-to-us.php' => 'contact', 'recognition.php' => 'recognition'];
$__url  = 'https://macincode.com/' . ($__file === 'index.php' ? '' : ($__map[$__file] ?? $__file));
echo '<link rel="canonical" href="' . htmlspecialchars($__url, ENT_QUOTES) . '">' . "\n";
echo '<meta property="og:url" content="' . htmlspecialchars($__url, ENT_QUOTES) . '">' . "\n";
echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
echo '<meta property="og:image" content="https://macincode.com/images/og-share.png">' . "\n";
echo '<meta name="twitter:image" content="https://macincode.com/images/og-share.png">' . "\n";
echo '<link rel="apple-touch-icon" href="images/apple-touch-icon.png">' . "\n";

include_once __DIR__ . '/analytics.php';
echo '<script src="js/track.js" defer></script>' . "\n";
echo '<script src="js/enhance.js" defer></script>' . "\n";

$__ld = [];
if ($__file === 'index.php') {
    $__ld[] = [
        '@context' => 'https://schema.org', '@type' => 'Organization',
        'name' => 'Macincode Technologies', 'url' => 'https://macincode.com/',
        'logo' => 'https://macincode.com/images/favicon.webp',
        'email' => 'sales@macincode.com', 'telephone' => '+91 87789 76650',
        'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'Salem', 'addressRegion' => 'Tamil Nadu', 'addressCountry' => 'IN'],
        'location' => [
            ['@type' => 'Place', 'name' => 'Macincode Bengaluru', 'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'Bengaluru', 'addressRegion' => 'Karnataka', 'addressCountry' => 'IN']],
            ['@type' => 'Place', 'name' => 'Macincode Canada', 'address' => ['@type' => 'PostalAddress', 'addressCountry' => 'CA']],
            ['@type' => 'Place', 'name' => 'Macincode UAE (Ajman Free Zone)', 'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'Ajman', 'addressCountry' => 'AE']],
            ['@type' => 'Place', 'name' => 'Macincode Japan', 'address' => ['@type' => 'PostalAddress', 'addressCountry' => 'JP']],
        ],
        'contactPoint' => [['@type' => 'ContactPoint', 'contactType' => 'sales', 'email' => 'sales@macincode.com', 'telephone' => '+91 87789 76650']],
        'sameAs' => [
            'https://algofusion.org',
            'https://clopsai.com',
            'https://hypexstudio.com',
            'https://in.linkedin.com/company/macincode',
            'https://www.behance.net/macincotechnol',
            'https://clutch.co/profile/macincode-technologies-private',
            'https://www.goodfirms.co/company/macincode-technologies-private-limited',
            'https://www.vendry.io/agency/macincode-technologies-private-limited',
            'https://www.startupblink.com/top-startups/salem-in',
        ],
    ];
    $__ld[] = ['@context' => 'https://schema.org', '@type' => 'WebSite', 'name' => 'Macincode', 'url' => 'https://macincode.com/'];
}
$__services = [
    'engineering-teams.php' => ['Enterprise engineering teams and forward deployed engineers', 'Dedicated AI and software engineering teams and forward deployed engineers, delivering with or without AI copilots.'],
    'ai-integration.php' => ['AI integration services', 'Integration of language models, retrieval and agents into existing business systems, with evaluation and guardrails.'],
    'automation-services.php' => ['Business automation services', 'Workflow automation, AI agents and intelligent document processing with managed support.'],
    'trading-platform-development.php' => ['Algo, forex and crypto trading platform development', 'Product engineering for algorithmic trading, forex and crypto platforms: strategy engines, connectivity, backtesting and risk controls.'],
];
if (isset($__services[$__file])) {
    $__ld[] = ['@context' => 'https://schema.org', '@type' => 'Service', 'name' => $__services[$__file][0], 'description' => $__services[$__file][1],
        'provider' => ['@type' => 'Organization', 'name' => 'Macincode Technologies', 'url' => 'https://macincode.com/'], 'areaServed' => 'Worldwide'];
}
if ($__file === 'recognition.php') {
    $__ld[] = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => 'https://macincode.com/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Company', 'item' => 'https://macincode.com/about.php'],
            ['@type' => 'ListItem', 'position' => 3, 'name' => 'Recognition & Industry Presence', 'item' => 'https://macincode.com/recognition'],
        ],
    ];
}
foreach ($__ld as $__d) {
    echo '<script type="application/ld+json">' . json_encode($__d, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
}
