<?php

$projectRoot = dirname(__DIR__);

require_once $projectRoot . '/vendor/autoload.php';

Dotenv\Dotenv::createImmutable($projectRoot)->load();

$pdo = require $projectRoot . '/config/database.php';
