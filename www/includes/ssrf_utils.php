<?php
// SSRF related utility functions (logic layer)

const DISALLOWED_CIDRS = [ '127.0.0.1/24', '169.254.0.0/16', '0.0.0.0/8' ];

function ip_in_cidr(string $cidr, string $ip): bool {
    [$prefix, $mask] = explode('/', $cidr);
    return 0 === (((ip2long($ip) ^ ip2long($prefix)) >> $mask) << $mask);
}

function is_private_or_disallowed(string $ip): bool {
    foreach (DISALLOWED_CIDRS as $cidr) {
        if (ip_in_cidr($cidr, $ip)) return true;
    }
    return false;
}

function resolve_host_to_ip(string $host): ?string {
    if (filter_var($host, FILTER_VALIDATE_IP)) return $host;
    $records = dns_get_record($host, DNS_A);
    if ($records && count($records) > 0) return $records[0]['ip'];
    return null;
}

// === Gopher/Protocol SSRF helpers ===

function parse_gopher_url(string $url): ?array {
    // Parse gopher://host:port/_<payload>
    $parts = parse_url($url);
    if (!$parts || strtolower($parts['scheme'] ?? '') !== 'gopher') return null;
    
    $host = $parts['host'] ?? '';
    $port = $parts['port'] ?? 70;
    $path = $parts['path'] ?? '';
    
    // Strip leading / and _ if present
    if (strlen($path) > 0 && $path[0] === '/') $path = substr($path, 1);
    if (strlen($path) > 0 && $path[0] === '_') $path = substr($path, 1);
    
    $payload = rawurldecode($path);
    
    return ['host' => $host, 'port' => (int)$port, 'payload' => $payload];
}

function send_raw_tcp(string $host, int $port, string $data, int $timeoutSec = 3): array {
    $errno = 0;
    $errstr = '';
    $fp = @fsockopen($host, $port, $errno, $errstr, $timeoutSec);
    
    if (!$fp) {
        return [false, "Connection failed: $errstr ($errno)"];
    }
    
    stream_set_timeout($fp, $timeoutSec);
    $written = @fwrite($fp, $data);
    
    if ($written === false) {
        fclose($fp);
        return [false, 'Write failed'];
    }
    
    $response = '';
    while (!feof($fp)) {
        $chunk = fread($fp, 4096);
        if ($chunk === false || $chunk === '') break;
        $response .= $chunk;
        if (strlen($response) > 65536) break; // Cap at 64KB
    }
    
    fclose($fp);
    return [true, $response];
}

function build_redis_command(string $cmd, array $args = []): string {
    // Build Redis protocol request (RESP)
    $parts = array_merge([$cmd], $args);
    $lines = ['*' . count($parts)];
    foreach ($parts as $p) {
        $lines[] = '$' . strlen($p);
        $lines[] = $p;
    }
    return implode("\r\n", $lines) . "\r\n";
}
?>