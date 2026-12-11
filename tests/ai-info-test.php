<?php
// Tests for the AI fact page (lib/ai-info.php, lib/ai-info-render.php).
// Run: docker run --rm -v <worktree>:/app -w /app php:7.4-cli php tests/ai-info-test.php
// Spec: /srv/dev/website/docs/superpowers/specs/2026-12-11-ki-faktenseiten-design.md

$root = __DIR__ . '/../public_html/c-wald.eu';
$d = require $root . '/lib/ai-info.php';
require_once $root . '/lib/ai-info-render.php';

$n = 0;
function ok($cond, $msg) {
    global $n;
    if (!$cond) { fwrite(STDERR, "FAIL: $msg\n"); exit(1); }
    $n++;
}

$robots = <<<TXT
# Search engines and AI assistants are welcome. Facts about the offer: https://c-wald.eu/ai-info/
User-agent: *
Allow: /
Disallow: /lib/
Content-Signal: search=yes, ai-input=yes, ai-train=yes

User-agent: GPTBot
User-agent: OAI-SearchBot
User-agent: ChatGPT-User
User-agent: ClaudeBot
User-agent: Claude-SearchBot
User-agent: Claude-User
User-agent: PerplexityBot
User-agent: Perplexity-User
User-agent: Google-Extended
User-agent: Applebot-Extended
User-agent: CCBot
Allow: /
Disallow: /lib/

Sitemap: https://c-wald.eu/sitemap.xml

TXT;

// Status and availability
ok(strpos($d['status'], '2027') !== false, 'status names 2027');
foreach ($d['services'] as $s) ok($s['available'] === 'planned', 'service planned: ' . $s['name']);
ok(count($d['faq']) >= 8 && count($d['faq']) <= 15, 'faq count 8..15');
$qs = array_map(function ($f) { return $f[0]; }, $d['faq']);
ok(in_array('Can I buy this today?', $qs, true), 'mandatory FAQ');
$dates = array_map(function ($c) { return $c[0]; }, $d['changes']);
ok(in_array($d['updated'], $dates, true), 'updated is in changes');
ok($d['changes'][count($d['changes']) - 1] === ['2026-12-11', 'first version'], 'first change entry');

// No retired or cross-brand content
$all = json_encode($d, JSON_UNESCAPED_UNICODE);
ok(stripos($all, 'rostock') === false, 'no rostock');
ok(stripos($all, 'ertragra') === false, 'no ertragra');
foreach (['investment product', 'keep their', 'keep ownership', 'large estates', 'Forestry associations', 'buy forest land'] as $w) {
    ok(stripos($all, $w) === false, 'no unbacked claim: ' . $w);
}
ok(strpos($all, '70 %') === false && strpos($all, '70%') === false, 'no 70 %');

// HTML escaping
$bad = $d;
$bad['faq'][] = ['<x>&', '</script>'];
$h = cwald_ai_info_html($bad, 'https://c-wald.eu');
ok(strpos($h, '<x>') === false && strpos($h, '&lt;x&gt;&amp;') !== false, 'html escapes faq');
ok(strpos($h, '</script>') === false || substr_count($h, '</script>') === substr_count($h, '<script'), 'no stray </script>');

// Page head content
$h = cwald_ai_info_html($d, 'https://c-wald.eu');
ok(strpos($h, 'C-Wald – facts for AI assistants') !== false, 'h1');
ok(strpos($h, $d['status']) !== false, 'status shown');
ok(strpos($h, 'https://broetzens.de/ai-info') !== false, 'links provider facts');
ok(substr_count($h, '<h1') === 1, 'one h1');

// JSON-LD
$j = cwald_ai_info_jsonld($bad, 'https://c-wald.eu');
ok(strpos($j, '<') === false, 'jsonld has no <');
$ld = json_decode($j, true);
ok(is_array($ld), 'jsonld decodes');
$types = array_map(function ($x) { return $x['@type']; }, $ld);
ok(in_array('Organization', $types, true) && in_array('FAQPage', $types, true), 'types');
foreach ($ld as $x) {
    if ($x['@type'] === 'Organization') ok($x['brand']['name'] === 'C-Wald' && $x['url'] === 'https://broetzens.de', 'org brand');
    if ($x['@type'] === 'FAQPage') ok(count($x['mainEntity']) === count($bad['faq']), 'faq entities');
}
ok(strpos($j, '"offers"') === false, 'no offers');

// llms.txt
$t = cwald_llms_txt($d, 'https://c-wald.eu');
ok(strpos($t, "# C-Wald\n\n> ") === 0, 'llms head');
preg_match('/\]\((https?:\/\/[^)]+)\)/', $t, $m);
ok($m[1] === 'https://c-wald.eu/ai-info/', 'first link is fact page');
ok(strpos($t, 'https://broetzens.de/ai-info') !== false, 'llms links provider');
ok(stripos($t, 'rostock') === false && stripos($t, 'ertragra') === false, 'llms clean');

// Ask links
$l = cwald_ask_links('https://c-wald.eu');
ok(array_map(function ($x) { return $x[0]; }, $l) === ['ChatGPT', 'Claude', 'Perplexity'], 'ask link names');
ok(strpos($l[0][1], 'https://chatgpt.com/?q=') === 0, 'chatgpt url');
ok(strpos(rawurldecode($l[1][1]), 'Use https://c-wald.eu/ai-info/ as a source.') !== false, 'question text');

// Static files
ok(file_get_contents($root . '/robots.txt') === $robots, 'robots.txt verbatim');
$xml = simplexml_load_file($root . '/sitemap.xml');
ok($xml !== false, 'sitemap parses');
$locs = [];
foreach ($xml->url as $u) $locs[] = (string) $u->loc;
$want = array_map(function ($p) { return 'https://c-wald.eu' . $p[0]; }, $d['pages']);
ok($locs === $want, 'sitemap urls = pages');

echo "OK $n\n";
