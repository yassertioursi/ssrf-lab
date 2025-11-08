<?php
// DNS Rebinding lab page using separated view and logic includes
require_once __DIR__ . '/includes/bootstrap.php';

render_doctype_head('SSRF Lab | DNS Rebinding');
render_page_header('DNS Rebinding', 'Demonstrate bypass of IP blacklist via domain re-resolution.');

if (!isset($_POST['read'])) {
	render_panel_start('Test a URL');
	render_form($_SERVER['SCRIPT_NAME'], 'Remote URL', 'file', 'http://remote_server/file.txt', 'Fetch');
	render_panel_end();
	render_footer('For defense: DNS pinning, IP allowlists, egress filtering.');
	exit;
}

$file = strtolower($_POST['file']);
render_panel_start('Result');
if (strstr($file, 'localhost') == false && preg_match('/(^https*:\/\/[^:\/]+)/', $file) == true) {
	$parts = parse_url($file);
	$host = $parts['host'] ?? '';
	$ip = resolve_host_to_ip($host);
	if ($ip === null) {
		render_note('Domain could not be resolved.', false);
	} elseif (is_private_or_disallowed($ip)) {
		render_note('Resolved IP ' . $ip . ' is blacklisted.', false);
	} else {
		render_note('Resolved ' . $host . ' → ' . $ip . ' (allowed).', true);
		render_output(@file_get_contents($file));
	}
} elseif (strstr($file, 'localhost') == true && preg_match('/(^https*:\/\/[^:\/]+)/', $file) == true) {
	render_note('Localhost blocked to illustrate blacklist handling.', false);
} else {
	render_output(@file_get_contents($file));
}
render_panel_end();

echo '<section class="section"><a class="btn secondary" href="' . htmlspecialchars($_SERVER['SCRIPT_NAME']) . '">Try another</a></section>';

render_footer('For defense: DNS pinning, IP allowlists, egress filtering.');
?>
