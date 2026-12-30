<?php
/**
 * Clops AI — External VPS Heartbeat Monitor (for macincode.com)
 *
 * Watches https://status.clopsai.com/api/health and https://clopsai.com/
 * from an INDEPENDENT server so you still get alerted if the entire
 * Hetzner VPS (5.222.81.81) goes offline.
 *
 * Usage:
 *   1. Edit CONFIG below (set a random CRON_KEY and ALERT_EMAIL).
 *   2. Upload to macincode.com (e.g. https://macincode.com/heartbeat/clops-heartbeat.php).
 *   3. Add a cron job on macincode.com (every 5 minutes):
 *        *\/5 * * * * curl -fsS "https://macincode.com/heartbeat/clops-heartbeat.php?action=check&key=YOUR_CRON_KEY" > /dev/null
 *      or via CLI:
 *        *\/5 * * * * php /path/to/clops-heartbeat.php --cron > /dev/null
 */

// ─── CONFIG ──────────────────────────────────────────────────────────────────
const CRON_KEY = '36832b72d7f585ea5073749d6e937e137a780ab13d1f2ab2'; // Required for ?action=check
const ALERT_EMAIL = 'info@clopsai.com';
const FROM_EMAIL = 'heartbeat@macincode.com';
const STATE_FILE = __DIR__ . '/clops-heartbeat-state.json';
const TIMEOUT_SEC = 10;
const FAIL_THRESHOLD = 2; // Alert after 2 consecutive failures
const ALERT_COOLDOWN_SEC = 1800; // 30 minutes between repeat alerts

// Optional: push real heartbeats directly to Clops Status live dashboard
const HEARTBEAT_INGEST_URL = ''; // e.g. 'https://status.clopsai.com/api/heartbeats/ingest'
const HEARTBEAT_INGEST_KEY = ''; // Must match HEARTBEAT_INGEST_KEY in status app .env
const HEARTBEAT_SOURCE = 'macincode.com';

const TARGETS = [
    ['name' => 'Clops Status Hub', 'url' => 'https://status.clopsai.com/api/health'],
    ['name' => 'Clops AI Main Site', 'url' => 'https://clopsai.com/'],
    ['name' => 'Clops SSO', 'url' => 'https://sso.clopsai.com/.well-known/openid-configuration'],
];
// ─────────────────────────────────────────────────────────────────────────────


function probe_url(string $url): array
{
    $t0 = microtime(true);
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_TIMEOUT => TIMEOUT_SEC,
        CURLOPT_CONNECTTIMEOUT => TIMEOUT_SEC,
        CURLOPT_USERAGENT => 'MacincodeExternalHeartbeat/1.0',
        CURLOPT_SSL_VERIFYPEER => true,
    ]);
    curl_exec($ch);
    $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $err = curl_error($ch);
    curl_close($ch);
    $ms = round((microtime(true) - $t0) * 1000, 1);
    $ok = ($code >= 200 && $code < 400);
    return ['ok' => $ok, 'http_code' => $code, 'latency_ms' => $ms, 'error' => $err ?: null];
}

function load_state(): array
{
    if (!file_exists(STATE_FILE))
        return ['targets' => [], 'last_run' => null];
    $d = json_decode((string) file_get_contents(STATE_FILE), true);
    return is_array($d) ? $d : ['targets' => [], 'last_run' => null];
}

function save_state(array $state): void
{
    @file_put_contents(STATE_FILE, json_encode($state, JSON_PRETTY_PRINT), LOCK_EX);
}

function send_alert(string $subject, string $body): bool
{
    $headers = "From: Clops Heartbeat <" . FROM_EMAIL . ">\r\n"
        . "Content-Type: text/plain; charset=UTF-8\r\n";
    return @mail(ALERT_EMAIL, "[External Heartbeat] " . $subject, $body, $headers);
}

function push_to_status_hub(array $state): void
{
    if (HEARTBEAT_INGEST_URL === '' || HEARTBEAT_INGEST_KEY === '') {
        return;
    }
    $payload = json_encode([
        'source' => HEARTBEAT_SOURCE,
        'targets' => $state['targets'] ?? [],
    ]);
    $ch = curl_init(HEARTBEAT_INGEST_URL);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $payload,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 5,
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'X-Heartbeat-Key: ' . HEARTBEAT_INGEST_KEY,
        ],
    ]);
    curl_exec($ch);
    curl_close($ch);
}

function run_checks(): array
{
    $state = load_state();
    $now = time();
    $nowIso = gmdate('Y-m-d\TH:i:s\Z', $now);

    foreach (TARGETS as $t) {
        $name = $t['name'];
        $url = $t['url'];
        $res = probe_url($url);
        $prev = $state['targets'][$name] ?? ['fails' => 0, 'status' => 'unknown', 'last_alert' => 0];

        if (!$res['ok']) {
            $fails = (int) $prev['fails'] + 1;
            $status = ($fails >= FAIL_THRESHOLD) ? 'down' : 'degraded';
            if ($fails >= FAIL_THRESHOLD && ($now - (int) $prev['last_alert']) >= ALERT_COOLDOWN_SEC) {
                send_alert("DOWN: {$name}", "{$name} failed {$fails} consecutive external checks from macincode.com.\nURL: {$url}\nHTTP: {$res['http_code']}\nError: " . ($res['error'] ?? 'none') . "\nTime: {$nowIso}");
                $prev['last_alert'] = $now;
            }
        } else {
            if (($prev['status'] ?? '') === 'down') {
                send_alert("RECOVERED: {$name}", "{$name} is reachable again from macincode.com.\nURL: {$url}\nHTTP: {$res['http_code']} ({$res['latency_ms']} ms)\nTime: {$nowIso}");
            }
            $fails = 0;
            $status = 'up';
        }

        $state['targets'][$name] = [
            'url' => $url,
            'status' => $status,
            'http_code' => $res['http_code'],
            'latency_ms' => $res['latency_ms'],
            'error' => $res['error'],
            'fails' => $fails,
            'checked_at' => $nowIso,
            'last_alert' => (int) ($prev['last_alert'] ?? 0),
        ];
    }

    $state['last_run'] = $nowIso;
    save_state($state);
    push_to_status_hub($state);
    return $state;
}

$isCliCron = (PHP_SAPI === 'cli' && in_array('--cron', $argv ?? [], true));
$action = $_GET['action'] ?? '';

// Public read-only status JSON for optional polling by status.clopsai.com (no secrets exposed)
if ($action === 'status') {
    header('Content-Type: application/json');
    header('Cache-Control: no-store');
    echo json_encode(load_state());
    exit;
}

if ($isCliCron || $action === 'check') {
    if (!$isCliCron) {
        $key = (string) ($_GET['key'] ?? '');
        if (!hash_equals(CRON_KEY, $key)) {
            http_response_code(403);
            header('Content-Type: application/json');
            echo json_encode(['error' => 'Invalid key']);
            exit;
        }
    }
    $state = run_checks();
    if (!$isCliCron) {
        header('Content-Type: application/json');
        echo json_encode(['ok' => true, 'state' => $state]);
    }
    exit;
}

$state = load_state();
$overallOk = true;
foreach ($state['targets'] as $t) {
    if (($t['status'] ?? '') === 'down')
        $overallOk = false;
}
?><!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Clops VPS External Heartbeat (macincode.com)</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, Inter, sans-serif;
            background: #0b0f17;
            color: #e5e7eb;
            margin: 0;
            padding: 32px 16px;
        }

        .wrap {
            max-width: 720px;
            margin: 0 auto;
        }

        .banner {
            padding: 18px 22px;
            border-radius: 12px;
            margin-bottom: 18px;
            border: 1px solid
                <?= $overallOk ? 'rgba(16,185,129,.4)' : 'rgba(239,68,68,.4)' ?>
            ;
            background:
                <?= $overallOk ? 'rgba(16,185,129,.12)' : 'rgba(239,68,68,.12)' ?>
            ;
        }

        .row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #111827;
            border: 1px solid #243047;
            border-radius: 10px;
            padding: 14px 16px;
            margin-bottom: 10px;
            gap: 12px;
        }

        .pill {
            font-size: 12px;
            font-weight: 600;
            padding: 3px 10px;
            border-radius: 999px;
        }

        .up {
            background: rgba(16, 185, 129, .15);
            color: #34d399;
        }

        .down {
            background: rgba(239, 68, 68, .15);
            color: #f87171;
        }

        .degraded,
        .unknown {
            background: rgba(245, 158, 11, .15);
            color: #fbbf24;
        }

        .meta {
            color: #94a3b8;
            font-size: 12px;
        }
    </style>
</head>

<body>
    <div class="wrap">
        <div class="banner">
            <h2 style="margin:0 0 4px;"><?= $overallOk ? 'Clops Hetzner VPS Reachable' : 'External Outage Detected!' ?>
            </h2>
            <div class="meta">Monitored independently from macincode.com · Last run:
                <?= htmlspecialchars((string) ($state['last_run'] ?? 'Never (trigger cron)')) ?></div>
        </div>
        <?php foreach ($state['targets'] as $name => $t): ?>
            <div class="row">
                <div>
                    <div style="font-weight:600;"><?= htmlspecialchars($name) ?></div>
                    <div class="meta"><?= htmlspecialchars($t['url']) ?> · HTTP <?= (int) $t['http_code'] ?> ·
                        <?= htmlspecialchars((string) $t['latency_ms']) ?> ms</div>
                </div>
                <span
                    class="pill <?= htmlspecialchars($t['status']) ?>"><?= strtoupper(htmlspecialchars($t['status'])) ?></span>
            </div>
        <?php endforeach; ?>
        <p class="meta" style="margin-top:20px;">Full live dashboard: <a style="color:#a5b4fc;"
                href="https://status.clopsai.com">status.clopsai.com</a></p>
    </div>
</body>

</html>