<?php

$configDir = 'd:\\Data Wendi\\PROJECT\\limbanganid\\config';
$files = glob($configDir . '/*.php');

foreach ($files as $file) {
    $filename = basename($file, '.php');
    try {
        $config = require $file;
        if (!is_array($config)) {
            echo "ERROR in $filename: returned " . gettype($config) . "\n";
        } else {
            echo "OK: $filename\n";
        }
    } catch (Throwable $e) {
        echo "EXCEPTION in $filename: " . $e->getMessage() . "\n";
    }
}
