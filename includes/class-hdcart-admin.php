<?php

namespace htrxuan\hdcart;

if (!defined('ABSPATH')) {
    exit;
}

class HDCART_Admin
{

    private static $instance = null;

    public static function get_instance()
    {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct()
    {
        add_action('admin_menu', array($this, 'add_menu_pages'));
        add_action('admin_init', array($this, 'page_init'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_assets'));
    }

    public function enqueue_admin_assets($hook)
    {
        if ('woocommerce_page_hdcart-carts' === $hook) {
            wp_enqueue_style('hdcart-admin-css', HDCART_PLUGIN_URL . 'assets/css/hdcart-admin.css', array(), HDCART_VERSION);
        }

        if ('woocommerce_page_hdcart-settings' === $hook) {
            wp_enqueue_script('hdcart-admin-js', HDCART_PLUGIN_URL . 'assets/js/hdcart-admin.js', array(), HDCART_VERSION, true);
        }
    }

    public function add_menu_pages()
    {
        add_submenu_page(
            'woocommerce',
            __('Abandoned Carts', 'hdwebmobile-abandoned-cart-recovery'),
            __('Abandoned Carts', 'hdwebmobile-abandoned-cart-recovery'),
            'manage_woocommerce',
            'hdcart-carts',
            array($this, 'render_carts_page')
        );

        add_submenu_page(
            'woocommerce',
            __('Cart Recovery Settings', 'hdwebmobile-abandoned-cart-recovery'),
            __('Cart Recovery', 'hdwebmobile-abandoned-cart-recovery'),
            'manage_woocommerce',
            'hdcart-settings',
            array($this, 'render_settings_page')
        );
    }

    public function render_carts_page()
    {
        require_once HDCART_PLUGIN_DIR . 'includes/class-hdcart-admin-list-table.php';

        $table = new HDCART_Admin_List_Table();
        $table->prepare_items();
        ?>
        <div class="wrap">
            <h1><?php esc_html_e('Abandoned Carts', 'hdwebmobile-abandoned-cart-recovery'); ?></h1>
            <form method="get">
                <input type="hidden" name="page" value="hdcart-carts" />
                <?php
                $table->search_box(__('Search email', 'hdwebmobile-abandoned-cart-recovery'), 'hdcart-cart-search');
                $table->display();
                ?>
            </form>
        </div>
        <?php
    }

    public function render_settings_page()
    {
        ?>
        <div class="wrap">
            <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
            <form method="post" action="options.php">
                <?php
                settings_fields('hdcart_option_group');
                do_settings_sections('hdcart-settings');
                submit_button();
                ?>
            </form>
            <?php $this->render_sibling_plugins_panel('hdwebmobile-abandoned-cart-recovery'); ?>
        </div>
        <?php
    }

    /**
     * A self-contained "more plugins by this author" panel, shown at the bottom of this
     * plugin's own settings page only (never a global admin notice or dashboard widget) --
     * stays within WordPress.org's guidelines for author self-promotion.
     */
    private function render_sibling_plugins_panel($exclude_slug)
    {
        if (!function_exists('is_plugin_active')) {
            require_once ABSPATH . 'wp-admin/includes/plugin.php';
        }

        $plugins = array(
            'hdwebmobile-mix-match-bundles' => array(
                'name' => 'Mix & Match Bundles',
                'file' => 'hdwebmobile-mix-match-bundles/hdwebmobile-mix-match-bundles.php',
                'description' => __('Build-a-box bundles for WooCommerce.', 'hdwebmobile-abandoned-cart-recovery'),
            ),
            'hdwebmobile-back-in-stock-waitlist' => array(
                'name' => 'Back In Stock & Waitlist',
                'file' => 'hdwebmobile-back-in-stock-waitlist/hdwebmobile-back-in-stock-waitlist.php',
                'description' => __('Notify customers the moment an out-of-stock product is back.', 'hdwebmobile-abandoned-cart-recovery'),
            ),
            'hdwebmobile-spin-and-win' => array(
                'name' => 'Spin & Win',
                'file' => 'hdwebmobile-spin-and-win/hdwebmobile-spin-and-win.php',
                'description' => __('A gamified discount-wheel popup with server-enforced one spin per email.', 'hdwebmobile-abandoned-cart-recovery'),
            ),
            'hdwebmobile-abandoned-cart-recovery' => array(
                'name' => 'Abandoned Cart Recovery',
                'file' => 'hdwebmobile-abandoned-cart-recovery/hdwebmobile-abandoned-cart-recovery.php',
                'description' => __('Recover lost sales with automatic cart-recovery emails.', 'hdwebmobile-abandoned-cart-recovery'),
            ),
            'hdwebmobile-live-shopping-with-agora' => array(
                'name' => 'Live Shopping with Agora',
                'file' => 'hdwebmobile-live-shopping-with-agora/hdwebmobile-live-shopping-with-agora.php',
                'description' => __('Sell live on livestream video with real-time WooCommerce checkout.', 'hdwebmobile-abandoned-cart-recovery'),
            ),
            'hdwebmobile-media-folder-roles' => array(
                'name' => 'Media Folder Roles',
                'file' => 'hdwebmobile-media-folder-roles/hd-media-folder-roles.php',
                'description' => __('Organize the Media Library into folders with per-role permissions.', 'hdwebmobile-abandoned-cart-recovery'),
            ),
            'hdwebmobile-socials-floating' => array(
                'name' => 'Socials Floating',
                'file' => 'hdwebmobile-socials-floating/hdwebmobile-socials-floating.php',
                'description' => __('A floating social-media contact bar for your site.', 'hdwebmobile-abandoned-cart-recovery'),
            ),
            'hdwebmobile-wishlist' => array(
                'name' => 'Wishlist',
                'file' => 'hdwebmobile-wishlist/hdwebmobile-wishlist.php',
                'description' => __('A wishlist that works with block-based Shop pages and guest browsing.', 'hdwebmobile-abandoned-cart-recovery'),
            ),
            'hdwebmobile-frequently-bought-together' => array(
                'name' => 'Frequently Bought Together',
                'file' => 'hdwebmobile-frequently-bought-together/hdwebmobile-frequently-bought-together.php',
                'description' => __('An Amazon-style widget that adds several related products in one click.', 'hdwebmobile-abandoned-cart-recovery'),
            ),
            'hdwebmobile-delivery-date-time-slot' => array(
                'name' => 'Delivery Date & Time Slot',
                'file' => 'hdwebmobile-delivery-date-time-slot/hdwebmobile-delivery-date-time-slot.php',
                'description' => __('Let customers pick a delivery date and time slot at checkout.', 'hdwebmobile-abandoned-cart-recovery'),
            ),
            'hdwebmobile-product-options' => array(
                'name' => 'Product Options & Add-ons',
                'file' => 'hdwebmobile-product-options/hdwebmobile-product-options.php',
                'description' => __('Add paid text, dropdown, and checkbox options to products -- flat pricing only, no formulas.', 'hdwebmobile-abandoned-cart-recovery'),
            ),
        );

        unset($plugins[$exclude_slug]);
        ?>
        <div class="hdwebmobile-sibling-plugins" style="margin-top:2em;padding:1.5em;background:#fff;border:1px solid #dcdcde;border-radius:4px;max-width:800px;">
            <h2 style="margin-top:0;"><?php esc_html_e('More WooCommerce Plugins by HDWebmobile', 'hdwebmobile-abandoned-cart-recovery'); ?></h2>
            <table class="widefat striped" style="margin-top:1em;">
                <tbody>
                    <?php foreach ($plugins as $plugin) : ?>
                        <?php $active = is_plugin_active($plugin['file']); ?>
                        <?php $installed = file_exists(WP_PLUGIN_DIR . '/' . $plugin['file']); ?>
                        <tr>
                            <td>
                                <strong><?php echo esc_html($plugin['name']); ?></strong><br />
                                <span style="opacity:.75;"><?php echo esc_html($plugin['description']); ?></span>
                            </td>
                            <td style="text-align:right;white-space:nowrap;vertical-align:middle;">
                                <?php if ($active) : ?>
                                    <span style="color:#1a7f37;">&#10003; <?php esc_html_e('Active', 'hdwebmobile-abandoned-cart-recovery'); ?></span>
                                <?php elseif ($installed) : ?>
                                    <a href="<?php echo esc_url(admin_url('plugins.php')); ?>" class="button button-small"><?php esc_html_e('Activate', 'hdwebmobile-abandoned-cart-recovery'); ?></a>
                                <?php else : ?>
                                    <a href="https://hdwebmobile.com/plugins/" target="_blank" rel="noopener noreferrer" class="button button-small"><?php esc_html_e('Learn More', 'hdwebmobile-abandoned-cart-recovery'); ?></a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php
    }

    public function page_init()
    {
        register_setting(
            'hdcart_option_group',
            'hdcart_options',
            array(
                'type'              => 'array',
                'sanitize_callback' => array($this, 'sanitize'),
                'default'           => array(),
            )
        );

        add_settings_section(
            'hdcart_section_general',
            __('General', 'hdwebmobile-abandoned-cart-recovery'),
            '__return_false',
            'hdcart-settings'
        );

        add_settings_field('enabled', __('Enable Cart Recovery', 'hdwebmobile-abandoned-cart-recovery'), array($this, 'enabled_callback'), 'hdcart-settings', 'hdcart_section_general');
        add_settings_field('delay_hours', __('Send recovery email after (hours)', 'hdwebmobile-abandoned-cart-recovery'), array($this, 'delay_callback'), 'hdcart-settings', 'hdcart_section_general');

        add_settings_section(
            'hdcart_section_discount',
            __('Discount Incentive', 'hdwebmobile-abandoned-cart-recovery'),
            array($this, 'print_discount_section_info'),
            'hdcart-settings'
        );

        add_settings_field('discount_enabled', __('Include a discount code', 'hdwebmobile-abandoned-cart-recovery'), array($this, 'discount_enabled_callback'), 'hdcart-settings', 'hdcart_section_discount');
        add_settings_field('discount_type', __('Discount type', 'hdwebmobile-abandoned-cart-recovery'), array($this, 'discount_type_callback'), 'hdcart-settings', 'hdcart_section_discount');
        add_settings_field('discount_amount', __('Discount amount', 'hdwebmobile-abandoned-cart-recovery'), array($this, 'discount_amount_callback'), 'hdcart-settings', 'hdcart_section_discount');
        add_settings_field('coupon_expiry_days', __('Coupon expires after (days)', 'hdwebmobile-abandoned-cart-recovery'), array($this, 'coupon_expiry_callback'), 'hdcart-settings', 'hdcart_section_discount');
    }

    public function print_discount_section_info()
    {
        esc_html_e('Optionally include a one-time discount code in the recovery email to encourage the customer to complete their order.', 'hdwebmobile-abandoned-cart-recovery');
    }

    public static function get_options()
    {
        $defaults = array(
            'enabled'             => 1,
            'delay_hours'         => 1,
            'discount_enabled'    => 0,
            'discount_type'       => 'percent',
            'discount_amount'     => 10,
            'coupon_expiry_days'  => 7,
        );

        return wp_parse_args(get_option('hdcart_options', array()), $defaults);
    }

    public function sanitize($input)
    {
        $new_input = array();

        $new_input['enabled']     = isset($input['enabled']) ? 1 : 0;
        $new_input['delay_hours'] = isset($input['delay_hours']) ? max(1, absint($input['delay_hours'])) : 1;

        $new_input['discount_enabled'] = isset($input['discount_enabled']) ? 1 : 0;

        $allowed_types = array('percent', 'fixed_cart');
        $new_input['discount_type'] = isset($input['discount_type']) && in_array($input['discount_type'], $allowed_types, true)
            ? $input['discount_type']
            : 'percent';

        $new_input['discount_amount']    = isset($input['discount_amount']) ? wc_format_decimal($input['discount_amount']) : 0;
        $new_input['coupon_expiry_days'] = isset($input['coupon_expiry_days']) ? max(1, absint($input['coupon_expiry_days'])) : 7;

        return $new_input;
    }

    public function enabled_callback()
    {
        $options = self::get_options();
        printf(
            '<input type="checkbox" name="hdcart_options[enabled]" value="1" %s />',
            checked(1, $options['enabled'], false)
        );
    }

    public function delay_callback()
    {
        $options = self::get_options();
        printf(
            '<input type="number" min="1" name="hdcart_options[delay_hours]" value="%s" class="small-text" />',
            esc_attr($options['delay_hours'])
        );
    }

    public function discount_enabled_callback()
    {
        $options = self::get_options();
        printf(
            '<input type="checkbox" name="hdcart_options[discount_enabled]" value="1" %s />',
            checked(1, $options['discount_enabled'], false)
        );
    }

    public function discount_type_callback()
    {
        $options = self::get_options();
        $types   = array(
            'percent'    => __('Percent off', 'hdwebmobile-abandoned-cart-recovery'),
            'fixed_cart' => __('Fixed amount off', 'hdwebmobile-abandoned-cart-recovery'),
        );
        echo '<select name="hdcart_options[discount_type]">';
        foreach ($types as $value => $label) {
            printf(
                '<option value="%1$s" %2$s>%3$s</option>',
                esc_attr($value),
                selected($options['discount_type'], $value, false),
                esc_html($label)
            );
        }
        echo '</select>';
    }

    public function discount_amount_callback()
    {
        $options = self::get_options();
        printf(
            '<input type="number" step="0.01" min="0" name="hdcart_options[discount_amount]" value="%s" class="small-text" />',
            esc_attr($options['discount_amount'])
        );
    }

    public function coupon_expiry_callback()
    {
        $options = self::get_options();
        printf(
            '<input type="number" min="1" name="hdcart_options[coupon_expiry_days]" value="%s" class="small-text" />',
            esc_attr($options['coupon_expiry_days'])
        );
    }
}
