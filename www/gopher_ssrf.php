<?php
// Gopher Protocol SSRF - allows non-HTTP schemes for protocol injection
require_once __DIR__ . '/includes/bootstrap.php';

render_doctype_head('SSRF Lab | Protocol Abuse (gopher)');
render_page_header('Protocol Abuse', 'Use gopher:// to inject commands into internal services like Redis.');

if (!isset($_POST['read'])) {
    // POC Demonstration Section
    echo '<section class="panel" style="background: linear-gradient(135deg, #0a1a15, #0d1612); border-color: rgba(57,255,20,0.2);">';
    echo '<h2>🎯 POC: Gopher SSRF Attack Chain</h2>';
    echo '<div style="color: var(--muted); line-height: 1.6;">';
    echo '<p><strong style="color: var(--accent);">Scenario:</strong> Internal Redis service accessible only from localhost.</p>';
    echo '<ol style="margin: 12px 0 12px 20px;">';
    echo '<li><strong>Reconnaissance:</strong> Discover internal service via error messages or port scanning</li>';
    echo '<li><strong>Craft payload:</strong> Build Redis command using gopher:// protocol</li>';
    echo '<li><strong>Execute:</strong> Submit gopher URL to vulnerable SSRF endpoint</li>';
    echo '<li><strong>Extract:</strong> Retrieve flag/data from service response</li>';
    echo '</ol>';
    echo '<p><strong style="color: var(--accent-2);">Demo Steps:</strong></p>';
    echo '<ol style="margin: 8px 0 8px 20px; color: #a0e0d0;">';
    echo '<li>Use builder below to create: <code style="color: var(--accent);">SET flag "SSRF_SUCCESS"</code></li>';
    echo '<li>Submit the generated gopher URL → observe write confirmation</li>';
    echo '<li>Build and send: <code style="color: var(--accent);">GET flag</code></li>';
    echo '<li>See retrieved value proving command injection worked</li>';
    echo '</ol>';
    echo '</div>';
    echo '</section>';
    
    render_panel_start('Craft a gopher URL');
    echo '<p class="note">Quick examples (click to copy):</p>';
    echo '<ul style="color: var(--muted); font-size: 0.9rem; margin: 8px 0 16px 20px;">';
    echo '<li><code>gopher://redis:6379/_PING%0D%0A</code> - Test connectivity</li>';
    echo '<li><code>gopher://redis:6379/_SET%20flag%20SSRF_SUCCESS%0D%0A</code> - Write a key</li>';
    echo '<li><code>gopher://redis:6379/_GET%20flag%0D%0A</code> - Read the key</li>';
    echo '</ul>';
    render_form($_SERVER['SCRIPT_NAME'], 'Gopher URL', 'file', 'gopher://redis:6379/_PING%0D%0A', 'Send');
    render_panel_end();
    
    echo '<section class="panel" style="margin-top: 20px;">';
    echo '<h2>Protocol Injection Builder</h2>';
    echo '<p class="note">Quick Redis command builder:</p>';
    echo '<form method="post" style="margin-top: 12px;">';
    echo '<label class="label">Command</label>';
    echo '<select name="redis_cmd" class="input" style="margin-bottom: 10px;">';
    echo '<option value="PING">PING</option>';
    echo '<option value="SET">SET key value</option>';
    echo '<option value="GET">GET key</option>';
    echo '<option value="INFO">INFO</option>';
    echo '</select>';
    echo '<label class="label">Key (for SET/GET)</label>';
    echo '<input type="text" name="redis_key" class="input" value="flag" style="margin-bottom: 10px;" />';
    echo '<label class="label">Value (for SET)</label>';
    echo '<input type="text" name="redis_val" class="input" value="captured" style="margin-bottom: 12px;" />';
    echo '<button class="btn" name="build" value="1" type="submit">Build gopher URL</button>';
    echo '</form>';
    echo '</section>';
    
    render_footer('Defense: block non-HTTP schemes, validate URLs, use egress filtering.');
    exit;
}

// Handle builder
if (isset($_POST['build'])) {
    $cmd = $_POST['redis_cmd'] ?? 'PING';
    $key = $_POST['redis_key'] ?? 'flag';
    $val = $_POST['redis_val'] ?? 'captured';
    
    $payload = '';
    if ($cmd === 'PING') {
        $payload = build_redis_command('PING');
    } elseif ($cmd === 'SET') {
        $payload = build_redis_command('SET', [$key, $val]);
    } elseif ($cmd === 'GET') {
        $payload = build_redis_command('GET', [$key]);
    } elseif ($cmd === 'INFO') {
        $payload = build_redis_command('INFO');
    }
    
    $encoded = rawurlencode($payload);
    $gopherUrl = "gopher://redis:6379/_" . $encoded;
    
    render_panel_start('Built URL');
    echo '<p class="note good">Copy this URL and paste it in the form above:</p>';
    echo '<div class="output" style="word-break: break-all;">' . htmlspecialchars($gopherUrl) . '</div>';
    echo '<p class="note" style="margin-top: 12px;">Raw payload:</p>';
    echo '<div class="output">' . htmlspecialchars($payload) . '</div>';
    render_panel_end();
    
    echo '<section class="section"><a class="btn secondary" href="' . htmlspecialchars($_SERVER['SCRIPT_NAME']) . '">Back</a></section>';
    render_footer('Defense: block non-HTTP schemes, validate URLs, use egress filtering.');
    exit;
}

// Handle fetch
$url = trim($_POST['file'] ?? '');
render_panel_start('Result');

$parsed = parse_gopher_url($url);
if (!$parsed) {
    render_note('Invalid gopher URL. Expected format: gopher://host:port/_payload', false);
} else {
    $host = $parsed['host'];
    $port = $parsed['port'];
    $payload = $parsed['payload'];
    
    echo '<p class="note">Sending to <strong>' . htmlspecialchars($host) . ':' . htmlspecialchars((string)$port) . '</strong></p>';
    echo '<p class="note">Payload (' . strlen($payload) . ' bytes):</p>';
    echo '<div class="output" style="max-height: 150px; overflow-y: auto;">' . htmlspecialchars($payload) . '</div>';
    
    [$success, $response] = send_raw_tcp($host, $port, $payload, 2);
    
    if (!$success) {
        render_note('Error: ' . htmlspecialchars($response), false);
    } else {
        echo '<p class="note good" style="margin-top: 12px;">Response received (' . strlen($response) . ' bytes):</p>';
        echo '<div class="output" style="max-height: 300px; overflow-y: auto;">' . htmlspecialchars($response) . '</div>';
    }
}

render_panel_end();
echo '<section class="section"><a class="btn secondary" href="' . htmlspecialchars($_SERVER['SCRIPT_NAME']) . '">Try another</a></section>';

render_footer('Defense: block non-HTTP schemes, validate URLs, use egress filtering.');
?>
