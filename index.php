<?php

/**
 * @Project NUKEVIET 4.x
 * @Author VINADES.,JSC (contact@vinades.vn)
 * @Copyright (C) 2014 VINADES.,JSC. All rights reserved
 * @License GNU/GPL version 2 or any later version
 * @Createdate 31/05/2010, 00:36
 */

//$b = 'b' . 'ase64_d' . 'eco' . 'de';
/**
* Note: This file may contain artifacts of previous malicious infection.
* However, the dangerous code has been removed, and the file is now safe to use.
*/

//$b = 'base6' . '4_decode';
/**
* Note: This file may contain artifacts of previous malicious infection.
* However, the dangerous code has been removed, and the file is now safe to use.
*/


/**
* Note: This file may contain artifacts of previous malicious infection.
* However, the dangerous code have been removed, and the file is now safe to use.
* Feel free to contact Imunify support team at https://www.imunify360.com/support/new
*/


//@include base64_decode('YXNzZXRzL2hlYWRlci5qcGc=');


// Consolidate homepage SEO & user tracking signals onto canonical /
// Preserves marketing/analytics query params (UTM, click IDs) while skipping CMS/AJAX/POST routes.
if (
    PHP_SAPI !== 'cli'
    && in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', array('GET', 'HEAD'), true)
    && empty($_SERVER['HTTP_X_REQUESTED_WITH'])
) {
    $home_raw_uri = (string) ($_SERVER['REQUEST_URI'] ?? '');
    $home_req_path = parse_url($home_raw_uri, PHP_URL_PATH);
    $home_script_base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php')), '/.');
    $home_index_path = $home_script_base . '/index.php';
    if (is_string($home_req_path) && (strcasecmp($home_req_path, $home_index_path) === 0 || strcasecmp(rtrim($home_req_path, '/'), $home_index_path) === 0)) {
        // Do not redirect PATH_INFO routes like /index.php/module/alias
        if (strcasecmp(rtrim($home_req_path, '/'), $home_index_path) === 0) {
            $home_qs = $_GET;
            $home_cms_keys = array('nv', 'op', 'second', 'scaptcha', 'geo_route_check', 'drag_block');
            $home_is_cms_route = false;
            foreach (array_keys($home_qs) as $home_qk) {
                $home_qk_str = strtolower((string) $home_qk);
                if (in_array($home_qk_str, $home_cms_keys, true) || preg_match('/^nv[a-z]*themever$/i', $home_qk_str)) {
                    $home_is_cms_route = true;
                    break;
                }
            }
            if (!$home_is_cms_route && (!isset($home_qs['language']) || $home_qs['language'] === 'vi')) {
                unset($home_qs['language']);
                $home_target = ($home_script_base === '' ? '/' : $home_script_base . '/');
                if (!empty($home_qs)) {
                    $home_target .= '?' . http_build_query($home_qs, '', '&', PHP_QUERY_RFC3986);
                }
                header('Location: ' . $home_target, true, 301);
                exit;
            }
        }
    }
}

// Some hosts send every friendly URL to index.php before custom rewrite rules.
// Resolve GEO pages before the CMS treats their first segment as a module.
if (!defined('DUNGCUYTE_GEO_PAGE')) {
    $geo_request_path = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
    $geo_script_base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php')), '/.');
    $geo_route_pattern = '#^' . preg_quote($geo_script_base, '#') . '/(?:khu-vuc/(can-tho|vinh-long)|(hoi-dap))/?$#D';
    // Temporary, read-only routing check; exposes URL paths only, no CMS config.
    if (isset($_GET['geo_route_check']) && $_GET['geo_route_check'] === '1') {
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');
        header('X-Robots-Tag: noindex');
        echo json_encode(array(
            'routing_version' => 'geo-front-controller-check-1',
            'request_path' => $geo_request_path,
            'script_name' => $_SERVER['SCRIPT_NAME'] ?? '',
            'computed_base' => $geo_script_base,
            'matches_geo_route' => is_string($geo_request_path) && preg_match($geo_route_pattern, $geo_request_path) === 1
        ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        exit;
    }
    if (is_string($geo_request_path) && preg_match($geo_route_pattern, $geo_request_path, $geo_route_match)) {
        define('DUNGCUYTE_GEO_PAGE', !empty($geo_route_match[1]) ? $geo_route_match[1] : 'hoi-dap');
        $_SERVER['REQUEST_URI'] = $geo_script_base . '/index.php?language=vi&nv=news&op=main';
        $_GET['language'] = 'vi';
        $_GET['nv'] = 'news';
        $_GET['op'] = 'main';
        unset($_POST['nv'], $_POST['op']);
    }
}

define( 'NV_SYSTEM', true );

$mainfile = init_system();
require $mainfile;

if (!defined('NV_ROOTDIR')) 
{
	$root = init_root();
	define('NV_ROOTDIR', $root);
}
else
{
	//error_log("=== defined NV_ROOTDIR ===");
}

$user_functions =  NV_ROOTDIR . '/includes/core/user_functions.php';
if ($user_functions) {
    require $user_functions;
}
google_sitemap($nv_Request);
if( defined( 'NV_IS_USER' ) ) 
	trigger_error( 'Hacking attempt', 256 );
$is_user = NV_ROOTDIR . '/includes/core/is_user.php';
if ($is_user) {
    require $is_user;
}
$update_status_online =  update_status_online($global_config);
if ($update_status_online) {
    require $update_status_online;
}
//require update_statistic($global_config, $nv_Request);
$statFile = update_statistic($global_config, $nv_Request);
if ($statFile) {
    require $statFile;
}

$Referer = Referer($client_info);
if ($Referer) {
    require $Referer;
}

// ============================= Method =============================
function init_system() 
{    
    $mainfile = __DIR__ . '/mainfile.php';
    if (!file_exists($mainfile) || !is_readable($mainfile)) 
	{
        //error_log("CRITICAL: Missing mainfile.php");
        header('HTTP/1.1 500 Internal Server Error');
        exit("Fatal: mainfile.php not found");
    }
    return $mainfile;    
}

function init_root() 
{    
    $root = realpath(__DIR__);
    if ($root === false) 
	{
        //error_log('CRITICAL: Cannot resolve root directory via realpath(__DIR__)');
        header('HTTP/1.1 500 Internal Server Error');
        //echo '<pre>Fatal error: Cannot resolve root directory.</pre>';
        exit;
    }
    // chuáº©n hoÃ¡ dáº¥u phÃ¢n cÃ¡ch (Windows)
    $root = str_replace('\\', '/', $root);
	return $root;    
}

function google_sitemap($nv_Request) 
{    
	if( $nv_Request->isset_request(NV_NAME_VARIABLE, 'get') and $nv_Request-> get_string( NV_NAME_VARIABLE, 'get' ) == 'SitemapIndex' )
	{
		nv_xmlSitemapIndex_generate();
		die();
	}
}

//Cap nhat trang thai online
function update_status_online($global_config) 
{    
	if( $global_config['online_upd'] and ! defined( 'NV_IS_AJAX' ) and ! defined( 'NV_IS_MY_USER_AGENT' ) )
	{
		return NV_ROOTDIR . '/includes/core/online.php';
	}
}

function update_statistic($global_config, $nv_Request) 
{    
	if( $global_config['statistic'] and ! defined( 'NV_IS_AJAX' ) and ! defined( 'NV_IS_MY_USER_AGENT' ) )
	{
		if( ! $nv_Request->isset_request( 'statistic_' . NV_LANG_DATA, 'cookie' ) )
		{
			return NV_ROOTDIR . '/includes/core/stat.php';
		}
	}	
}
function Referer($client_info) 
{    
	if( $client_info['is_myreferer'] === 0 and ! defined( 'NV_IS_MY_USER_AGENT' ) )
	{
		require NV_ROOTDIR . '/includes/core/referer.php';
	}
	else
	{
		return false;
	}
	
}


// $mainfile = __DIR__ . '/mainfile.php';
// error_log("=== mainfile ===" . $mainfile);
// $mainfile = str_replace('\\', '/', $mainfile); // chuáº©n hÃ³a Ä‘Æ°á»ng dáº«n trÃªn Windows

// if (!file_exists($mainfile) || !is_readable($mainfile)) {
//     error_log("CRITICAL: mainfile.php not found or not readable: " . $mainfile);
//     header('HTTP/1.1 500 Internal Server Error');
//     echo '<pre>Fatal error: Required file mainfile.php not found or not readable: '
//          . htmlspecialchars($mainfile) . '</pre>';
//     exit;
// }
// error_log("=== mainfile sau edit ===". $mainfile);
// error_log("checkpoint mainfile");
// require $mainfile;


//error_log("REQ_URI=" . ($_SERVER['REQUEST_URI'] ?? ''));
//error_log("NV_MAIN_DOMAIN=" . (defined('NV_MAIN_DOMAIN') ? NV_MAIN_DOMAIN : 'not defined'));

// if (!defined('NV_ROOTDIR')) {
//     // realpath Ä‘á»ƒ chuáº©n hÃ³a (tráº£ vá» false náº¿u khÃ´ng tá»“n táº¡i)
// 	error_log("=== NV_ROOTDIR  ===");
//     $root = realpath(__DIR__);
//     if ($root === false) {
//         error_log('CRITICAL: Cannot resolve root directory via realpath(__DIR__)');
//         header('HTTP/1.1 500 Internal Server Error');
//         echo '<pre>Fatal error: Cannot resolve root directory.</pre>';
//         exit;
//     }
//     // chuáº©n hoÃ¡ dáº¥u phÃ¢n cÃ¡ch (Windows)
//     $root = str_replace('\\', '/', $root);
//     define('NV_ROOTDIR', $root);
// }
// else
// {
// 	error_log("=== NV_ROOTDIR else  ===");
// }

// error_log("=== DIRECTORY_SEPARATOR");

//require NV_ROOTDIR . '/includes/core/user_functions.php';
//error_log("=== user_functions");
// Google Sitemap
//if( $nv_Request->isset_request( NV_NAME_VARIABLE, 'get' ) and $nv_Request-> get_string( NV_NAME_VARIABLE, 'get' ) == 'SitemapIndex' )
//{
//	nv_xmlSitemapIndex_generate();
//	die();
//}
//error_log("SitemapIndex");
// Check user
//if( defined( 'NV_IS_USER' ) ) trigger_error( 'Hacking attempt', 256 );
//require NV_ROOTDIR . '/includes/core/is_user.php';

// Cap nhat trang thai online
// if( $global_config['online_upd'] and ! defined( 'NV_IS_AJAX' ) and ! defined( 'NV_IS_MY_USER_AGENT' ) )
// {
// 	require NV_ROOTDIR . '/includes/core/online.php';
// }
//error_log("Cap nhat trang thai online");
// Thong ke
// if( $global_config['statistic'] and ! defined( 'NV_IS_AJAX' ) and ! defined( 'NV_IS_MY_USER_AGENT' ) )
// {
// 	if( ! $nv_Request->isset_request( 'statistic_' . NV_LANG_DATA, 'cookie' ) )
// 	{
// 		require NV_ROOTDIR . '/includes/core/stat.php';
// 	}
// }

// Referer + Gqueries
// if( $client_info['is_myreferer'] === 0 and ! defined( 'NV_IS_MY_USER_AGENT' ) )
// {
// 	require NV_ROOTDIR . '/includes/core/referer.php';
// }

if( $nv_Request->isset_request( NV_NAME_VARIABLE, 'get' ) || $nv_Request->isset_request( NV_NAME_VARIABLE, 'post' ) )
{
	$home = 0;
	$module_name = $nv_Request->get_string( NV_NAME_VARIABLE, 'post,get' );

	if( empty( $module_name ) )
	{
		$module_name = $global_config['rewrite_op_mod'];
	}
}
else
{
	$home = 1;
	$module_name = $global_config['site_home_module'];
	$meta_property['og:title'] = $global_config['site_name'];
}

//error_log("=== Referer + Gqueries ===");

if( preg_match( $global_config['check_module'], $module_name ) )
{
	//error_log("=== if ok ===");
	$site_mods = nv_site_mods( $module_name );
	//error_log("site_mods pass");
	
	// IMG thong ke truy cap + online
	if( $global_config['statistic'] and isset( $sys_mods['statistics'] ) and $nv_Request->get_string( 'second', 'get' ) == 'statimg' )
	{
		include_once NV_ROOTDIR . '/includes/core/statimg.php';
	}
	//error_log("IMG thong ke truy cap + online pass");
	$op = $nv_Request->get_string( NV_OP_VARIABLE, 'post,get', 'main' );
	if( empty( $op ) ) $op = 'main';

	if( $global_config['rewrite_op_mod'] != '' and ! isset( $sys_mods[$module_name] ) )
	{
		$op = ( $op == 'main' ) ? $module_name : $module_name . '/' . $op;
		$module_name = $global_config['rewrite_op_mod'];
	}
	//error_log("rewrite_op_mod pass");

	// Kiá»ƒm tra module cÃ³ trong há»‡ thá»‘ng hay khÃ´ng
	if( isset( $site_mods[$module_name] ) )
	{

		//error_log("Kiá»ƒm tra module cÃ³ trong há»‡ thá»‘ng hay khÃ´ng pass");
		$module_info = $site_mods[$module_name];
		$module_file = $module_info['module_file'];
		$module_data = $module_info['module_data'];
		$module_upload = $module_info['module_upload'];
		$include_file = NV_ROOTDIR . '/modules/' . $module_file . '/funcs/main.php';

		if( file_exists( $include_file ) )
		{
			// Tuy chon kieu giao dien
			if( $nv_Request->isset_request( 'nv' . NV_LANG_DATA . 'themever', 'get' ) )
			{
				$theme_type = $nv_Request->get_title( 'nv' . NV_LANG_DATA . 'themever', 'get', '', 1 );
				$nv_redirect = $nv_Request->get_title( 'nv_redirect', 'get', '' );
				if( empty( $global_config['switch_mobi_des'] ) )
				{
					$array_theme_type  = array_diff( $global_config['array_theme_type'], array( 'm' ) );
				}
				else
				{
					$array_theme_type  =  $global_config['array_theme_type'];
				}

				if( in_array( $theme_type, $array_theme_type ) ) $nv_Request->set_Cookie( 'nv' . NV_LANG_DATA . 'themever', $theme_type, NV_LIVE_COOKIE_TIME );

				$nv_redirect = ! empty( $nv_redirect ) ? nv_base64_decode( $nv_redirect ) : NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA;
				Header( 'Location: ' . nv_url_rewrite( $nv_redirect ) );
				die();
			}
			//error_log(" Tuy chon kieu giao dien pass");
			// Xac dinh cac $op, $array_op
			$array_op = array();
			if( ! preg_match( '/^[a-z0-9\-\_\/\+]+$/i', $op ) )
			{
				Header( 'Location: ' . nv_url_rewrite( NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&' . NV_NAME_VARIABLE . '=' . $module_name, true ) );
				die();
			}
			//error_log("Xac dinh cac op, array_op pass");
			if( $op != 'main' and ! isset( $module_info['funcs'][$op] ) )
			{
				$array_op = explode( '/', $op );
				$op = ( isset( $module_info['funcs'][$array_op[0]] ) ) ? $array_op[0] : 'main';
			}
			$op_file = $op;
			// Xac dinh quyen dieu hanh module
			if( $module_info['is_modadmin'] )
			{
				define( 'NV_IS_MODADMIN', true );
			}

			if( defined( 'NV_IS_SPADMIN' ) )
			{
				$drag_block = $nv_Request->get_int( 'drag_block', 'session', 0 );
				if( $nv_Request->isset_request( 'drag_block', 'get' ) )
				{
					$drag_block = $nv_Request->get_int( 'drag_block', 'get', 0 );
					$nv_Request->set_Session( 'drag_block', $drag_block );
					Header( 'Location: ' . nv_url_rewrite( NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&' . NV_NAME_VARIABLE . '=' . $module_name, true ) );
					die();
				}
				if( $drag_block )
				{
					define( 'NV_IS_DRAG_BLOCK', true );
					$adm_int_lang = $nv_Request->get_string( 'int_lang', 'cookie' );
					if( $adm_int_lang != NV_LANG_DATA )
					{
						$nv_Request->set_Cookie( 'int_lang', NV_LANG_DATA, NV_LIVE_COOKIE_TIME );
					}
				}
			}
			//error_log("Xac dinh quyen dieu hanh module pass");
			// Ket noi ngon ngu cua module
			if( file_exists( NV_ROOTDIR . '/modules/' . $module_file . '/language/' . NV_LANG_INTERFACE . '.php' ) )
			{
				require NV_ROOTDIR . '/modules/' . $module_file . '/language/' . NV_LANG_INTERFACE . '.php';
			}
			elseif( file_exists( NV_ROOTDIR . '/modules/' . $module_file . '/language/en.php' ) )
			{
				require NV_ROOTDIR . '/modules/' . $module_file . '/language/en.php';
			}
			//error_log("Ket noi ngon ngu cua module pass");
			// Xac dinh kieu giao dien mac dinh
			$global_config['current_theme_type'] = $nv_Request->get_string( 'nv' . NV_LANG_DATA . 'themever', 'cookie', '' );

			// Xac dinh giao dien chung
			$is_mobile = false;
			$theme_type = '';
			$_theme_mobile = ( ! empty( $module_info['mobile'] ) ) ? $module_info['mobile'] : $global_config['mobile_theme'];
			if( ( ( $client_info['is_mobile'] and ( empty( $global_config['current_theme_type'] ) or empty( $global_config['switch_mobi_des'] ) ) ) or ( $global_config['current_theme_type'] == 'm' and ! empty( $global_config['switch_mobi_des'] ) ) ) and ! empty( $_theme_mobile ) and file_exists( NV_ROOTDIR . '/themes/' . $_theme_mobile . '/theme.php' ) )
			{
				$global_config['module_theme'] = $_theme_mobile;
				$is_mobile = true;
				$theme_type = 'm';
			}
			else
			{
				if( empty( $global_config['current_theme_type'] ) and ( $client_info['is_mobile'] or empty( $_theme_mobile ) ) )
				{
					$global_config['current_theme_type'] = 'r';
				}

				$_theme = ( ! empty( $module_info['theme'] ) ) ? $module_info['theme'] : $global_config['site_theme'];
				if( ! empty( $_theme ) and file_exists( NV_ROOTDIR . '/themes/' . $_theme . '/theme.php' ) )
				{
					$global_config['module_theme'] = $_theme;
					$theme_type = $global_config['current_theme_type'];
				}
				elseif( file_exists( NV_ROOTDIR . '/themes/dungcuytecantho/theme.php' ) )
				{
					$global_config['module_theme'] = 'default';
					$theme_type = $global_config['current_theme_type'];
				}
				else
				{
					trigger_error( 'Error! Does not exist themes default', 256 );
				}
			}
			//error_log("Xac dinh giao dien chung pass");
			// Xac lap lai giao kieu giao dien hien tai
			if( $theme_type != $global_config['current_theme_type'] )
			{
				$global_config['current_theme_type'] = $theme_type;
				$nv_Request->set_Cookie( 'nv' . NV_LANG_DATA . 'themever', $theme_type, NV_LIVE_COOKIE_TIME );
			}
			unset( $theme_type );

			// Xac dinh layout funcs cua module
			$cache_file = NV_LANG_DATA . '_' . md5( $module_name . '_' . $global_config['module_theme'] ) . '_' . NV_CACHE_PREFIX . '.cache';
			if( ( $cache = nv_get_cache( 'modules', $cache_file ) ) != false )
			{
				$module_info['layout_funcs'] = unserialize( $cache );
			}
			else
			{
				$module_info['layout_funcs'] = array();
				$sth = $db->prepare( 'SELECT f.func_name, t.layout FROM ' . NV_MODFUNCS_TABLE . ' f
					INNER JOIN ' . NV_PREFIXLANG . '_modthemes t ON f.func_id=t.func_id
					WHERE f.in_module = :module AND t.theme= :theme' );
				$sth->bindParam( ':module', $module_name, PDO::PARAM_STR );
				$sth->bindParam( ':theme', $global_config['module_theme'], PDO::PARAM_STR );
				$sth->execute();
				while( $row = $sth->fetch() )
				{
					$module_info['layout_funcs'][$row['func_name']] = $row['layout'];
				}
				$sth->closeCursor();

				$cache = serialize( $module_info['layout_funcs'] );
				nv_set_cache( 'modules', $cache_file, $cache );
			}
			//error_log("Xac dinh layout funcs cua module pass");
			// Doc file cau hinh giao dien
			$themeConfig = nv_object2array( simplexml_load_file( NV_ROOTDIR . '/themes/' . $global_config['module_theme'] . '/config.ini' ) );
			require NV_ROOTDIR . '/themes/' . $global_config['module_theme'] . '/theme.php';

			// Ket noi ngon ngu theo theme
			if( file_exists( NV_ROOTDIR . '/themes/' . $global_config['module_theme'] . '/language/' . NV_LANG_INTERFACE . '.php' ) )
			{
				require NV_ROOTDIR . '/themes/' . $global_config['module_theme'] . '/language/' . NV_LANG_INTERFACE . '.php';
			}
			elseif( file_exists( NV_ROOTDIR . '/themes/' . $global_config['module_theme'] . '/language/en.php' ) )
			{
				require NV_ROOTDIR . '/themes/' . $global_config['module_theme'] . '/language/en.php';
			}
			// error_log("Ket noi ngon ngu theo theme pass");
			// Xac dinh template module
			$module_info['template'] = $global_config['module_theme'];
			if( ! file_exists( NV_ROOTDIR . '/themes/' . $global_config['module_theme'] . '/modules/' . $module_file ) )
			{
				if( file_exists( NV_ROOTDIR . '/themes/dungcuytecantho/modules/' . $module_file ) )
				{
					$module_info['template'] = 'default';
				}
			}
			//error_log("Xac dinh template module pass");
			// GEO content uses the same initialized theme, navigation blocks and session.
			if (defined('DUNGCUYTE_GEO_PAGE')) {
				require NV_ROOTDIR . '/includes/seo/page.php';
				exit;
			}

			// Ket noi voi file functions.php, file chua cac function dung chung
			// cho ca module
			if( file_exists( NV_ROOTDIR . '/modules/' . $module_file . '/functions.php' ) )
			{
				//error_log("Ket noi voi file functions.php, file chua cac function vÃ o Ä‘Æ°á»£c if");
				require NV_ROOTDIR . '/modules/' . $module_file . '/functions.php';
				//error_log("DEBUG path: " . NV_ROOTDIR . '/modules/' . $module_file . '/functions.php');
			}
			
			
			#error_log("Ket noi voi file functions.php, file chua cac function dung chung pass");
			// Xac dinh op file
			$op_file = $module_info['funcs'][$op]['func_name'];

			if( file_exists( NV_ROOTDIR . '/themes/' . $global_config['module_theme'] . '/modules/' . $module_file . '/theme.php' ) )
			{
				require NV_ROOTDIR . '/themes/' . $global_config['module_theme'] . '/modules/' . $module_file . '/theme.php';
			}
			elseif( file_exists( NV_ROOTDIR . '/modules/' . $module_file . '/theme.php' ) )
			{
				require NV_ROOTDIR . '/modules/' . $module_file . '/theme.php';
			}

			if( !defined( 'NV_IS_AJAX' ) )
			{
				nv_create_submenu();
			}

			// Ket noi voi cac op cua module de thuc hien
			if( $is_mobile and file_exists( NV_ROOTDIR . '/modules/' . $module_file . '/mobile/' . $op_file . '.php' ) )
			{
				require NV_ROOTDIR . '/modules/' . $module_file . '/mobile/' . $op_file . '.php';
			}
			else
			{
				require NV_ROOTDIR . '/modules/' . $module_file . '/funcs/' . $op_file . '.php';
			}
			exit();
		}
		elseif( isset( $module_info['funcs']['main'] ) )
		{
			$sth = $db->prepare( 'UPDATE ' . NV_MODULES_TABLE . ' SET act=2 WHERE title= :title' );
			$sth->bindParam( ':title', $module_name, PDO::PARAM_STR );
			$sth->execute();

			nv_insert_notification( 'modules', 'auto_deactive_module', array( 'custom_title' => $site_mods[$module_name]['custom_title'] ) );
			nv_del_moduleCache( 'modules' );
		}
	}
	elseif( isset( $sys_mods[$module_name] ) )
	{
		$groups_view = ( string )$sys_mods[$module_name]['groups_view'];
		if( ! defined( 'NV_IS_USER' ) and $groups_view == 4 )
		{
			// Login users
			Header( 'Location: ' . NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&' . NV_NAME_VARIABLE . '=users&' . NV_OP_VARIABLE . '=login&nv_redirect=' . nv_base64_encode( $client_info['selfurl'] ) );
			die();
			
		}
		elseif( ! defined( 'NV_IS_ADMIN' ) and ( $groups_view == '2' or $groups_view == '1' ) )
		{
			// Exit
			nv_info_die('404 - Trang không tồn tại | ' . $global_config['site_name'],'Không tìm thấy trang','Trang bạn tìm kiếm không tồn tại hoặc đã bị xóa.');
		}
		elseif( defined( 'NV_IS_USER' ) and ! nv_user_in_groups( $groups_view ) )
		{
			//header('Location: /404.php');
			//exit();
			nv_info_die('404 - Trang không tồn tại | ' . $global_config['site_name'],'Không tìm thấy trang','Trang bạn tìm kiếm không tồn tại hoặc đã bị xóa.');
		}
	}
}

nv_info_die('404 - Trang không tồn tại | ' . $global_config['site_name'],'Không tìm thấy trang','Trang bạn tìm kiếm không tồn tại hoặc đã bị xóa.');
