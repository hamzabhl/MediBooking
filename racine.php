<?php

require_once __DIR__ . '/vendor/autoload.php';
define("RACINE", __DIR__);

// Protocol and host
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
$host = $_SERVER['HTTP_HOST'];

// Document root
$docRoot = realpath($_SERVER['DOCUMENT_ROOT']); // e.g., C:/xampp/htdocs
$projectFolder = str_replace('\\', '/', str_replace($docRoot, '', realpath(RACINE)));

// Ensure it starts with a slash if not empty
$projectFolder = $projectFolder ? '/' . ltrim($projectFolder, '/') : '';

// Base URL
$baseUrl = $protocol . $host . $projectFolder;