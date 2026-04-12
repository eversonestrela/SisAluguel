<?php

/**
 * Hostinger entry point.
 * Forwards all requests to the public/ directory.
 */
define('PUBLIC_PATH', __DIR__ . '/public');

require PUBLIC_PATH . '/index.php';
