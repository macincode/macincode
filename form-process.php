<?php
// Contact / intake form handler. Responds with the plain text "success" on success
// (this is what js/function.js expects), otherwise a short error message.
header('Content-Type: text/plain; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Invalid request.'); }

// Honeypot: real users never see or fill this field.
if (!empty($_POST['website'])) { exit('success'); }

// Simple per-IP rate limit: 5 submissions per hour.
$ip   = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
$file = sys_get_temp_dir() . '/mc_form_' . md5($ip);
$now  = time();
$hits = [];
if (is_file($file)) { $hits = array_filter(array_map('intval', explode(',', (string)@file_get_contents($file))), function ($t) use ($now) { return $t > $now - 3600; }); }
if (count($hits) >= 5) { http_response_code(429); exit('Too many requests. Please email sales@macincode.com.'); }

function field($key, $max = 200) {
    $v = isset($_POST[$key]) ? (string)$_POST[$key] : '';
    $v = trim(strip_tags($v));
    $v = preg_replace('/[\r\n]+/', ' ', $v);
    return mb_substr($v, 0, $max);
}

$name    = field('name', 120);
$email   = field('email', 160);
$company = field('company', 160);
$phone   = field('phone', 40);
$message = isset($_POST['message']) ? mb_substr(trim(strip_tags((string)$_POST['message'])), 0, 4000) : '';

$services = ['Enterprise AI','Engineering team / forward deployed engineers','Business automation','Algo, forex or crypto platform','Enterprise platforms (Salesforce, SAP, ServiceNow, Snowflake)','Other / not sure'];
$models   = ['AI copilots allowed (Claude, Cursor etc.)','No AI tooling (regulated / air-gapped)','Hybrid, governed by our AI policy','Not sure yet'];
$times    = ['As soon as possible','Within 1-3 months','3+ months','Just exploring'];
$service  = in_array($_POST['service']  ?? '', $services, true) ? $_POST['service']  : 'Not specified';
$model    = in_array($_POST['model']    ?? '', $models,   true) ? $_POST['model']    : 'Not specified';
$timeline = in_array($_POST['timeline'] ?? '', $times,    true) ? $_POST['timeline'] : 'Not specified';

if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $message === '') {
    exit('Please fill in your name, a valid email and a short message.');
}
if (empty($_POST['consent'])) { exit('Please tick the consent box so we can contact you.'); }

$to      = 'sales@macincode.com';
$subject = 'Website enquiry: ' . $service . ' (' . $name . ')';
$body    = "New enquiry from macincode.com\n\n"
         . "Name:      $name\nEmail:     $email\nCompany:   $company\nPhone:     $phone\n"
         . "Interest:  $service\nDelivery:  $model\nTimeline:  $timeline\n\nMessage:\n$message\n\n"
         . "IP: $ip\nTime: " . gmdate('c') . " UTC\n";
$headers = "From: Macincode Website <noreply@macincode.com>\r\n"
         . "Reply-To: $email\r\n"
         . "Content-Type: text/plain; charset=utf-8\r\n";

if (@mail($to, $subject, $body, $headers)) {
    $hits[] = $now; @file_put_contents($file, implode(',', $hits));
    exit('success');
}
http_response_code(500);
exit('Sorry, we could not send your message. Please email sales@macincode.com.');
