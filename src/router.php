<?php
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if (!is_string($uri) || strpos($uri, '..') !== false) {
        http_response_code(404);
        header('Content-Type: text/plain');
        echo "Not found\n";
        return true;
    }
    $base = basename($uri);
    if ($base === 'config.php' || $base === 'db.php' || strcasecmp($base, 'hits.db') === 0 || substr($base, -4) === '.txt') {
        http_response_code(404);
        header('Content-Type: text/plain');
        echo "Not found\n";
        return true;
    }
    if ($uri === '/' || $uri === '') {
        require __DIR__.'/index.php';
        return true;
    }
    if (is_file(__DIR__.$uri)) {
        return false;
    }
    http_response_code(404);
    header('Content-Type: text/plain');
    echo "Not found\n";
    return true;
