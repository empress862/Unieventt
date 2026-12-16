<?php
declare(strict_types=1);

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$databaseUrl = getenv('DATABASE_URL');
$sslMode = 'DISABLED';
$sslRequired = false;

if ($databaseUrl !== false && $databaseUrl !== '') {
    $parts = parse_url($databaseUrl);

    if (
        !is_array($parts)
        || strtolower($parts['scheme'] ?? '') !== 'mysql'
        || empty($parts['host'])
        || empty($parts['user'])
        || !array_key_exists('pass', $parts)
        || empty($parts['path'])
    ) {
        error_log('UniEvent database configuration error: DATABASE_URL must be a complete mysql:// URI.');
        http_response_code(500);
        exit('Database connection is not configured correctly.');
    }

    parse_str($parts['query'] ?? '', $query);
    $sslMode = strtoupper((string) ($query['ssl-mode'] ?? $query['ssl_mode'] ?? 'REQUIRED'));

    if (!in_array($sslMode, ['DISABLED', 'REQUIRED'], true)) {
        error_log('UniEvent database configuration error: unsupported DATABASE_URL ssl-mode.');
        http_response_code(500);
        exit('Database connection is not configured correctly.');
    }

    $host = $parts['host'];
    $username = rawurldecode($parts['user']);
    $password = rawurldecode($parts['pass']);
    $database = rawurldecode(ltrim($parts['path'], '/'));
    $port = $parts['port'] ?? 3306;
    $sslRequired = $sslMode !== 'DISABLED';
} else {
    $host = getenv('DB_HOST') ?: '127.0.0.1';
    $username = getenv('DB_USERNAME') ?: 'root';
    $password = getenv('DB_PASSWORD') ?: '';
    $database = getenv('DB_DATABASE') ?: 'university_events';
    $portValue = getenv('DB_PORT');
    $port = $portValue === false || $portValue === '' ? 3306 : (int) $portValue;
    $sslMode = strtoupper(getenv('DB_SSL_MODE') ?: 'DISABLED');
    $sslRequired = $sslMode !== 'DISABLED';
}

if (
    !is_int($port)
    || $port < 1
    || $port > 65535
    || $host === ''
    || $username === ''
    || $database === ''
    || !in_array($sslMode, ['DISABLED', 'REQUIRED'], true)
) {
    error_log('UniEvent database configuration error: invalid port or SSL mode.');
    http_response_code(500);
    exit('Database connection is not configured correctly.');
}

$conn = mysqli_init();
$sslCa = getenv('DB_SSL_CA');

if (!$conn) {
    error_log('UniEvent database connection failed: unable to initialize mysqli.');
    http_response_code(500);
    exit('Database connection failed. Check the server configuration.');
}

try {
    if ($sslRequired && $sslCa !== false && $sslCa !== '') {
        if (!mysqli_ssl_set($conn, null, null, $sslCa, null, null)) {
            throw new RuntimeException('Unable to configure the database CA certificate.');
        }
        if (!mysqli_options($conn, MYSQLI_OPT_SSL_VERIFY_SERVER_CERT, true)) {
            throw new RuntimeException('Unable to enable database certificate verification.');
        }
    }

    mysqli_real_connect(
        $conn,
        $host,
        $username,
        $password,
        $database,
        $port,
        null,
        $sslRequired ? MYSQLI_CLIENT_SSL : 0
    );
    mysqli_set_charset($conn, 'utf8mb4');
} catch (mysqli_sql_exception | RuntimeException $exception) {
    error_log('UniEvent database connection failed: ' . $exception->getMessage());
    http_response_code(500);
    exit('Database connection failed. Check the server configuration.');
}
