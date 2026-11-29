<?php
// Route these content pages through the CMS theme, blocks and user session.
$geo_page = isset($_GET['page']) && is_string($_GET['page']) ? $_GET['page'] : '';
if (!in_array($geo_page, array('can-tho', 'vinh-long', 'hoi-dap'), true)) {
    http_response_code(404);
    header('X-Robots-Tag: noindex');
    exit;
}
define('DUNGCUYTE_GEO_PAGE', $geo_page);
// The CMS request parser must resolve the shared news theme rather than interpret
// /khu-vuc/ as an installed module. The browser URL and page canonical stay intact.
$geo_base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/.');
$_SERVER['REQUEST_URI'] = $geo_base . '/index.php?language=vi&nv=news&op=main';
$_GET['language'] = 'vi';
$_GET['nv'] = 'news';
$_GET['op'] = 'main';
unset($_POST['nv'], $_POST['op']);
require __DIR__ . '/index.php';
