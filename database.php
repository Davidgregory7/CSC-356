<?php
// Keep database credentials outside the website. Each connection uses
// native prepared statements and throws exceptions on database failures.
function database(): PDO {
    return new PDO('mysql:host=127.0.0.1;port=3306;dbname=ares_passage;charset=utf8mb4',
        getenv('ARES_DB_USER'), getenv('ARES_DB_PASSWORD'), [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]);
}
