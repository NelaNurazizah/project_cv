<?php
// tests/functional.php
// Functional smoke tests for Project CV.

$baseUrl = 'http://127.0.0.1:8001';
$tests = [];

function request($url, &$httpCode = null) {
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_HEADER, true);
        curl_setopt($ch, CURLOPT_NOBODY, false);
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        curl_close($ch);
        return $response;
    }
    $context = stream_context_create(['http' => ['method' => 'GET', 'ignore_errors' => true]]);
    $response = file_get_contents($url, false, $context);
    if (isset($http_response_header)) {
        foreach ($http_response_header as $header) {
            if (preg_match('#^HTTP/\d+\.\d+\s+(\d+)#', $header, $m)) {
                $httpCode = (int)$m[1];
                break;
            }
        }
    }
    return $response;
}

function is_success($code) {
    return $code >= 200 && $code < 300;
}

$tests[] = [
    'name' => 'Home page loads',
    'path' => '/',
    'assert' => function($body, $code) {
        return is_success($code) && strpos($body, '<title>') !== false;
    },
];

$tests[] = [
    'name' => 'Login page loads',
    'path' => '/login.php',
    'assert' => function($body, $code) {
        return is_success($code) && strpos($body, '<form') !== false && strpos($body, 'name="password"') !== false;
    },
];

$tests[] = [
    'name' => 'Profile page redirects when unauthenticated',
    'path' => '/user/profile.php',
    'assert' => function($body, $code) {
        return $code === 302 || $code === 301 || strpos($body, 'Location: /project_cv/login.php') !== false || strpos($body, 'login.php') !== false;
    },
];

$tests[] = [
    'name' => 'Public CV page can be requested',
    'path' => '/index.php',
    'assert' => function($body, $code) {
        return is_success($code) && (strpos($body, 'CV Modern') !== false || strpos($body, 'About Me') !== false || strpos($body, 'Download CV') !== false);
    },
];

$tests[] = [
    'name' => 'Default profile or no-default message appears',
    'path' => '/index.php',
    'assert' => function($body, $code) {
        return is_success($code) && (strpos($body, 'No default CV configured') === false);
    },
];

$failed = 0;
foreach ($tests as $test) {
    $url = rtrim($baseUrl, '/') . $test['path'];
    $body = request($url, $code);
    $ok = false;
    try {
        $ok = (bool)call_user_func($test['assert'], $body, $code);
    } catch (Throwable $e) {
        $ok = false;
    }
    if ($ok) {
        echo "[PASS] {$test['name']} ({$code})\n";
    } else {
        echo "[FAIL] {$test['name']} ({$code})\n";
        $failed++;
    }
}

if ($failed > 0) {
    echo "\n$failed test(s) failed.\n";
    exit(1);
}

echo "\nAll functional tests passed.\n";
exit(0);
