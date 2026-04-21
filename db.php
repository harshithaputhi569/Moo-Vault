<?php
// db.php - robust DB connector (drop into your project)

// DB config - change if needed
$dbHost = 'localhost';
$dbUser = 'root';
$dbPass = 'Hari@$311';
$dbName = 'milk_delivery';

// Helper that displays friendly troubleshooting info and exits
function db_error_page($title, $msg) {
    http_response_code(500);
    echo "<h2>" . htmlspecialchars($title) . "</h2>";
    echo "<p>" . nl2br(htmlspecialchars($msg)) . "</p>";
    echo "<hr>";
    echo "<p>Quick checks:</p>";
    echo "<ul>
            <li>Are you opening this via <strong>http://localhost/..</strong> (not file://)?</li>
            <li>Create a file <code>phpinfo.php</code> with <code>&lt;?php phpinfo(); ?&gt;</code> and open it to see loaded extensions and <em>Loaded Configuration File</em>.</li>
          </ul>";
    exit;
}

// Try mysqli if available
if (extension_loaded('mysqli')) {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    try {
        $conn = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
        $conn->set_charset('utf8mb4');
        // Use $conn for mysqli usage
        return;
    } catch (Throwable $e) {
        db_error_page('MySQLi: Connection failed', $e->getMessage());
    }
}

// Fallback: try PDO (pdo_mysql)
if (extension_loaded('pdo_mysql')) {
    try {
        $dsn = "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4";
        $pdo = new PDO($dsn, $dbUser, $dbPass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        // Expose $pdo to scripts that include this file
        return;
    } catch (Throwable $e) {
        db_error_page('PDO MySQL: Connection failed', $e->getMessage());
    }
}

// Neither mysqli nor pdo_mysql available
$msg = "Your PHP does not have the MySQL extensions loaded.\n\n"
     . "Enable one of the following PHP extensions:\n"
     . " - mysqli (recommended for your current code), or\n"
     . " - pdo_mysql (then update code to use PDO or use this PDO instance)\n\n"
     . "On Windows/XAMPP: edit the php.ini used by Apache and uncomment/enable php_mysqli (see instructions).\n"
     . "On Linux (Ubuntu/Debian): install the package `php-mysql` and restart Apache.\n\n"
     . "If you need help, create phpinfo.php with `<?php phpinfo();` and open it; paste the 'Loaded Configuration File' and whether 'mysqli' appears.";
db_error_page('Missing PHP MySQL extension', $msg);
