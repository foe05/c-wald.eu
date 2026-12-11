<?php
// /llms.txt (rewritten here by .htaccess). Content from lib/ai-info.php.
$d = require __DIR__ . '/lib/ai-info.php';
require_once __DIR__ . '/lib/ai-info-render.php';
header('Content-Type: text/plain; charset=utf-8');
echo cwald_llms_txt($d, 'https://c-wald.eu');
