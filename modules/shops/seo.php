<?php
if (!defined('NV_MAINFILE') && !defined('NV_IS_MOD_SHOPS')) { die('Stop!!!'); }
require_once dirname(__DIR__, 2) . '/includes/seo/catalog.php';

function nv_shops_can_show_price($data_row)
{
    return !empty($data_row['showprice']) && empty($data_row['contact_price']);
}

function nv_shops_schema_text($value)
{
    if (is_array($value)) { $value = implode(', ', array_filter(array_map('nv_shops_schema_text', $value))); }
    // Decode before stripping so encoded HTML does not become markup in descriptions.
    $value = strip_tags(html_entity_decode((string) $value, ENT_QUOTES, 'UTF-8'));
    return trim(preg_replace('/\s+/u', ' ', $value) ?? '');
}

function nv_shops_schema_currency($currency)
{
    $currency = strtoupper(trim((string) $currency));
    $map = array('VNĐ' => 'VND', 'Đ' => 'VND', 'VND' => 'VND', 'USD' => 'USD', 'EUR' => 'EUR');
    return $map[$currency] ?? '';
}

function nv_shops_schema_availability($quantity)
{
    return (float) $quantity > 0 ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock';
}

function nv_shops_valid_gtin($value)
{
    if (!preg_match('/^(?:[0-9]{8}|[0-9]{12,14})$/D', $value)) { return false; }
    $sum = 0;
    $length = strlen($value);
    for ($i = $length - 2, $weight = 3; $i >= 0; $i--, $weight = 4 - $weight) { $sum += (int) $value[$i] * $weight; }
    return ((10 - $sum % 10) % 10) === (int) $value[$length - 1];
}

function nv_shops_build_product_schema($data_content, $price, $variants, $data_unit, $custom_properties, $image_url, $category_title, $product_url)
{
    global $global_config, $pro_config;
    $product_url = dungcuyte_clean_canonical($product_url);
    $schema = array('@context' => 'https://schema.org', '@type' => 'Product', '@id' => $product_url . '#product',
        'name' => nv_shops_schema_text($data_content[NV_LANG_DATA . '_title'] ?? ''), 'url' => $product_url);
    $description = nv_shops_schema_text(!empty($data_content[NV_LANG_DATA . '_hometext']) ? $data_content[NV_LANG_DATA . '_hometext'] : ($data_content[NV_LANG_DATA . '_bodytext'] ?? ''));
    if ($description !== '') { $schema['description'] = $description; }
    $category = nv_shops_schema_text($category_title);
    if ($category !== '') { $schema['category'] = $category; }
    $sku = nv_shops_schema_text($data_content['product_code'] ?? '');
    if ($sku !== '') { $schema['sku'] = $sku; }
    if (filter_var($image_url, FILTER_VALIDATE_URL) && preg_match('#^https?://#i', $image_url)) { $schema['image'] = array($image_url); }
    // Only use attributes actually displayed in the product's custom specifications.
    if (!empty($custom_properties)) {
        $schema['additionalProperty'] = $custom_properties;
        foreach ($custom_properties as $property) {
            $name = mb_strtolower(nv_shops_schema_text($property['name'] ?? ''), 'UTF-8');
            $value = nv_shops_schema_text($property['value'] ?? '');
            if ($value === '') { continue; }
            if (in_array($name, array('brand', 'thương hiệu', 'nhãn hiệu'), true)) { $schema['brand'] = array('@type' => 'Brand', 'name' => $value); }
            if (in_array($name, array('manufacturer', 'nhà sản xuất', 'hãng sản xuất'), true)) { $schema['manufacturer'] = array('@type' => 'Organization', 'name' => $value); }
            if ($name === 'mpn') { $schema['mpn'] = $value; }
            if (in_array($name, array('gtin', 'gtin8', 'gtin12', 'gtin13', 'gtin14', 'ean', 'ean13', 'upc'), true) && nv_shops_valid_gtin($value)) { $schema['gtin' . strlen($value)] = $value; }
        }
    }
    $rating = (float) ($data_content['rating_value'] ?? 0);
    if (!empty($data_content['rating_total']) && $rating >= 1 && $rating <= 5) {
        $schema['aggregateRating'] = array('@type' => 'AggregateRating', 'ratingValue' => $rating, 'reviewCount' => (int) $data_content['rating_total']);
    }
    $currency = nv_shops_schema_currency($price['unit'] ?? '');
    if (empty($pro_config['active_price']) || !nv_shops_can_show_price($data_content) || $currency === '') { return $schema; }
    $seller = array('@id' => rtrim($global_config['site_url'], '/') . '/#organization');
    if (!empty($variants)) {
        $prices = array();
        $stock = 0;
        foreach ($variants as $variant) {
            $amount = (float) ($variant['sale_price_raw'] ?? 0);
            if ($amount <= 0 || !is_finite($amount)) { continue; }
            $prices[] = $amount;
            // Quantity tiers do not represent inventory.
            $stock += strpos((string) ($variant['id'] ?? ''), 'typeprice_') === 0 ? (float) ($data_content['product_number'] ?? 0) : (float) ($variant['stock'] ?? 0);
        }
        if ($prices) {
            $schema['offers'] = array('@type' => 'AggregateOffer', 'url' => $product_url, 'priceCurrency' => $currency,
                'lowPrice' => min($prices), 'highPrice' => max($prices), 'offerCount' => count($prices),
                'availability' => nv_shops_schema_availability($stock), 'seller' => $seller);
        }
    } elseif (isset($price['sale']) && (float) $price['sale'] > 0 && is_finite((float) $price['sale'])) {
        $schema['offers'] = array('@type' => 'Offer', 'url' => $product_url, 'priceCurrency' => $currency,
            'price' => (float) $price['sale'], 'availability' => nv_shops_schema_availability($data_content['product_number'] ?? 0), 'seller' => $seller);
    }
    return $schema;
}
