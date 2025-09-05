<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
$input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
$lang = $input['lang'] ?? '';
if (!in_array($lang, ['en','ru','ua'])) json_response(['error'=>'invalid_lang'],400);
$_SESSION['lang'] = $lang;
json_response(['ok'=>true,'lang'=>$lang]);
