<?php

if (!defined('ABSPATH')) {
    exit;
}

class HBPT_Admin {
    
    public function __construct() {
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('admin_init', array($this, 'register_settings'));
        add_action('admin_post_hbpt_clear_cache', array($this, 'clear_cache'));
        add_action('wp_ajax_hbpt_get_products', array($this, 'ajax_get_products'));
        add_action('wp_ajax_hbpt_debug_api', array($this, 'ajax_debug_api'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_sortable_scripts'));
    }
    
    public function enqueue_sortable_scripts($hook) {
        if ('toplevel_page_hostbill-pricing-tables' !== $hook) {
            return;
        }
        
        wp_enqueue_script('jquery-ui-sortable');
    }
    
    public function ajax_debug_api() {
        check_ajax_referer('hbpt_debug_api', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error('Unauthorized');
        }
        
        $api_id = get_option('hbpt_api_id', '');
        $api_key = get_option('hbpt_api_key', '');
        $api_url = get_option('hbpt_api_url', '');
        
        $debug_info = array(
            'timestamp' => current_time('mysql'),
            'api_url' => $api_url,
            'api_id' => $api_id,
            'api_key_length' => strlen($api_key),
            'tests' => array()
        );
        
        // Test 1: api.php format (nieuwste HostBill versies)
        $params = array('api_id' => $api_id, 'api_key' => $api_key);
        $url1 = trailingslashit($api_url) . 'api.php?call=getCategories&' . http_build_query($params);
        
        $response1 = wp_remote_get($url1, array(
            'timeout' => 15,
            'sslverify' => false,
        ));
        
        $debug_info['tests']['api_php_format'] = array(
            'url' => $url1,
            'http_code' => wp_remote_retrieve_response_code($response1),
            'is_error' => is_wp_error($response1),
            'error_message' => is_wp_error($response1) ? $response1->get_error_message() : null,
            'body' => is_wp_error($response1) ? null : substr(wp_remote_retrieve_body($response1), 0, 500),
            'parsed' => null,
            'json_error' => null
        );
        
        if (!is_wp_error($response1)) {
            $body1 = wp_remote_retrieve_body($response1);
            $parsed1 = json_decode($body1, true);
            $debug_info['tests']['api_php_format']['parsed'] = $parsed1;
            $debug_info['tests']['api_php_format']['json_error'] = json_last_error_msg();
        }
        
        // Test 2: Modern format
        $url2 = trailingslashit($api_url) . 'api/order/getCategories?' . http_build_query($params);
        
        $response2 = wp_remote_get($url2, array(
            'timeout' => 15,
            'sslverify' => false,
        ));
        
        $debug_info['tests']['modern_format'] = array(
            'url' => $url2,
            'http_code' => wp_remote_retrieve_response_code($response2),
            'is_error' => is_wp_error($response2),
            'error_message' => is_wp_error($response2) ? $response2->get_error_message() : null,
            'body' => is_wp_error($response2) ? null : substr(wp_remote_retrieve_body($response2), 0, 500),
            'parsed' => null,
            'json_error' => null
        );
        
        if (!is_wp_error($response2)) {
            $body2 = wp_remote_retrieve_body($response2);
            $parsed2 = json_decode($body2, true);
            $debug_info['tests']['modern_format']['parsed'] = $parsed2;
            $debug_info['tests']['modern_format']['json_error'] = json_last_error_msg();
        }
        
        // Test 3: Old format
        $url3 = trailingslashit($api_url) . 'index.php?cmd=api&action=order&call=getCategories&' . http_build_query($params);
        
        $response3 = wp_remote_get($url3, array(
            'timeout' => 15,
            'sslverify' => false,
        ));
        
        $debug_info['tests']['legacy_format'] = array(
            'url' => $url3,
            'http_code' => wp_remote_retrieve_response_code($response3),
            'is_error' => is_wp_error($response3),
            'error_message' => is_wp_error($response3) ? $response3->get_error_message() : null,
            'body' => is_wp_error($response3) ? null : substr(wp_remote_retrieve_body($response3), 0, 500),
            'parsed' => null,
            'json_error' => null
        );
        
        if (!is_wp_error($response3)) {
            $body3 = wp_remote_retrieve_body($response3);
            $parsed3 = json_decode($body3, true);
            $debug_info['tests']['legacy_format']['parsed'] = $parsed3;
            $debug_info['tests']['legacy_format']['json_error'] = json_last_error_msg();
        }
        
        wp_send_json_success($debug_info);
    }
    
    public function ajax_get_products() {
        check_ajax_referer('hbpt_get_products', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error('Unauthorized');
        }
        
        $id = isset($_POST['id']) ? sanitize_text_field($_POST['id']) : '';
        
        $api = new HBPT_API();
        $products_data = $api->get_products($id ? $id : null);
        
        if (is_wp_error($products_data)) {
            wp_send_json_error($products_data->get_error_message());
        }
        
        if (empty($products_data['products'])) {
            wp_send_json_error('Geen producten gevonden');
        }
        
        wp_send_json_success(array('products' => $products_data['products']));
    }
    
    public function add_admin_menu() {
        add_menu_page(
            'HostBill Pricing Tables',
            'Pricing Tables',
            'manage_options',
            'hostbill-pricing-tables',
            array($this, 'render_settings_page'),
            'dashicons-grid-view',
            30
        );
    }
    
    public function register_settings() {
        register_setting('hbpt_settings', 'hbpt_api_id');
        register_setting('hbpt_settings', 'hbpt_api_key');
        register_setting('hbpt_settings', 'hbpt_api_url');
        register_setting('hbpt_settings', 'hbpt_discount_percentage');
        register_setting('hbpt_settings', 'hbpt_discount_code');
        register_setting('hbpt_settings', 'hbpt_product_order', array(
            'sanitize_callback' => array($this, 'sanitize_product_order')
        ));
        
        add_settings_section(
            'hbpt_api_settings',
            'HostBill API Instellingen',
            array($this, 'render_api_section'),
            'hbpt_settings'
        );
        
        add_settings_field(
            'hbpt_api_url',
            'API URL',
            array($this, 'render_api_url_field'),
            'hbpt_settings',
            'hbpt_api_settings'
        );
        
        add_settings_field(
            'hbpt_api_id',
            'API ID',
            array($this, 'render_api_id_field'),
            'hbpt_settings',
            'hbpt_api_settings'
        );
        
        add_settings_field(
            'hbpt_api_key',
            'API Key',
            array($this, 'render_api_key_field'),
            'hbpt_settings',
            'hbpt_api_settings'
        );
        
        // Kortingen sectie
        add_settings_section(
            'hbpt_discount_settings',
            'Korting Instellingen',
            array($this, 'render_discount_section'),
            'hbpt_settings'
        );
        
        add_settings_field(
            'hbpt_discount_code',
            'Kortingscode',
            array($this, 'render_discount_code_field'),
            'hbpt_settings',
            'hbpt_discount_settings'
        );
        
        add_settings_field(
            'hbpt_discount_percentage',
            'Kortingspercentage',
            array($this, 'render_discount_percentage_field'),
            'hbpt_settings',
            'hbpt_discount_settings'
        );
        
        // Product volgorde sectie
        add_settings_section(
            'hbpt_order_settings',
            'Product Volgorde',
            array($this, 'render_order_section'),
            'hbpt_settings'
        );
        
        add_settings_field(
            'hbpt_product_order',
            'Product Volgorde',
            array($this, 'render_product_order_field'),
            'hbpt_settings',
            'hbpt_order_settings'
        );
    }
    
    public function render_api_section() {
        echo '<p>Voer hier je HostBill API credentials in. Je kunt deze vinden in je HostBill admin panel onder Settings → API.</p>';
    }
    
    public function render_api_url_field() {
        $value = get_option('hbpt_api_url', '');
        echo '<input type="url" name="hbpt_api_url" value="' . esc_attr($value) . '" class="regular-text" placeholder="https://jouwdomein.com/admin">';
        echo '<p class="description">De basis URL van je HostBill installatie (zonder trailing slash)</p>';
    }
    
    public function render_api_id_field() {
        $value = get_option('hbpt_api_id', '');
        echo '<input type="text" name="hbpt_api_id" value="' . esc_attr($value) . '" class="regular-text">';
        echo '<p class="description">Je HostBill API ID</p>';
    }
    
    public function render_api_key_field() {
        $value = get_option('hbpt_api_key', '');
        echo '<input type="password" name="hbpt_api_key" value="' . esc_attr($value) . '" class="regular-text">';
        echo '<p class="description">Je HostBill API Key (wordt veilig opgeslagen)</p>';
    }
    
    public function render_discount_section() {
        echo '<p>Stel een kortingscode en percentage in om korting te tonen op alle producten. De oude prijs wordt doorgestreept weergegeven.</p>';
    }
    
    public function render_discount_code_field() {
        $value = get_option('hbpt_discount_code', '');
        echo '<input type="text" name="hbpt_discount_code" value="' . esc_attr($value) . '" class="regular-text" placeholder="WELKOM2024">';
        echo '<p class="description">Laat leeg om geen korting te tonen. Alleen voor weergave doeleinden.</p>';
    }
    
    public function render_discount_percentage_field() {
        $value = get_option('hbpt_discount_percentage', '');
        echo '<input type="number" name="hbpt_discount_percentage" value="' . esc_attr($value) . '" min="0" max="100" step="1" class="small-text"> %';
        echo '<p class="description">Kortingspercentage (bijv. 20 voor 20% korting)</p>';
    }
    
    public function render_order_section() {
        echo '<p>Bepaal de volgorde waarin producten worden weergegeven. Sleep de producten in de gewenste volgorde.</p>';
    }
    
    public function render_product_order_field() {
        $api = new HBPT_API();
        $products_data = $api->get_products();
        
        if (is_wp_error($products_data) || empty($products_data['products'])) {
            echo '<p class="description" style="color: #d63638;">Eerst API credentials instellen om producten te zien.</p>';
            return;
        }
        
        echo '<div id="hbpt-product-order-container">';
        echo '<p class="description">Sleep de producten om de volgorde aan te passen:</p>';
        
        $saved_order = json_decode(get_option('hbpt_product_order', '{}'), true);
        $order = isset($saved_order['']) ? $saved_order[''] : array();
        
        // Sorteer producten op basis van opgeslagen volgorde
        $products = $products_data['products'];
        if (!empty($order)) {
            usort($products, function($a, $b) use ($order) {
                $indexA = array_search($a['id'], $order);
                $indexB = array_search($b['id'], $order);
                if ($indexA === false) $indexA = 999;
                if ($indexB === false) $indexB = 999;
                return $indexA - $indexB;
            });
        }
        
        echo '<ul id="sortable-products" class="hbpt-sortable-list">';
        foreach ($products as $product) {
            // Alleen visible products tonen
            if (isset($product['visible']) && $product['visible'] == '1') {
                echo '<li class="hbpt-sortable-item" data-id="' . esc_attr($product['id']) . '">';
                echo '<span class="dashicons dashicons-menu"></span> ';
                echo '<strong>' . esc_html($product['name']) . '</strong> (ID: ' . esc_html($product['id']) . ')';
                echo '</li>';
            }
        }
        echo '</ul>';
        echo '<p class="description">Sleep de producten om de volgorde aan te passen. Sla de instellingen op om de wijzigingen toe te passen.</p>';
        echo '<input type="hidden" name="hbpt_product_order" id="hbpt_product_order" value="' . esc_attr(get_option('hbpt_product_order', '')) . '">';
        echo '</div>';
        
        // JavaScript voor drag & drop
        ?>
        <script>
        jQuery(document).ready(function($) {
            // Maak sortable
            $('#sortable-products').sortable({
                update: function(event, ui) {
                    updateProductOrder();
                }
            });
            
            function updateProductOrder() {
                var order = [];
                $('#sortable-products li').each(function() {
                    order.push($(this).data('id').toString());
                });
                
                var savedOrder = {'': order}; // Gebruik lege string als key voor alle producten
                $('#hbpt_product_order').val(JSON.stringify(savedOrder));
            }
        });
        </script>
        <style>
        .hbpt-sortable-list {
            list-style: none;
            padding: 0;
            margin: 0;
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .hbpt-sortable-item {
            padding: 12px 16px;
            border-bottom: 1px solid #f0f0f0;
            cursor: move;
            background: #fff;
            transition: all 0.2s;
        }
        .hbpt-sortable-item:hover {
            background: #f8f9fa;
        }
        .hbpt-sortable-item:last-child {
            border-bottom: none;
        }
        .hbpt-sortable-item .dashicons {
            color: #999;
            vertical-align: middle;
        }
        .ui-sortable-helper {
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            background: #fff;
        }
        </style>
        <?php
    }
    
    public function sanitize_product_order($value) {
        return wp_unslash($value);
    }
    
    public function render_settings_page() {
        if (!current_user_can('manage_options')) {
            return;
        }
        
        // Test API connectie
        $api = new HBPT_API();
        $test_connection = false;
        $connection_message = '';
        
        if (get_option('hbpt_api_id') && get_option('hbpt_api_key') && get_option('hbpt_api_url')) {
            // Clear cache voor test
            $api->clear_cache();
            
            $categories = $api->get_categories();
            if (!is_wp_error($categories)) {
                $test_connection = true;
                $connection_message = 'API connectie succesvol! ' . count($categories['categories']) . ' categorieën gevonden.';
            } else {
                $connection_message = 'API connectie mislukt: ' . $categories->get_error_message();
            }
        }
        
        ?>
        <div class="wrap hbpt-admin-wrap">
            <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
            
            <?php if (isset($_GET['settings-updated'])) : ?>
                <div class="notice notice-success is-dismissible">
                    <p>Instellingen opgeslagen!</p>
                </div>
            <?php endif; ?>
            
            <?php if (isset($_GET['cache-cleared'])) : ?>
                <div class="notice notice-success is-dismissible">
                    <p>Cache succesvol gewist!</p>
                </div>
            <?php endif; ?>
            
            <div class="hbpt-admin-content">
                <div class="hbpt-admin-main">
                    <div class="hbpt-card">
                        <h2>API Configuratie</h2>
                        
                        <?php if (!empty($connection_message)) : ?>
                            <div class="notice notice-<?php echo $test_connection ? 'success' : 'error'; ?> inline">
                                <p><?php echo esc_html($connection_message); ?></p>
                            </div>
                        <?php endif; ?>
                        
                        <form method="post" action="options.php">
                            <?php
                            settings_fields('hbpt_settings');
                            do_settings_sections('hbpt_settings');
                            submit_button('Instellingen Opslaan');
                            ?>
                        </form>
                    </div>
                    
                    <div class="hbpt-card">
                        <h2>Cache Beheer</h2>
                        <p>De plugin cached API responses voor 1 uur om de laadtijd te verbeteren. Wis de cache als je wijzigingen hebt gemaakt in HostBill.</p>
                        <form method="post" action="<?php echo admin_url('admin-post.php'); ?>">
                            <input type="hidden" name="action" value="hbpt_clear_cache">
                            <?php wp_nonce_field('hbpt_clear_cache', 'hbpt_cache_nonce'); ?>
                            <?php submit_button('Cache Wissen', 'secondary', 'submit', false); ?>
                        </form>
                    </div>
                    
                    <?php if (get_option('hbpt_api_id') && get_option('hbpt_api_key') && get_option('hbpt_api_url')) : ?>
                    <div class="hbpt-card">
                        <h2>🔍 API Debug</h2>
                        <p>Test je API connectie en bekijk de raw response van HostBill.</p>
                        
                        <button type="button" id="hbpt-test-api" class="button">Test API Connectie</button>
                        
                        <div id="hbpt-debug-result" style="margin-top: 15px; display: none;">
                            <h3>API Response:</h3>
                            <div style="background: #1e1e1e; color: #d4d4d4; padding: 15px; border-radius: 4px; overflow-x: auto; max-height: 400px;">
                                <pre id="hbpt-debug-output" style="margin: 0; font-family: 'Courier New', monospace; font-size: 12px;"></pre>
                            </div>
                        </div>
                        
                        <script>
                        jQuery(document).ready(function($) {
                            $('#hbpt-test-api').on('click', function() {
                                var $button = $(this);
                                var $result = $('#hbpt-debug-result');
                                var $output = $('#hbpt-debug-output');
                                
                                $button.prop('disabled', true).text('Bezig met testen...');
                                $result.hide();
                                
                                $.ajax({
                                    url: ajaxurl,
                                    type: 'POST',
                                    data: {
                                        action: 'hbpt_debug_api',
                                        nonce: '<?php echo wp_create_nonce('hbpt_debug_api'); ?>'
                                    },
                                    success: function(response) {
                                        $output.text(JSON.stringify(response, null, 2));
                                        $result.show();
                                        $button.prop('disabled', false).text('Test API Connectie');
                                    },
                                    error: function(xhr, status, error) {
                                        $output.text('AJAX Error: ' + error + '\n\nStatus: ' + status);
                                        $result.show();
                                        $button.prop('disabled', false).text('Test API Connectie');
                                    }
                                });
                            });
                        });
                        </script>
                    </div>
                    <?php endif; ?>
                </div>
                
                <div class="hbpt-admin-sidebar">
                    <div class="hbpt-card">
                        <h2>Shortcode Gebruik</h2>
                        <p>Gebruik de volgende shortcode om een pricing table weer te geven:</p>
                        <code>[hostbill_pricing category_id="1"]</code>
                        
                        <h3 style="margin-top: 20px;">Beschikbare Parameters:</h3>
                        <ul style="list-style: disc; padding-left: 20px;">
                            <li><strong>category_id</strong> - ID van de productcategorie (verplicht)</li>
                            <li><strong>popular</strong> - ID van het populaire product (optioneel)</li>
                            <li><strong>columns</strong> - Aantal kolommen (2, 3, 4) (standaard: 3)</li>
                            <li><strong>style</strong> - Style variant (modern, minimal) (standaard: modern)</li>
                        </ul>
                        
                        <h3 style="margin-top: 20px;">Voorbeelden:</h3>
                        <code>[hostbill_pricing category_id="1" popular="5"]</code><br><br>
                        <code>[hostbill_pricing category_id="2" columns="4"]</code><br><br>
                        <code>[hostbill_pricing category_id="1" style="minimal"]</code>
                    </div>
                    
                    <div class="hbpt-card">
                        <h2>📚 Documentatie</h2>
                        <p>Voor meer informatie over de HostBill API, bezoek:</p>
                        <a href="https://api2.hostbillapp.com/services/getProducts.html" target="_blank" class="button">API Documentatie</a>
                    </div>
                    
                    <div class="hbpt-card">
                        <h2>💡 Support</h2>
                        <p>Heb je hulp nodig? Neem contact op met PC Patrol support.</p>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
    
    public function clear_cache() {
        check_admin_referer('hbpt_clear_cache', 'hbpt_cache_nonce');
        
        if (!current_user_can('manage_options')) {
            wp_die('Unauthorized');
        }
        
        $api = new HBPT_API();
        $api->clear_cache();
        
        wp_redirect(add_query_arg('cache-cleared', '1', admin_url('admin.php?page=hostbill-pricing-tables')));
        exit;
    }
}

new HBPT_Admin();
