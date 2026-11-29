<?php
// Live sitemap index and paginated product URLs; no public writes to static files.
define('NV_SYSTEM', true);
require __DIR__ . '/mainfile.php';
require_once __DIR__ . '/includes/seo/catalog.php';
$site_mods = nv_site_mods();
list($shop_name, $shop) = dungcuyte_public_shop($site_mods);
$base = rtrim($global_config['site_url'], '/');
$part = isset($_GET['part']) && is_string($_GET['part']) ? $_GET['part'] : 'index';
$page = isset($_GET['page']) && is_scalar($_GET['page']) ? max(1, (int) $_GET['page']) : 1;
$entries = array();
try {
    if ($part === 'home') {
        foreach (array('/', '/khu-vuc/can-tho/', '/khu-vuc/vinh-long/', '/hoi-dap/') as $path) { $entries[] = array('url' => $base . $path); }
    } elseif ($part === 'shops' && $shop) {
        $table = $db_config['prefix'] . '_' . $shop['module_data'];
        $lang = NV_LANG_DATA;
        $sql = 'SELECT r.' . $lang . '_alias AS alias, c.' . $lang . '_alias AS category, r.edittime, r.publtime FROM ' . $table . '_rows r INNER JOIN ' . $table . '_catalogs c ON c.catid=r.listcatid WHERE r.status=1 AND r.publtime<=' . NV_CURRENTTIME . ' AND (r.exptime=0 OR r.exptime>' . NV_CURRENTTIME . ') AND c.groups_view=' . $db->quote('6') . ' ORDER BY r.id LIMIT 1000 OFFSET ' . (($page - 1) * 1000);
        $result = $db->query($sql);
        while ($row = $result->fetch()) {
            $entries[] = array('url' => dungcuyte_catalog_url($shop_name, $row['category'], $row['alias']), 'modified' => max((int) $row['edittime'], (int) $row['publtime']));
        }
    } elseif ($part === 'index') {
        $entries[] = array('url' => $base . '/sitemap.php?part=home');
        if ($shop) {
            $table = $db_config['prefix'] . '_' . $shop['module_data'];
            $count = (int) $db->query('SELECT COUNT(*) FROM ' . $table . '_rows r INNER JOIN ' . $table . '_catalogs c ON c.catid=r.listcatid WHERE r.status=1 AND r.publtime<=' . NV_CURRENTTIME . ' AND (r.exptime=0 OR r.exptime>' . NV_CURRENTTIME . ') AND c.groups_view=' . $db->quote('6'))->fetchColumn();
            for ($i = 1; $i <= max(1, (int) ceil($count / 1000)); $i++) { $entries[] = array('url' => $base . '/sitemap.php?part=shops&page=' . $i); }
        }
        foreach ($site_mods as $name => $mod) {
            if ($mod['module_file'] !== 'shops' && $mod['module_file'] !== 'sitemap' && (string) $mod['groups_view'] === '6' && isset($mod['funcs']['sitemap'])) {
                $entries[] = array('url' => $base . '/index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&' . NV_NAME_VARIABLE . '=' . $name . '&' . NV_OP_VARIABLE . '=sitemap');
            }
        }
    } else { http_response_code(404); exit; }
    header('Content-Type: application/xml; charset=utf-8');
    header('X-Content-Type-Options: nosniff');
    echo dungcuyte_sitemap_xml($entries, $part === 'index');
} catch (Throwable $e) {
    error_log('SEO sitemap generation failed: ' . get_class($e));
    http_response_code(503);
    header('Retry-After: 3600');
}
