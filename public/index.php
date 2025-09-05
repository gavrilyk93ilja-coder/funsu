<?php
require __DIR__ . '/../app/bootstrap.php';
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

// install
if ($uri === '/install' && $method === 'GET') { require __DIR__ . '/../scripts/install.php'; exit; }

// pages
if ($uri === '/' && $method === 'GET') { require __DIR__ . '/../views/home.blade.php'; exit; }
if ($uri === '/catalog' && $method === 'GET') { require __DIR__ . '/../views/catalog.blade.php'; exit; }
if ($uri === '/register' && $method === 'GET') { require __DIR__ . '/../views/register.blade.php'; exit; }
if ($uri === '/account' && $method === 'GET') { require __DIR__ . '/../views/account.blade.php'; exit; }

// auth
if ($uri === '/api/register' && $method === 'POST') { require __DIR__ . '/../app/api/register.php'; exit; }
if ($uri === '/api/login' && $method === 'POST') { require __DIR__ . '/../app/api/login.php'; exit; }
if ($uri === '/api/logout' && $method === 'POST') { session_destroy(); header('Location:/'); exit; }

// listings
if ($uri === '/api/listings' && $method === 'GET') { require __DIR__ . '/../app/api/listings_index.php'; exit; }
if ($uri === '/api/listings' && $method === 'POST') { require __DIR__ . '/../app/api/listings_store.php'; exit; }

// wallet & payout
if ($uri === '/api/wallet' && $method === 'GET') { require __DIR__ . '/../app/api/wallet_show.php'; exit; }
if ($uri === '/api/wallet/deposit' && $method === 'POST') { require __DIR__ . '/../app/api/wallet_deposit_mock.php'; exit; }
if ($uri === '/api/wallet/withdraw' && $method === 'POST') { require __DIR__ . '/../app/api/wallet_withdraw.php'; exit; }
if ($uri === '/api/payout' && $method === 'GET') { require __DIR__ . '/../app/api/payout_get.php'; exit; }
if ($uri === '/api/payout' && $method === 'POST') { require __DIR__ . '/../app/api/payout_store.php'; exit; }


// Admin SPA and admin API routes (merged)
if ($uri === '/admin' && $method === 'GET') { readfile(__DIR__ . '/admin/index.html'); exit; }
if ($uri === '/api/admin/login' && $method === 'POST') { require __DIR__ . '/../app/api/admin_login.php'; exit; }
if ($uri === '/api/providers' && $method === 'GET') { require __DIR__ . '/../app/api/providers_index.php'; exit; }
if ($uri === '/api/providers' && $method === 'POST') { require __DIR__ . '/../app/api/providers_store.php'; exit; }
if (preg_match('#^/api/providers/(\\d+)$#',$uri,$m)) { $_GET['id']=$m[1]; if ($method==='GET'){ require __DIR__ . '/../app/api/providers_show.php'; exit; } if ($method==='POST' || $method==='PUT'){ require __DIR__ . '/../app/api/providers_update.php'; exit; } if ($method==='DELETE'){ require __DIR__ . '/../app/api/providers_delete.php'; exit; } }


// Admin SPA and APIs
if ($uri === '/admin' && $method === 'GET') { readfile(__DIR__ . '/admin/index.html'); exit; }
if ($uri === '/api/admin/stats' && $method === 'GET') { require __DIR__ . '/../app/api/admin_stats.php'; exit; }
if ($uri === '/api/tariffs' && $method === 'GET') { require __DIR__ . '/../app/api/tariffs_index.php'; exit; }
if ($uri === '/api/tariffs' && $method === 'POST') { require __DIR__ . '/../app/api/tariffs_store.php'; exit; }
if ($uri === '/api/currencies' && $method === 'GET') { require __DIR__ . '/../app/api/currencies_index.php'; exit; }
if ($uri === '/api/currencies' && $method === 'POST') { require __DIR__ . '/../app/api/currencies_store.php'; exit; }
if ($uri === '/api/disputes' && $method === 'GET') { require __DIR__ . '/../app/api/disputes_index.php'; exit; }
if ($uri === '/api/admin/users' && $method === 'GET') { require __DIR__ . '/../app/api/admin_users.php'; exit; }

http_response_code(404);
echo 'Not Found';
