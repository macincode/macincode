<?php
// Analytics bootstrap. Does nothing until an ID is set in config.php.
include_once __DIR__ . '/config.php';
if (!empty($GA_ID) || !empty($CLARITY_ID)) {
    echo '<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments)}'
       . 'gtag("consent","default",{ad_storage:"denied",ad_user_data:"denied",ad_personalization:"denied",analytics_storage:"denied"});'
       . 'window.MC_GA=' . json_encode((string)$GA_ID) . ';window.MC_CLARITY=' . json_encode((string)$CLARITY_ID) . ';</script>' . "\n";
    echo '<script src="js/consent.js" defer></script>' . "\n";
}
