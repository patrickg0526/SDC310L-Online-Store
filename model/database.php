<?php
// MODEL: database connection for the online_store database.
// Uses the least-privilege store_user account created by db/create_db.sql (not root).
// If the connection fails, a PDOException is thrown and the controller shows the error view.

function get_db()
{
    static $db = null;   // reuse one connection for the whole request

    if ($db === null) {
        $dsn      = 'mysql:host=localhost;dbname=online_store;charset=utf8mb4';
        $username = 'store_user';
        $password = 'SummitTrail#Dev2026';   // local development password from db/create_db.sql
        $options  = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,  // throw exceptions on database errors
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,        // return rows as associative arrays
            PDO::ATTR_EMULATE_PREPARES   => false,                   // use real prepared statements
        ];
        $db = new PDO($dsn, $username, $password, $options);
    }
    return $db;
}
