<?php
if (!defined('NV_IS_MOD_SHOPS')) { die('Stop!!!'); }
// Legacy product sitemap now discovers every paginated product shard.
header('Location: ' . NV_BASE_SITEURL . 'sitemap.php', true, 301);
exit;
