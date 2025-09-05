<?php
// app/i18n.php
function get_locale() {
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    if (!empty($_SESSION['lang'])) return $_SESSION['lang'];
    if (!empty($_GET['lang'])) return $_GET['lang'];
    if (!empty($_SERVER['HTTP_ACCEPT_LANGUAGE'])) {
        $l = substr($_SERVER['HTTP_ACCEPT_LANGUAGE'], 0, 2);
        if (in_array($l, ['en','ru','ua'])) return $l;
    }
    return 'ru';
}

function load_translations($code=null) {
    if ($code === null) $code = get_locale();
    $file = __DIR__ . '/../resources/lang/' . $code . '.json';
    if (!file_exists($file)) return [];
    $json = file_get_contents($file);
    return json_decode($json, true) ?: [];
}

function t($key, $default='') {
    static $trans = null;
    if ($trans === null) $trans = load_translations();
    return $trans[$key] ?? ($default ?: $key);
}
