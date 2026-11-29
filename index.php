
<?php

$config = require __DIR__ . '/config/config.php';

date_default_timezone_set($config['timezone']);

echo '<h1>' . htmlspecialchars($config['name']) . '</h1>';

echo '<p>Konfigurimi u lexua me sukses!</p>';

echo '<p>URL bazë: '
    . htmlspecialchars($config['url'])
    . '</p>';

echo '<p>Ora aktuale: ' . date('H:i:s') . '</p>';
