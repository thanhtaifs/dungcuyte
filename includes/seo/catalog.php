<?php
if (!defined('NV_MAINFILE')) { http_response_code(404); exit; }
require_once __DIR__ . '/geo.php';

function dungcuyte_catalog_url($module, $category, $alias)
{
    global $global_config;
    $url = NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&' . NV_NAME_VARIABLE . '=' . rawurlencode($module)
        . '&' . NV_OP_VARIABLE . '=' . $category . '/' . $alias . $global_config['rewrite_exturl'];
    $url = html_entity_decode(nv_url_rewrite($url, true), ENT_QUOTES, 'UTF-8');
    if (strpos($url, '://') === false) {
        // NV_BASE_SITEURL already contains any installation subdirectory.
        $origin = parse_url($global_config['site_url']);
        $url = ($origin['scheme'] ?? 'https') . '://' . $origin['host'] . (isset($origin['port']) ? ':' . $origin['port'] : '') . '/' . ltrim($url, '/');
    }
    return dungcuyte_clean_canonical($url);
}

function dungcuyte_public_shop($mods)
{
    foreach ($mods as $name => $mod) {
        if ($mod['module_file'] === 'shops' && (string) $mod['groups_view'] === '6') { return array($name, $mod); }
    }
    return array(null, null);
}

function dungcuyte_sitemap_xml($entries, $index = false)
{
    $root = $index ? 'sitemapindex' : 'urlset';
    $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n<" . $root . ' xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
    foreach ($entries as $entry) {
        $tag = $index ? 'sitemap' : 'url';
        $xml .= '<' . $tag . '><loc>' . htmlspecialchars($entry['url'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . '</loc>';
        if (!empty($entry['modified']) && $entry['modified'] <= time()) { $xml .= '<lastmod>' . gmdate('c', $entry['modified']) . '</lastmod>'; }
        $xml .= '</' . $tag . '>';
    }
    return $xml . '</' . $root . '>';
}
