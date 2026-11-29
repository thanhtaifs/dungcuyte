<?php
define('NV_SYSTEM', true);
define('DUNGCUYTE_SEO', true);
$merchant_config = require __DIR__ . '/includes/seo/merchant-config.php';
header('X-Robots-Tag: noindex');
if (empty($merchant_config['enabled']) || empty($merchant_config['products'])) {
    http_response_code(503);
    header('Retry-After: 86400');
    header('Content-Type: text/plain; charset=utf-8');
    exit('Nguồn sản phẩm đang chờ cấu hình và kiểm tra dữ liệu.');
}
require __DIR__ . '/mainfile.php';
require_once __DIR__ . '/includes/seo/catalog.php';
$site_mods = nv_site_mods();
list($module_name, $module_info) = dungcuyte_public_shop($site_mods);
if (!$module_info || empty($module_config[$module_name]['active_price']) || empty($module_config[$module_name]['active_order'])) { http_response_code(503); exit; }
$module_file = $module_info['module_file'];
$module_data = $module_info['module_data'];
$module_upload = $module_info['module_upload'];
require_once __DIR__ . '/modules/shops/global.functions.php';
require_once __DIR__ . '/modules/shops/site.functions.php';
require_once __DIR__ . '/modules/shops/seo.php';
try {
    $ids = array_values(array_filter(array_map('intval', array_keys($merchant_config['products'])), function ($id) { return $id > 0; }));
    if (!$ids) { throw new RuntimeException('No reviewed products'); }
    $table = $db_config['prefix'] . '_' . $module_data;
    $result = $db->query('SELECT r.*, c.' . NV_LANG_DATA . '_alias AS category_alias FROM ' . $table . '_rows r INNER JOIN ' . $table . '_catalogs c ON c.catid=r.listcatid WHERE r.id IN (' . implode(',', $ids) . ') AND r.status=1 AND r.publtime<=' . NV_CURRENTTIME . ' AND (r.exptime=0 OR r.exptime>' . NV_CURRENTTIME . ') AND c.groups_view=' . $db->quote('6') . ' AND c.typeprice<>2 ORDER BY r.id');
    $items = array();
    while ($row = $result->fetch()) {
        $settings = $merchant_config['products'][(int) $row['id']];
        if (!nv_shops_can_show_price($row) || !in_array($settings['condition'] ?? '', array('new', 'used', 'refurbished'), true)) { continue; }
        // Parent prices cannot be submitted as if they were a single buyable variant.
        try {
            if ((int) $db->query('SELECT COUNT(*) FROM ' . $table . '_product_variants WHERE status=1 AND product_id=' . (int) $row['id'])->fetchColumn() > 0) { continue; }
        } catch (PDOException $e) {
            // Old installations may not have variants. Other failures must not produce stale data.
            if ((string) $e->getCode() !== '42S02') { throw $e; }
        }
        $price = nv_get_price((int) $row['id'], $pro_config['money_unit']);
        $currency = nv_shops_schema_currency($price['unit'] ?? '');
        if ($currency !== 'VND' || (float) ($price['sale'] ?? 0) <= 0) { continue; }
        $image = $row['homeimgfile'];
        if ((int) $row['homeimgthumb'] !== 3) {
            if ($image === '' || !is_file(NV_ROOTDIR . '/' . NV_UPLOADS_DIR . '/' . $module_upload . '/' . $image)) { continue; }
            $image = rtrim($global_config['site_url'], '/') . '/' . NV_UPLOADS_DIR . '/' . $module_upload . '/' . ltrim($image, '/');
        }
        if (!filter_var($image, FILTER_VALIDATE_URL) || !preg_match('#^https?://#i', $image)) { continue; }
        $title = nv_shops_schema_text($row[NV_LANG_DATA . '_title']);
        $description = nv_shops_schema_text($row[NV_LANG_DATA . '_hometext'] ?: $row[NV_LANG_DATA . '_bodytext']);
        if ($title === '' || $description === '') { continue; }
        $items[] = array('id' => 'hga-' . (int) $row['id'], 'title' => mb_substr($title, 0, 150, 'UTF-8'), 'description' => mb_substr($description, 0, 5000, 'UTF-8'),
            'link' => dungcuyte_catalog_url($module_name, $row['category_alias'], $row[NV_LANG_DATA . '_alias']), 'image_link' => $image,
            'availability' => (float) $row['product_number'] > 0 ? 'in_stock' : 'out_of_stock',
            'price' => number_format((float) $price['sale'], 0, '.', '') . ' VND', 'condition' => $settings['condition']);
    }
    if (!$items) { throw new RuntimeException('No eligible products'); }
    $xml = '<?xml version="1.0" encoding="UTF-8"?><rss version="2.0" xmlns:g="http://base.google.com/ns/1.0"><channel><title>Huỳnh Gia Alpha</title><link>https://dungcuytecantho.com/</link><description>Thiết bị y tế</description>';
    foreach ($items as $item) {
        $xml .= '<item>';
        foreach ($item as $key => $value) { $xml .= '<g:' . $key . '>' . htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8') . '</g:' . $key . '>'; }
        $xml .= '</item>';
    }
    $xml .= '</channel></rss>';
    header('Content-Type: application/xml; charset=utf-8');
    echo $xml;
} catch (Throwable $e) {
    error_log('Merchant feed generation failed: ' . get_class($e));
    http_response_code(503);
    header('Retry-After: 3600');
}
