<?php
class LeWeChatFans {
    private $options;

    public function init() {
        $this->options = get_option('lewechatfans_options');
        
        // 添加管理菜单
        add_action('admin_menu', array($this, 'add_admin_menu'));
        
        // 注册设置
        add_action('admin_init', array($this, 'register_settings'));
        
        // 前端脚本和样式
        add_action('wp_enqueue_scripts', array($this, 'enqueue_frontend_assets'));
        
        // 添加内容过滤器
        add_filter('the_content', array($this, 'maybe_add_overlay'));

        // 添加后台脚本
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_scripts'));
    }

    public function enqueue_admin_scripts($hook) {
        if ('settings_page_le-wechat-fans' !== $hook) {
            return;
        }

        wp_enqueue_media();
        
        wp_enqueue_script(
            'lewechatfans-admin',
            LEWECHATFANS_PLUGIN_URL . 'assets/js/admin.js',
            array('jquery'),
            LEWECHATFANS_VERSION,
            true
        );
    }

    public function add_admin_menu() {
        add_options_page(
            '公众号引流设置',
            'LeWeChatFans',
            'manage_options',
            'le-wechat-fans',
            array($this, 'render_admin_page')
        );
    }

    public function register_settings() {
        register_setting('lewechatfans_options', 'lewechatfans_options');
    }

    public function render_admin_page() {
        // 检查用户权限
        if (!current_user_can('manage_options')) {
            return;
        }
        
        // 保存设置
        if (isset($_POST['submit'])) {
            $this->options['enabled'] = isset($_POST['enabled']) ? 1 : 0;
            $this->options['verification_code'] = sanitize_text_field($_POST['verification_code']);
            $this->options['prompt_text'] = sanitize_text_field($_POST['prompt_text']);
            $this->options['popup_delay'] = intval($_POST['popup_delay']);
            $this->options['excluded_categories'] = sanitize_text_field($_POST['excluded_categories']);
            $this->options['excluded_posts'] = sanitize_text_field($_POST['excluded_posts']);
            $this->options['excluded_post_types'] = sanitize_text_field($_POST['excluded_post_types']);
            $this->options['qrcode_url'] = esc_url_raw($_POST['qrcode_url']);
            
            update_option('lewechatfans_options', $this->options);
            echo '<div class="updated"><p>设置已保存。</p></div>';
        }
        
        // 渲染设置页面
        include LEWECHATFANS_PLUGIN_DIR . 'admin/settings-page.php';
    }

    public function enqueue_frontend_assets() {
        if (!$this->should_show_overlay()) {
            return;
        }

        wp_enqueue_style(
            'lewechatfans-style',
            LEWECHATFANS_PLUGIN_URL . 'assets/css/frontend.css',
            array(),
            LEWECHATFANS_VERSION
        );

        wp_enqueue_script(
            'lewechatfans-script',
            LEWECHATFANS_PLUGIN_URL . 'assets/js/frontend.js',
            array('jquery'),
            LEWECHATFANS_VERSION,
            true
        );

        wp_localize_script('lewechatfans-script', 'leWeChatFans', array(
            'verificationCode' => $this->options['verification_code'],
            'promptText' => $this->options['prompt_text'],
            'popupDelay' => $this->options['popup_delay'] * 1000,
            'ajaxurl' => admin_url('admin-ajax.php')
        ));
    }

    public function maybe_add_overlay($content) {
        if (!$this->should_show_overlay()) {
            return $content;
        }

        $overlay_html = $this->get_overlay_html();
        return $content . $overlay_html;
    }

    private function should_show_overlay() {
        if (!$this->options['enabled']) {
            return false;
        }

        if (!is_singular()) {
            return false;
        }

        $post_id = get_the_ID();
        $post_type = get_post_type();
        
        // 检查是否在排除列表中
        if (!empty($this->options['excluded_posts'])) {
            $excluded_posts = array_map('trim', explode(',', $this->options['excluded_posts']));
            if (in_array($post_id, $excluded_posts)) {
                return false;
            }
        }

        if (!empty($this->options['excluded_categories'])) {
            $excluded_cats = array_map('trim', explode(',', $this->options['excluded_categories']));
            $post_cats = wp_get_post_categories($post_id);
            if (array_intersect($excluded_cats, $post_cats)) {
                return false;
            }
        }

        if (!empty($this->options['excluded_post_types'])) {
            $excluded_types = array_map('trim', explode(',', $this->options['excluded_post_types']));
            if (in_array($post_type, $excluded_types)) {
                return false;
            }
        }

        return true;
    }

    private function get_overlay_html() {
        ob_start();
        include LEWECHATFANS_PLUGIN_DIR . 'templates/overlay.php';
        return ob_get_clean();
    }
} 