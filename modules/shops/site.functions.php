<?php

/**
 * @Project NUKEVIET 4.x
 * @Author VINADES.,JSC (contact@vinades.vn)
 * @Copyright (C) 2014 VINADES.,JSC. All rights reserved
 * @License GNU/GPL version 2 or any later version
 * @Createdate Sun, 04 May 2014 12:41:32 GMT
 */

if( !defined( 'NV_MAINFILE' ) )	die( 'Stop!!!' );
//error_log('=== site.functions.php shop loaded OK ===');
// Categories
$sql = 'SELECT catid, parentid, lev, ' . NV_LANG_DATA . '_title AS title, ' . NV_LANG_DATA . '_alias AS alias, viewcat, numsubcat, subcatid, newday, typeprice, form, group_price, viewdescriptionhtml, numlinks, ' . NV_LANG_DATA . '_description AS description, ' . NV_LANG_DATA . '_descriptionhtml AS descriptionhtml, inhome, ' . NV_LANG_DATA . '_keywords AS keywords, groups_view, cat_allow_point, cat_number_point, cat_number_product, total_products, image FROM ' . $db_config['prefix'] . '_' . $module_data . '_catalogs ORDER BY sort ASC';
$global_array_shops_cat = nv_db_cache( $sql, 'catid', $module_name );

// Groups
$sql = 'SELECT groupid, parentid, lev, ' . NV_LANG_DATA . '_title AS title, ' . NV_LANG_DATA . '_alias AS alias, viewgroup, numsubgroup, subgroupid, ' . NV_LANG_DATA . '_description AS description, inhome, indetail, in_order, ' . NV_LANG_DATA . '_keywords AS keywords, numpro, image, is_require FROM ' . $db_config['prefix'] . '_' . $module_data . '_group ORDER BY sort ASC';
$global_array_group = nv_db_cache( $sql, 'groupid', $module_name );

// Lay ty gia ngoai te
$sql = 'SELECT code, currency, exchange, round, number_format FROM ' . $db_config['prefix'] . '_' . $module_data . '_money_' . NV_LANG_DATA;
$cache_file = NV_LANG_DATA . '_' . md5( $sql ) . '_' . NV_CACHE_PREFIX . '.cache';
if( ($cache = nv_get_cache( $module_name, $cache_file )) != false )
{
	$money_config = unserialize( $cache );
}
else
{
	$money_config = array();
	$result = $db->query( $sql );
	while( $row = $result->fetch() )
	{
		$money_config[$row['code']] = array(
			'code' => $row['code'],
			'currency' => $row['currency'],
			'exchange' => $row['exchange'],
			'round' => $row['round'],
			'number_format' => $row['number_format'],
			'decimals' => $row['round'] > 1 ? $row['round'] : strlen( $row['round'] ) - 2,
			'is_config' => ($row['code'] == $pro_config['money_unit']) ? 1 : 0
		);
	}
	$result->closeCursor();

	$cache = serialize( $money_config );
	nv_set_cache( $module_name, $cache_file, $cache );
}


// Lay don vi khoi luong
$sql = 'SELECT code, title, exchange, round FROM ' . $db_config['prefix'] . '_' . $module_data . '_weight_' . NV_LANG_DATA;

$cache_file = NV_LANG_DATA . '_' . md5( $sql ) . '_' . NV_CACHE_PREFIX . '.cache';
if( ($cache = nv_get_cache( $module_name, $cache_file )) != false )
{
	$weight_config = unserialize( $cache );
}
else
{
	$weight_config = array();
	$result = $db->query( $sql );
	while( $row = $result->fetch() )
	{
		$weight_config[$row['code']] = array(
			'code' => $row['code'],
			'title' => $row['title'],
			'exchange' => $row['exchange'],
			'round' => $row['round'],
			'decimals' => $row['round'] > 1 ? $row['round'] : strlen( $row['round'] ) - 2,
			'is_config' => ($row['code'] == $pro_config['weight_unit']) ? 1 : 0
		);
	}
	$result->closeCursor();

	$cache = serialize( $weight_config );
	nv_set_cache( $module_name, $cache_file, $cache );
}

// Lay dia diem
$sql = 'SELECT * FROM ' . $db_config['prefix'] . '_' . $module_data . '_location ORDER BY sort ASC';
$array_location = nv_db_cache( $sql, 'id', $module_name );

// Lay nha van chuyen
$sql = 'SELECT * FROM ' . $db_config['prefix'] . '_' . $module_data . '_carrier WHERE status = 1 ORDER BY weight ASC';
$array_carrier = nv_db_cache( $sql, 'id', $module_name );

// Lay cua hang
$sql = 'SELECT * FROM ' . $db_config['prefix'] . '_' . $module_data . '_shops WHERE status = 1 ORDER BY weight ASC';
$array_shops = nv_db_cache( $sql, 'id', $module_name );

// Lay Giam Gia
$sql = 'SELECT did, title, begin_time, end_time, config FROM ' . $db_config['prefix'] . '_' . $module_data . '_discounts';
$cache_file = NV_LANG_DATA . '_' . md5( $sql ) . '_' . NV_CACHE_PREFIX . '.cache';
if( ($cache = nv_get_cache( $module_name, $cache_file )) != false )
{
	$discounts_config = unserialize( $cache );
}
else
{
	$discounts_config = array();
	$result = $db->query( $sql );
	while( $row = $result->fetch() )
	{
		$discounts_config[$row['did']] = array(
			'title' => $row['title'],
			'begin_time' => $row['begin_time'],
			'end_time' => $row['end_time'],
			'config' => unserialize( $row['config'] )
		);
	}
	$result->closeCursor();

	$cache = serialize( $discounts_config );
	nv_set_cache( $module_name, $cache_file, $cache );
}

/**
 * nv_get_price()
 *
 * @param mixed $pro_id
 * @param mixed $currency_convert
 * @param mixed $number
 * @param mixed $per_pro
 * @return
 */
function nv_get_price( $pro_id, $currency_convert, $number = 1, $per_pro = false, $module = '' )
{
	global $db, $db_config, $site_mods, $module_data, $global_array_shops_cat, $pro_config, $money_config, $discounts_config, $lang_module;

	$return = array();
	$return['shipping_note'] = '';
	$discount_percent = 0;
	$discount_unit = '';
	$discount = 0;

	$module_data = !empty( $module ) ? $site_mods[$module]['module_data'] : $module_data;
	$product = $db->query( 'SELECT listcatid, product_price, money_unit, price_config, discount_id, contact_price FROM ' . $db_config['prefix'] . '_' . $module_data . '_rows WHERE id = ' . $pro_id )->fetch();
	
	// Kiểm tra sản phẩm có tồn tại không
	if( empty( $product ) )
	{
		$return['price'] = 0;
		$return['discount'] = 0;
		$return['discount_format'] = '0';
		$return['discount_percent'] = 0;
		$return['discount_unit'] = '';
		$return['sale'] = 0;
		$return['unit'] = $currency_convert;
		$return['price_format'] = 'N/A';
		$return['sale_format'] = 'N/A';
		return $return;
	}
	
	$price = $product['product_price'];

	// Prefer the lowest available variant price; retain unavailable prices when all variants are below 100.
	try {
		$variant_price = $db->query( 'SELECT COALESCE(MIN(CASE WHEN price >= 100 THEN price END), MIN(price)) as min_price FROM ' . $db_config['prefix'] . '_' . $module_data . '_product_variants WHERE product_id = ' . $pro_id . ' AND status = 1' )->fetchColumn();
		if( $variant_price !== false && $variant_price !== null )
		{
			$price = $variant_price;
		}
	} catch( Exception $e ) {
		// Table may not exist, use default price
	}

	if( !$per_pro )
	{
		$price = $price * $number;
	}

	$decimals = nv_get_decimals( $currency_convert );

	if( $global_array_shops_cat[$product['listcatid']]['typeprice'] == 2 )
	{
		$_price_config = unserialize( $product['price_config'] );
		if( !empty( $_price_config ) )
		{
			foreach( $_price_config as $_p )
			{
				if( $number <= $_p['number_to'] )
				{
					$price = $_p['price'] * ( !$per_pro ? $number : 1 );
					break;
				}
			}
		}
		
		// Áp dụng discount cho sản phẩm có nhiều giá
		if( isset( $discounts_config[$product['discount_id']] ) )
		{
			$_config = $discounts_config[$product['discount_id']];
			if( $_config['begin_time'] < NV_CURRENTTIME and ($_config['end_time'] > NV_CURRENTTIME or empty( $_config['end_time'] )) )
			{
				if( !empty($_config['config']) )
				{
					foreach( $_config['config'] as $_d )
					{
						if( $_d['discount_from'] <= $number and $_d['discount_to'] >= $number )
						{
							$discount_percent = $_d['discount_number'];
							if( $_d['discount_unit'] == 'p' )
							{
								$discount_unit = '%';
								$discount = ($price * ($discount_percent / 100));
							}
							else
							{
								$discount_unit = ' ' . $pro_config['money_unit'];
								$discount = $discount_percent * $number;
							}
							break;
						}
					}
				}
			}
		}
	}
	elseif( $global_array_shops_cat[$product['listcatid']]['typeprice'] == 1 )
	{
		$debug_log = "PRO_ID: {$pro_id} | DISCOUNT_ID: {$product['discount_id']} | Number: {$number} | ";
		
		if( isset( $discounts_config[$product['discount_id']] ) )
		{
			$_config = $discounts_config[$product['discount_id']];
			$debug_log .= "Found in config | Begin: {$_config['begin_time']} | End: {$_config['end_time']} | Now: " . NV_CURRENTTIME . " | ";
			
			if( $_config['begin_time'] < NV_CURRENTTIME and ($_config['end_time'] > NV_CURRENTTIME or empty( $_config['end_time'] )) )
			{
				$debug_log .= "Date OK | ";
				
				// Check if config array has tiers
				if( empty($_config['config']) )
				{
					$debug_log .= "ERROR: No tiers configured in discount group! ";
				}
				else
				{
					$debug_log .= "Tiers count: " . count($_config['config']) . " | ";
					foreach( $_config['config'] as $_d )
					{
						$debug_log .= "Tier[{$_d['discount_from']}-{$_d['discount_to']}:{$_d['discount_number']}{$_d['discount_unit']}] ";
						if( $_d['discount_from'] <= $number and $_d['discount_to'] >= $number )
						{
							$discount_percent = $_d['discount_number'];
							if( $_d['discount_unit'] == 'p' )
							{
								$discount_unit = '%';
								$discount = ($price * ($discount_percent / 100));
							}
							else
							{
								$discount_unit = ' ' . $pro_config['money_unit'];
								$discount = $discount_percent * $number;
							}
							$debug_log .= "MATCHED[{$_d['discount_number']}{$_d['discount_unit']}]! ";
							break;
						}
					}
				}
			}
			else
			{
				$debug_log .= "Date check FAILED (Begin: {$_config['begin_time']} must be < " . NV_CURRENTTIME . ", End: {$_config['end_time']} must be > " . NV_CURRENTTIME . " or empty) | ";
			}
		}
		else
		{
			$debug_log .= "NOT FOUND in config | ";
		}
		
		#$debug_log .= "FINAL: {$discount_percent}{$discount_unit}\n";
		#file_put_contents(NV_ROOTDIR . '/discount_debug_detailed.log', $debug_log, FILE_APPEND);
	}

	$price = nv_currency_conversion($price, $product['money_unit'], $currency_convert );

	// Cấu trúc lại logic giá: product_price giờ là "giá gốc", không phải "giá bán thực"
	$price_original = $price; // Giá gốc (product_price được nhập)
	$price_sale = $price; // Mặc định giá bán = giá gốc
	
	// Áp dụng discount nếu có
	if( $discount_percent > 0 )
	{
		if( $discount_unit == '%' )
		{
			// Tính giá bán: price_sale = price_original * (1 - percent/100)
			$price_sale = $price_original * (1 - ($discount_percent / 100));
			$discount = $price_original - $price_sale; // Số tiền giảm
		}
		else
		{
			// Với đơn vị tiền tệ cố định: giảm = discount_number, giá bán = giá gốc - giảm
			$price_sale = $price_original - $discount;
		}
	}

	$return['price'] = $price_original; // Giá gốc (cũ) - hiển thị với gạch chéo
	$return['discount'] = $discount;// Số tiền giảm giá sản phẩm chưa format
	$return['discount_format'] = nv_number_format( $discount, $decimals ); // Số tiền giảm giá sản phẩm đã format
	$return['discount_percent'] = $discount_unit == '%' ? $discount_percent : nv_number_format( $discount_percent, $decimals );// Giảm giá theo phần trăm
	$return['discount_unit'] = $discount_unit;// Đơn vị giảm giá
	$return['sale'] = $price_sale;// Giá bán thực tế của sản phẩm	
	$return['unit'] = nv_shops_get_display_money_unit( $currency_convert );

	// Kiểm tra xem có giá hay không (nếu giá = 0 là "Liên hệ")
	if( !empty( $product['contact_price'] ) )
	{
		$return['price'] = 0;
		$return['discount'] = 0;
		$return['discount_format'] = '0';
		$return['discount_percent'] = 0;
		$return['discount_unit'] = '';
		$return['sale'] = 0;
		$return['unit'] = '';
		$return['price_format'] = $lang_module['price_contact'] ?? 0;
		$return['sale_format'] = $lang_module['price_contact'] ?? 0;
	}
	elseif( $price_original > 0 )
	{
		$return['shipping_note'] = 'Giá chưa bao gồm phí vận chuyển';
		$return['price_format'] = nv_number_format( $price_original, $decimals ); // Giá gốc đã format
		$return['sale_format'] = nv_number_format( $return['sale'], $decimals );// Giá bán thực tế của sản phẩm đã format	
	}	
	else
	{
		$return['unit'] = '';
		$return['price_format'] = 'Liên hệ';
		$return['sale_format'] = 'Liên hệ';
	
	}
	//file_put_contents(NV_ROOTDIR . '/menu_debug.log', "status_sale :" .$return['status_sale'] . " " . $price . "\n", FILE_APPEND);
	

	return $return;
}

/**
 * nv_shops_get_coupon_info()
 *
 * @param string $coupon_code
 * @return array
 */
function nv_shops_get_coupon_info( $coupon_code )
{
	global $db, $db_config, $module_data;

	$coupon_code = trim( $coupon_code );
	if( empty( $coupon_code ) )
	{
		return array();
	}

	$result = $db->query( 'SELECT * FROM ' . $db_config['prefix'] . '_' . $module_data . '_coupons WHERE code = ' . $db->quote( $coupon_code ) );
	$coupon = $result->fetch();

	if( empty( $coupon ) )
	{
		return array();
	}

	$coupon['product'] = array();
	$result = $db->query( 'SELECT pid FROM ' . $db_config['prefix'] . '_' . $module_data . '_coupons_product WHERE cid = ' . intval( $coupon['id'] ) );
	while( list( $pid ) = $result->fetch( 3 ) )
	{
		$coupon['product'][] = intval( $pid );
	}

	return $coupon;
}

/**
 * nv_shops_get_coupon_discount()
 *
 * @param array $coupon
 * @param float $order_total
 * @param float $eligible_total
 * @return array
 */
function nv_shops_get_coupon_discount( $coupon, $order_total, $eligible_total = 0 )
{
	$order_total = ( double )$order_total;
	$eligible_total = ( double )$eligible_total;
	$has_product_limit = !empty( $coupon['product'] );
	$discount_amount = 0;
	$is_valid = false;

	if( empty( $coupon ) or $order_total <= 0 )
	{
		return array(
			'is_valid' => false,
			'discount_amount' => 0,
			'eligible_total' => $eligible_total,
			'final_total' => max( 0, $order_total )
		);
	}

	if( isset( $coupon['status'] ) and intval( $coupon['status'] ) !== 1 )
	{
		return array(
			'is_valid' => false,
			'discount_amount' => 0,
			'eligible_total' => $eligible_total,
			'final_total' => max( 0, $order_total )
		);
	}

	$is_valid = ( empty( $coupon['total_amount'] ) or $order_total >= $coupon['total_amount'] );
	$is_valid = $is_valid and NV_CURRENTTIME >= intval( $coupon['date_start'] );
	$is_valid = $is_valid and ( empty( $coupon['uses_per_coupon'] ) or intval( $coupon['uses_per_coupon_count'] ) < intval( $coupon['uses_per_coupon'] ) );
	$is_valid = $is_valid and ( empty( $coupon['date_end'] ) or NV_CURRENTTIME < intval( $coupon['date_end'] ) );

	$discount_base = !empty( $coupon['product'] ) ? $eligible_total : $order_total;
	if( $has_product_limit and $eligible_total <= 0 )
	{
		$is_valid = false;
	}

	if( $is_valid and $discount_base > 0 )
	{
		if( $coupon['type'] == 'p' )
		{
			$discount_amount = ( $discount_base * ( double )$coupon['discount'] ) / 100;
		}
		else
		{
			$discount_amount = min( $discount_base, ( double )$coupon['discount'] );
		}
	}

	$discount_amount = min( $order_total, max( 0, $discount_amount ) );

	return array(
		'is_valid' => $is_valid,
		'discount_amount' => $discount_amount,
		'eligible_total' => $discount_base,
		'final_total' => max( 0, $order_total - $discount_amount )
	);
}

/**
 * nv_currency_conversion()
 *
 * @param mixed $price
 * @param mixed $currency_curent
 * @param mixed $currency_convert
 * @return
 */
function nv_currency_conversion( $price, $currency_curent, $currency_convert )
{
	global $pro_config, $money_config, $discounts_config;

	if( $currency_curent == $pro_config['money_unit'] )
	{
		$price = $price / $money_config[$currency_convert]['exchange'];
	}
	elseif( $currency_convert == $pro_config['money_unit'] )
	{
		$price = $price * $money_config[$currency_curent]['exchange'];
	}

	return $price;
}

/**
 * nv_number_format()
 *
 * @param mixed $number
 * @param integer $decimals
 * @return
 */

function nv_number_format( $number, $decimals = 0 )
{
	global $money_config, $pro_config;

	$number_format = explode( '||', $money_config[$pro_config['money_unit']]['number_format'] );
	$str = number_format( $number, $decimals, $number_format[0], $number_format[1] );

	return $str;
}

/**
 * nv_get_decimals()
 *
 * @param mixed $currency_convert
 * @return
 */

function nv_get_decimals( $currency_convert )
{
	global $money_config;

	$r = $money_config[$currency_convert]['round'];
	$decimals = 0;

	if( $r <= 1 )
	{
		$decimals = $money_config[$currency_convert]['decimals'];
	}
	return $decimals;
}

/**
 * nv_weight_conversion()
 *
 * @param mixed $weight
 * @param mixed $weight_unit_curent
 * @param mixed $weight_unit_convert
 * @param integer $number
 * @return
 */
function nv_weight_conversion( $weight, $weight_unit_curent, $weight_unit_convert, $number = 1 )
{
	global $pro_config, $weight_config;

	if( $weight > 0 )
	{
		if( $weight_unit_curent == $pro_config['weight_unit'] )
		{
			$weight = $weight / $weight_config[$weight_unit_convert]['exchange'];
		}
		elseif( $weight_unit_convert == $pro_config['weight_unit'] )
		{
			$weight = $weight * $weight_config[$weight_unit_curent]['exchange'];
		}
		$weight = $weight * $number;

		$r = $weight_config[$weight_unit_convert]['round'];
		$decimals = 0;

		if( $r <= 1 )
		{
			$decimals = $weight_config[$weight_unit_convert]['decimals'];
		}

		if( $r > 1 )
		{
			$weight = round( $weight / $r ) * $r;
		}
		else
		{
			$weight = round( $weight, $decimals );
		}
	}

	return $weight;
}

/**
 * nv_shipping_price()
 *
 * @param mixed $weight
 * @param mixed $weight_unit
 * @param mixed $location_id
 * @param mixed $carrier_id
 * @param mixed $config_id
 * @return
 */
function nv_shipping_price( $weight, $weight_unit, $location_id, $shops_id, $carrier_id )
{
	global $db, $db_config, $module_data, $pro_config;

	$array_weight_config = array();
	$array_location_config = array();
	$price = array();

	$sql = 'SELECT config_id FROM ' . $db_config['prefix'] . '_' . $module_data . '_shops_carrier WHERE shops_id = ' . $shops_id . ' AND carrier_id = ' . $carrier_id;
	$result = $db->query( $sql );
	list( $config_id ) = $result->fetch( 3 );

	if( $config_id )
	{
		$sql = 'SELECT iid FROM ' . $db_config['prefix'] . '_' . $module_data . '_carrier_config_location WHERE cid = ' . $config_id . ' AND lid = ' . $location_id;
				$result = $db->query( $sql );
				list( $iid ) = $result->fetch( 3 );

		if( $iid )
		{
			// Weight config
			$sql = 'SELECT * FROM ' . $db_config['prefix'] . '_' . $module_data . '_carrier_config_weight WHERE iid = ' . $iid . ' ORDER BY weight';
			$result = $db->query( $sql );
			while( $array_weight = $result->fetch() )
			{
				$array_weight_config[$array_weight['iid']][] = $array_weight;
			}
		}
	}

	if( !empty( $array_weight_config ) )
	{
		foreach( $array_weight_config as $weight_config )
		{
			foreach( $weight_config as $config )
			{
				$config['weight'] = nv_weight_conversion( $config['weight'], $config['weight_unit'], $weight_unit );
				if( $weight < $config['weight'] )
				{
					$price = nv_currency_conversion( $config['carrier_price'], $config['carrier_price_unit'], $pro_config['money_unit'] );
					break;
				}
				else
				{
					// Vuot muc gia cau hinh

				}
			}
		}
	}
	return $price;
}

if (!empty($op)) {
	//error_log('=== site.functions.php shop op=' . $op . ' ===');
    switch ($op) {
        case 'getcart':
            require NV_ROOTDIR . '/modules/' . $module_file . '/funcs/getcart.php';
            exit;
        case 'main':
        case 'detail':
        case 'search':
            // các op mặc định, không cần xử lý thêm
            break;
        default:
            break;
    }
}
