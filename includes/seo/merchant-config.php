<?php
if (!defined('NV_MAINFILE') && !defined('DUNGCUYTE_SEO')) { http_response_code(404); exit; }
return array(
    // Activate after reviewing eligibility, identifiers, shipping and returns in Merchant Center.
    'enabled' => false,
    // Product IDs explicitly reviewed for Shopping eligibility; e.g. 123 => array('condition' => 'new').
    // Only single-price products are currently exported; variants need their own landing URLs.
    'products' => array()
);
