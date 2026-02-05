<?php
/**
 * Plugin Name: LeWeChatFans
 * Plugin URI:   https://www.lezaiyun.com/933.html
 * Description: WordPress自动弹出遮罩内容引流公众号私域流量插件。（公众号：老蒋朋友圈）
 * Version: 1.0.0
 * Author: 老蒋和他的小伙伴
 * Author URI: https://www.lezaiyun.com/
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: lewechatfans
 */

// 防止直接访问
if (!defined('ABSPATH')) {
    exit;
}

// 定义插件常量
define('LEWECHATFANS_VERSION', '1.0.0');
define('LEWECHATFANS_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('LEWECHATFANS_PLUGIN_URL', plugin_dir_url(__FILE__));

// 插件激活时的钩子
register_activation_hook(__FILE__, 'lewechatfans_activate');
function lewechatfans_activate() {
    // 设置默认选项
    $default_options = array(
        'enabled' => 1,
        'verification_code' => '123456',
        'prompt_text' => '解锁码',
        'popup_delay' => 3,
        'excluded_categories' => '',
        'excluded_posts' => '',
        'excluded_post_types' => '',
        'qrcode_url' => '',
        'qrcode_path' => ''
    );
    add_option('lewechatfans_options', $default_options);
}

// 插件停用时的钩子
register_deactivation_hook(__FILE__, 'lewechatfans_deactivate');
function lewechatfans_deactivate() {
    // 停用时的操作
}

// 插件卸载时的钩子
register_uninstall_hook(__FILE__, 'lewechatfans_uninstall');
function lewechatfans_uninstall() {
    // 删除选项
    delete_option('lewechatfans_options');
    
    // 删除上传的二维码图片
    $upload_dir = wp_upload_dir();
    $qrcode_dir = $upload_dir['basedir'] . '/lewechatfans';
    if (is_dir($qrcode_dir)) {
        array_map('unlink', glob("$qrcode_dir/*.*"));
        rmdir($qrcode_dir);
    }
}

// 加载插件主类
require_once LEWECHATFANS_PLUGIN_DIR . 'includes/class-le-wechat-fans.php';

// 初始化插件
function lewechatfans_init() {
    $plugin = new LeWeChatFans();
    $plugin->init();
}
add_action('plugins_loaded', 'lewechatfans_init'); 