<?php
if (!defined('NV_MAINFILE') && !defined('DUNGCUYTE_SEO')) { http_response_code(404); exit; }

function dungcuyte_business()
{
    static $business;
    if ($business === null) { $business = require __DIR__ . '/business.php'; }
    return $business;
}

function dungcuyte_seo_escape($text)
{
    return htmlspecialchars((string) $text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function dungcuyte_schema_json($schema)
{
    return json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE);
}

function dungcuyte_business_schema($base, $logo = '')
{
    $business = dungcuyte_business();
    $base = rtrim($base, '/');
    $organization = array(
        '@type' => 'Organization', '@id' => $base . '/#organization',
        'name' => $business['name'], 'legalName' => $business['name'], 'url' => $base . '/',
        'identifier' => $business['registration'], 'email' => $business['email'], 'telephone' => $business['phone'],
        'address' => array('@type' => 'PostalAddress', 'streetAddress' => $business['address'], 'addressLocality' => 'Cần Thơ', 'addressCountry' => 'VN'),
        'contactPoint' => array('@type' => 'ContactPoint', 'telephone' => $business['phone'], 'contactType' => 'customer service', 'availableLanguage' => 'vi')
    );
    if ($logo !== '') { $organization['logo'] = $logo; }
    $nodes = array($organization);
    foreach ($business['branches'] as $branch) {
        $node = array(
            '@type' => array('LocalBusiness', 'Store'), '@id' => $base . '/#' . $branch['id'],
            'name' => $branch['name'], 'url' => $base . '/khu-vuc/' . $branch['region'] . '/#' . $branch['id'],
            'parentOrganization' => array('@id' => $base . '/#organization'),
            'telephone' => $branch['phone'], 'email' => $business['email'], 'hasMap' => $branch['map'],
            'address' => array('@type' => 'PostalAddress', 'streetAddress' => $branch['street'], 'addressLocality' => $branch['city'], 'addressCountry' => 'VN'),
            'contactPoint' => array('@type' => 'ContactPoint', 'telephone' => $business['phone'], 'contactType' => 'customer service')
        );
        if ($logo !== '') { $node['image'] = $logo; }
        $nodes[] = $node;
    }
    return array('@context' => 'https://schema.org', '@graph' => $nodes);
}

function dungcuyte_branch_html($base, $region = '')
{
    $html = '<div class="geo-branches">';
    $business = dungcuyte_business();
    foreach ($business['branches'] as $branch) {
        if ($region !== '' && $branch['region'] !== $region) { continue; }
        $html .= '<article class="geo-branch" id="' . $branch['id'] . '"><h3>' . dungcuyte_seo_escape($branch['name']) . '</h3>'
            . '<p>' . dungcuyte_seo_escape($branch['street'] . ', ' . $branch['city']) . '</p>'
            . '<p>Điện thoại cửa hàng: <a href="tel:' . $branch['phone'] . '">' . $branch['phone_display'] . '</a></p>'
            . '<p>Hotline chung: <a href="tel:' . $business['phone'] . '">' . $business['phone_display'] . '</a></p>'
            . '<a href="' . dungcuyte_seo_escape($branch['map']) . '" target="_blank" rel="noopener noreferrer">Xem bản đồ ' . dungcuyte_seo_escape($branch['name']) . '</a></article>';
    }
    return $html . '</div>';
}

function dungcuyte_faq_html($limit = 0)
{
    $business = dungcuyte_business();
    $items = $limit > 0 ? array_slice($business['faq'], 0, $limit) : $business['faq'];
    $html = '<div class="geo-faq">';
    foreach ($items as $item) {
        $html .= '<details><summary>' . dungcuyte_seo_escape($item['question']) . '</summary><p>' . dungcuyte_seo_escape($item['answer']) . '</p></details>';
    }
    return $html . '</div>';
}

function dungcuyte_clean_canonical($url)
{
    $url = html_entity_decode($url, ENT_QUOTES, 'UTF-8');
    $parts = parse_url($url);
    if ($parts === false) { return ''; }
    if (isset($parts['host']) && in_array(strtolower($parts['host']), array('dungcuytecantho.com', 'www.dungcuytecantho.com'), true)) {
        $parts['host'] = 'dungcuytecantho.com';
        $parts['scheme'] = 'https';
        unset($parts['port']);
    }
    $query = array();
    if (!empty($parts['query'])) {
        parse_str($parts['query'], $query);
        foreach (array_keys($query) as $key) {
            if (preg_match('/^(utm_|gclid$|dclid$|fbclid$|msclkid$|srsltid$|_gl$)/i', $key)) { unset($query[$key]); }
        }
    }
    $base = isset($parts['host']) ? ($parts['scheme'] ?? 'https') . '://' . $parts['host'] . (isset($parts['port']) ? ':' . $parts['port'] : '') : '';
    return $base . ($parts['path'] ?? '/') . ($query ? '?' . http_build_query($query, '', '&', PHP_QUERY_RFC3986) : '');
}

function dungcuyte_robots_policy($module, $operation)
{
    if (in_array($module, array('users', 'seek', 'search'), true)
        || ($module === 'shops' && in_array($operation, array('cart', 'payment', 'order', 'history', 'wishlist', 'compare', 'setcart', 'remove', 'orderprint'), true))) {
        return 'noindex,follow';
    }
    return 'index,follow,max-snippet:-1,max-image-preview:large,max-video-preview:-1';
}
