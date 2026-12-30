<?php
// Site-wide switches. Edit these values; no other code changes needed.
$GA_ID       = '';      // Google Analytics 4 measurement ID, e.g. 'G-XXXXXXXXXX'. Leave empty to disable analytics.
$CLARITY_ID  = '';      // Optional Microsoft Clarity project ID. Leave empty to disable.
$SHOW_PROOF          = false;   // Set to true once proof.php has real clients, quotes and results.
$SHOW_DPIIT          = false;   // Set to true only after verifying the official DPIIT / Startup India certificate.
$SHOW_PRIDE_TRAINING = false;   // Set to true only after confirming PRIDE scope, dates and logo/name permission.

// AI-written estimate summary (estimator.php). Leave the key empty to hide the feature.
// Prefer setting the OPENAI_API_KEY environment variable on the server; otherwise paste the key below.
// NEVER commit a real key to a public repository or put it in any file under js/ or css/.
$OPENAI_API_KEY   = getenv('OPENAI_API_KEY') ?: '';
$OPENAI_MODEL     = 'gpt-4o-mini';   // any chat-capable OpenAI model
$OPENAI_BASE_URL  = getenv('OPENAI_BASE_URL') ?: 'https://api.openai.com/v1';   // change only for a proxy or Azure-compatible endpoint
$AI_HOURLY_PER_IP = 6;               // summaries per visitor per hour
$AI_DAILY_LIMIT   = 300;             // total summaries per day, to cap cost
