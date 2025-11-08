<?php
// Common bootstrap: constants and autoload (simple) for lab

define('LAB_ROOT', __DIR__ . '/..');
define('LAB_VERSION', '1.0.0');

require_once __DIR__ . '/render.php';
require_once __DIR__ . '/ssrf_utils.php';
?>