<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width,initial-scale=1" />
	<title>SSRF Lab | Landing</title>
	<link rel="stylesheet" href="assets/css/lab.css" />
</head>
<body>
	<header class="site-header">
		<h1><span class="accent">SSRF</span> Vulnerable Lab</h1>
		<p class="tagline">Explore server-side request forgery vectors in a controlled environment.</p>
	</header>

	<main class="grid">
		<a class="card" href="basic_ssrf.php">
			<h2>Basic SSRF (no filters)</h2>
			<p>Intentionally unsafe endpoint that fetches any provided URL or file path.</p>
			<span class="cta">Open Lab →</span>
		</a>
		<a class="card" href="gopher_ssrf.php">
			<h2>Protocol Abuse (gopher://)</h2>
			<p>Inject raw TCP commands into Redis/memcached via gopher:// URLs.</p>
			<span class="cta">Open Lab →</span>
		</a>
		<a class="card" href="dns_rebinding.php">
			<h2>DNS Rebinding SSRF</h2>
			<p>Abuse DNS resolution changes to bypass IP blacklist and pivot internal services.</p>
			<span class="cta">Open Lab →</span>
		</a>

	</main>

	<footer class="footer">
		<p>Educational use only. Harden real apps: proper allowlists, SSRF proxies, metadata service isolation.</p>
	</footer>
</body>
</html>
