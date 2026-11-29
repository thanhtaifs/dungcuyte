<?php
if (!defined('NV_MAINFILE') || !defined('DUNGCUYTE_GEO_PAGE')) { http_response_code(404); exit; }
require_once NV_ROOTDIR . '/includes/seo/geo.php';
$business = dungcuyte_business();
$geo_pages = array('can-tho' => 'Thiết bị y tế tại Cần Thơ', 'vinh-long' => 'Thiết bị y tế tại Vĩnh Long', 'hoi-dap' => 'Hỏi đáp mua thiết bị y tế');
$geo_page = DUNGCUYTE_GEO_PAGE;
$base = rtrim($global_config['site_url'], '/');
$path = $geo_page === 'hoi-dap' ? '/hoi-dap/' : '/khu-vuc/' . $geo_page . '/';
$title = $geo_pages[$geo_page] . ' | Huỳnh Gia Alpha';
$description = $geo_page === 'hoi-dap' ? 'Thông tin cửa hàng, cách tra cứu giá, tình trạng hàng, bảo hành và dịch vụ tại Huỳnh Gia Alpha.' : 'Địa chỉ cửa hàng, điện thoại và hướng dẫn tìm thiết bị y tế của Huỳnh Gia Alpha tại ' . ($geo_page === 'can-tho' ? 'Cần Thơ.' : 'Vĩnh Long.');
$home = 0;
$page_title = $geo_pages[$geo_page];
$canonicalUrl = $base . $path;
$client_info['selfurl'] = $canonicalUrl;
$op = $op_file = 'main';
$module_info['layout_funcs']['main'] = 'body';
$array_mod_title = array(array('title' => $page_title, 'link' => $canonicalUrl));
dungcuyte_add_schema(array('@type' => 'WebPage', '@id' => $canonicalUrl, 'url' => $canonicalUrl, 'name' => $title, 'inLanguage' => 'vi', 'publisher' => array('@id' => $base . '/#organization')));
ob_start();
?>
<article class="geo-content">
<h1><?= dungcuyte_seo_escape($geo_pages[$geo_page]) ?></h1>
<?php if ($geo_page !== 'hoi-dap'): ?>
<div class="geo-intro"><p>Công ty TNHH Huỳnh Gia Alpha cung cấp thiết bị y tế, vật tư y tế và dụng cụ hỗ trợ chăm sóc sức khỏe cho cơ sở y tế và gia đình.</p>
<?php if ($geo_page === 'can-tho'): ?>
<p>Tại Cần Thơ, bạn có thể liên hệ cửa hàng Huỳnh Gia 1 trên đường Xuân Thủy hoặc Huỳnh Gia 2 trên đường Nguyễn Văn Cừ nối dài. Khi cần xem trực tiếp một thiết bị, hãy gọi trước và cung cấp model để cửa hàng xác nhận nơi có hàng.</p>
<?php else: ?>
<p>Tại Vĩnh Long, cửa hàng Huỳnh Gia 3 ở 37A Phạm Hùng, Khóm 2, P. Long Châu. Khách cần xe lăn, giường y tế hoặc thiết bị chăm sóc tại nhà có thể gửi tên sản phẩm và yêu cầu sử dụng qua hotline để kiểm tra cấu hình, tồn kho và cách nhận hàng.</p>
<?php endif; ?></div>
<h2>Địa chỉ và liên hệ cửa hàng</h2><?= dungcuyte_branch_html($base, $geo_page) ?>
<h2>Tìm thiết bị theo nhu cầu</h2><p><a href="<?= $base ?>/index.php?language=vi&amp;nv=shops&amp;op=xe-lan">Xe lăn</a> · <a href="<?= $base ?>/index.php?language=vi&amp;nv=shops&amp;op=giuong-y-te">Giường y tế</a> · <a href="<?= $base ?>/index.php?language=vi&amp;nv=shops&amp;op=may-tao-oxy">Máy tạo oxy</a> · <a href="<?= $base ?>/index.php?language=vi&amp;nv=shops&amp;op=may-sieu-am">Máy siêu âm</a></p>
<p>Giá, cấu hình và tình trạng còn hàng phụ thuộc từng model. Cung cấp địa chỉ nhận hàng để được xác nhận chi phí và thời gian giao; liên hệ trước khi đến cửa hàng.</p>
<?php endif; ?>
<h2>Câu hỏi thường gặp</h2><?= dungcuyte_faq_html() ?>
<h2>Thông tin doanh nghiệp và chính sách</h2><p><?= dungcuyte_seo_escape($business['name']) ?> · GPKD: <?= $business['registration'] ?>.</p><p>Trụ sở: <?= dungcuyte_seo_escape($business['address']) ?>.</p>
<p><a href="<?= $base ?>/index.php?language=vi&amp;nv=gioi-thieu&amp;op=Giay-phep-DKKD">Giấy phép đăng ký kinh doanh</a> · <a href="<?= $base ?>/index.php?language=vi&amp;nv=chinh-sach&amp;op=Chinh-sach-bao-hanh">Chính sách bảo hành</a> · <a href="<?= $base ?>/index.php?language=vi&amp;nv=chinh-sach&amp;op=Chinh-sach-doi-tra">Chính sách đổi trả</a></p>
</article>
<?php
$contents = ob_get_clean();
include NV_ROOTDIR . '/includes/header.php';
echo nv_site_theme($contents);
include NV_ROOTDIR . '/includes/footer.php';
exit;
