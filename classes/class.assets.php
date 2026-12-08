<?php

namespace monotone;

class Assets {
    public function __construct() {
        add_action('wp_enqueue_scripts', [$this, 'enqueue_scripts']);
        add_action('admin_enqueue_scripts', [$this, 'enqueue_admin_scripts'], 10);

        // dequeue WP Block Library CSS
        remove_action('wp_enqueue_scripts', 'wp_enqueue_global_styles');
        remove_action('wp_footer', 'wp_enqueue_global_styles', 1);
        add_action('wp_enqueue_scripts', [$this, 'remove_wp_block_library_css'], 100);
    }

    public function remove_wp_block_library_css() {
        wp_dequeue_style('wp-block-library');
        wp_dequeue_style('wp-block-library-theme');
    }

    public function enqueue_scripts(): void {
        $css = '/css/index.css';
        $js  = '/js/index.js';

        $css_version = $this->asset_version(THEME_BUILD_PATH . $css);
        $js_version  = $this->asset_version(THEME_BUILD_PATH . $js);

        if ($css_version !== false) {
            wp_enqueue_style('monotone', THEME_BUILD_URI . $css, [], $css_version);
        }
        if ($js_version !== false) {
            wp_enqueue_script('monotone', THEME_BUILD_URI . $js, ['jquery'], $js_version, true);
        }
    }

    public function enqueue_admin_scripts(): void {
        $admin_css = '/css/admin.css';
        $admin_js  = '/js/admin.js';

        $admin_css_version = $this->asset_version(THEME_ADMIN_BUILD_PATH . $admin_css);
        $admin_js_version  = $this->asset_version(THEME_ADMIN_BUILD_PATH . $admin_js);

        if ($admin_css_version !== false) {
            wp_enqueue_style('monotone-admin', THEME_ADMIN_BUILD_URI . $admin_css, [], $admin_css_version);
        }
        if ($admin_js_version === false) {
            return;
        }
        wp_enqueue_script('monotone-admin', THEME_ADMIN_BUILD_URI . $admin_js, ['jquery'], $admin_js_version, true);

        wp_localize_script(
            'monotone-admin',
            'monotoneFlexAdmin',
            [
                'ajaxUrl' => admin_url('admin-ajax.php'),
                'nonce'   => wp_create_nonce('layout_thumbnail'),
                'action'  => 'get_layout_thumbnail',
            ]
        );
    }

    private function asset_version(string $path): int|false {
        if (!is_file($path) || !is_readable($path) || !(@filesize($path) > 0)) {
            return false;
        }

        // A build can remove the file before the stat call.
        return @filemtime($path);
    }
}

new Assets();
