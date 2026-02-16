<?php
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') 
            ? "https://" 
            : "http://";

// HTTP_HOST already contains port if exists (example: localhost:81)
define('BASE_URL', $protocol . $_SERVER['HTTP_HOST'] . '/jobdemo1/');

// File system path (for includes)
define('BASE_PATH', $_SERVER['DOCUMENT_ROOT'] . '/jobdemo1/');

?>