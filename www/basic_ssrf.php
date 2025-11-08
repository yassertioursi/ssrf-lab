<?php
// Basic SSRF demo: no blacklist, no validation (intentionally unsafe for lab)
require_once __DIR__ . '/includes/bootstrap.php';

render_doctype_head('SSRF Lab | Basic SSRF');
render_page_header('Basic', 'Intentionally unsafe: fetches whatever URL/path is provided.');

if (!isset($_POST['read'])) {
    render_panel_start('Try a request');
    render_form($_SERVER['SCRIPT_NAME'], 'Remote URL or file path', 'file', 'http://example.com/', 'Fetch');
    render_panel_end();
    render_footer('Warning: This page performs no validation. For education only.');
    exit;
}

$file = (string)($_POST['file'] ?? '');
render_panel_start('Result');
// Intentionally no checks
$content = @file_get_contents($file);
if ($content === false) {
    render_note('Fetch failed or returned no data.', false);
} else {
    render_output($content, true);
}
render_panel_end();

echo '<section class="section"><a class="btn secondary" href="' . htmlspecialchars($_SERVER['SCRIPT_NAME']) . '">Try another</a></section>';

render_footer('Warning: This page performs no validation. For education only.');
?>
