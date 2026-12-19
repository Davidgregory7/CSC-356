<?php
// Only the local terminal can provision accounts. Never run setup over HTTP.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require __DIR__ . '/database.php';
try {
    $db = database();
    $db->exec(file_get_contents(__DIR__ . '/employee_access.sql'));
    // The original seed data assigns employee 1 to pilot Maya Chen.
    $existing = $db->query("SELECT userid FROM employee_accounts WHERE employee_id = 1")->fetchColumn();
    if (!$existing) {
        $password = getenv('ARES_NEW_PASSWORD');
        if (!$password || strlen(trim($password)) < 12 || strlen($password) > 72) {
            fwrite(STDERR, "Choose an employee password of 12 to 72 bytes.\n");
            exit(1);
        }
        $add = $db->prepare("INSERT INTO employee_accounts (employee_id, userid, password_hash)
                             VALUES (1, 'mchen', ?)");
        $add->execute([password_hash($password, PASSWORD_DEFAULT)]);
    }
    // Only SELECT is needed when serving web requests. Generate a separate
    // database login once and keep its random password outside the web root.
    $file = getenv('ARES_SETTINGS');
    if (!is_file($file)) {
        $secret = 'Aa1!' . bin2hex(random_bytes(24));
        $db->exec("CREATE USER 'ares_crew_reader'@'127.0.0.1' IDENTIFIED BY '$secret'");
        foreach (['Employees','employee_accounts','Tours','Spacecraft','Spaceports'] as $table) {
            $db->exec("GRANT SELECT ON ares_passage.$table TO 'ares_crew_reader'@'127.0.0.1'");
        }
        if (file_put_contents($file, $secret) === false) exit(1);
    }
    echo "Crew account ready. Sign in as mchen.\n";
} catch (PDOException $error) {
    fwrite(STDERR, "Setup failed. Check MySQL, the root password and the original ares_passage tables.\n");
    fwrite(STDERR, "Database code: " . ($error->errorInfo[1] ?? $error->getCode()) . "\n");
    exit(1);
}
