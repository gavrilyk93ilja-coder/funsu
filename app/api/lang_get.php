<?php
require_once __DIR__ . '/../i18n.php';
$lang = get_locale();
$translations = load_translations($lang);
json_response(['lang'=>$lang,'translations'=>$translations]);
