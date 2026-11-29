<?php
if (!defined('DUNGCUYTE_SEO')) { http_response_code(404); exit; }
require_once __DIR__ . '/geo.php';

function dungcuyte_indexnow_payload($urls, $key)
{
    if (!preg_match('/^[a-zA-Z0-9-]{8,128}$/D', $key)) { throw new InvalidArgumentException('Invalid IndexNow key'); }
    $business = dungcuyte_business();
    $host = parse_url($business['url'], PHP_URL_HOST);
    $clean = array();
    foreach ($urls as $url) {
        $url = trim($url);
        if ($url === '') { continue; }
        $parts = parse_url($url);
        if (!filter_var($url, FILTER_VALIDATE_URL) || ($parts['scheme'] ?? '') !== 'https' || ($parts['host'] ?? '') !== $host
            || isset($parts['user']) || isset($parts['pass']) || isset($parts['port']) || isset($parts['fragment'])) {
            throw new InvalidArgumentException('Only HTTPS URLs on the canonical website are allowed');
        }
        $path = rawurldecode($parts['path'] ?? '/');
        if (preg_match('#(?:^|/)(?:admin|data|cache|logs|includes|sess|tools|tests|tmp|install|users|cart|payment)(?:/|$)|(?:^|/)\.|(?:config|mainfile)\.php#i', $path)) { throw new InvalidArgumentException('Private or internal URL rejected'); }
        parse_str($parts['query'] ?? '', $query);
        if (in_array($query['nv'] ?? '', array('users', 'seek', 'search'), true) || in_array($query['op'] ?? '', array('cart', 'payment', 'order', 'setcart', 'history'), true)) { throw new InvalidArgumentException('Non-indexable URL rejected'); }
        $clean[dungcuyte_clean_canonical($url)] = true;
    }
    if (!$clean || count($clean) > 10000) { throw new InvalidArgumentException('Supply between 1 and 10000 public URLs'); }
    return array('host' => $host, 'key' => $key, 'keyLocation' => $business['url'] . '/' . $key . '.txt', 'urlList' => array_keys($clean));
}
