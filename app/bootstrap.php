<?php
declare(strict_types=1);
session_start();
$env = parse_ini_file(__DIR__ . '/../.env', false, INI_SCANNER_TYPED) ?: [];
define('DB_PATH', $env['DB_PATH'] ?? __DIR__ . '/../storage/database.sqlite');
define('SITE_URL', $env['SITE_URL'] ?? 'http://localhost:8000');
define('COMMISSION_PERCENT', (float)($env['COMMISSION_PERCENT'] ?? 5.0));
if (!is_dir(__DIR__ . '/../storage')) mkdir(__DIR__ . '/../storage', 0777, true);
function db(): PDO { static $pdo=null; if ($pdo===null){ $pdo=new PDO('sqlite:'.DB_PATH); $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION); $pdo->exec('PRAGMA foreign_keys = ON;'); } return $pdo; }
function json_response($data,int $code=200){ http_response_code($code); header('Content-Type: application/json; charset=utf-8'); echo json_encode($data, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES); exit; }
function user_id(): ?int { return $_SESSION['uid'] ?? null; }
function is_admin(): bool { return ($_SESSION['role'] ?? '') === 'admin'; }
function require_auth(){ $uid=user_id(); if(!$uid) json_response(['error'=>'unauthenticated'],401); return (int)$uid; }
function require_admin(){ if(!is_admin()) json_response(['error'=>'admin_required'],403); }
function now(){ return (new DateTimeImmutable('now', new DateTimeZone('UTC')))->format('Y-m-d H:i:s'); }
