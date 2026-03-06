<?php

if (!defined('ABSPATH')) {
    exit;
}

class HBPT_Shortcode {

    public function __construct() {
        add_shortcode('hostbill_pricing', array($this, 'render_shortcode'));
    }

    /**
     * Render pricing table shortcode
     *
     * @param array $atts Shortcode attributes
     * @return string
     */
    public function render_shortcode($atts) {
        $atts = shortcode_atts(array(
            'id'          => '',
            'category_id' => '', // Backwards compatibility
            'popular'     => '',
            'columns'     => '3',
            'style'       => 'modern',
            'currency'    => '€',
        ), $atts, 'hostbill_pricing');

        // Backwards compatibility
        if (empty($atts['id']) && !empty($atts['category_id'])) {
            $atts['id'] = $atts['category_id'];
        }

        $api = new HBPT_API();
        $products_data = $api->get_products($atts['id'] ? $atts['id'] : null);

        if (is_wp_error($products_data)) {
            return '<div class="hbpt-error">Fout bij het ophalen van producten: ' . esc_html($products_data->get_error_message()) . '</div>';
        }

        if (empty($products_data['products'])) {
            return '<div class="hbpt-error">Geen visible producten gevonden.</div>';
        }

        $products = $products_data['products'];
        $popular_id = $atts['popular'];

        ob_start();
        $this->render_pricing_table($products, $popular_id, $atts);
        return ob_get_clean();
    }

    /**
     * Render de pricing table HTML
     */
    private function render_pricing_table($products, $popular_id, $atts) {
        $columns  = max(2, min(4, intval($atts['columns'])));
        $style    = sanitize_text_field($atts['style']);
        $currency = $atts['currency'];
        $id       = $atts['id'];

        // Korting instellingen
        $discount_code       = get_option('hbpt_discount_code', '');
        $discount_percentage = floatval(get_option('hbpt_discount_percentage', 0));
        $has_discount        = !empty($discount_code) && $discount_percentage > 0;

        // Product volgorde
        $product_order = json_decode(get_option('hbpt_product_order', '{}'), true);
        $group_order   = isset($product_order[$id]) ? $product_order[$id] : array();

        if (!empty($group_order)) {
            usort($products, function($a, $b) use ($group_order) {
                $index_a = array_search($a['id'], $group_order);
                $index_b = array_search($b['id'], $group_order);
                if ($index_a === false) $index_a = 9999;
                if ($index_b === false) $index_b = 9999;
                return $index_a - $index_b;
            });
        }

        // Standaard 2e product als popular
        if (empty($popular_id) && count($products) >= 2) {
            $popular_id = $products[1]['id'];
        }

        ?>
        <div class="hbpt-pricing-table hbpt-style-<?php echo esc_attr($style); ?> hbpt-columns-<?php echo esc_attr($columns); ?><?php echo $has_discount ? ' hbpt-has-discount' : ''; ?>">

            <?php if ($has_discount) : ?>
                <div class="hbpt-discount-banner">
                    <div class="hbpt-discount-content">
                        <span class="hbpt-discount-icon">🎉</span>
                        <span class="hbpt-discount-text">
                            <strong><?php echo esc_html($discount_percentage); ?>% korting</strong> met code
                            <span class="hbpt-discount-code"><?php echo esc_html($discount_code); ?></span>
                        </span>
                    </div>
                </div>
            <?php endif; ?>

            <div class="hbpt-pricing-container">
                <?php foreach ($products as $product) :
                    $is_popular = ($popular_id && $product['id'] == $popular_id);
                    $price      = $this->get_product_price($product);
                    $features   = $this->get_product_features($product);

                    // Kortingsprijs berekening
                    $discounted_price = null;
                    if ($has_discount) {
                        $original_amount  = floatval(str_replace(',', '.', $price['amount'] . '.' . $price['decimal']));
                        $new_amount       = $original_amount - ($original_amount * ($discount_percentage / 100));
                        $discounted_price = array(
                            'amount'  => floor($new_amount),
                            'decimal' => str_pad(round(($new_amount - floor($new_amount)) * 100), 2, '0', STR_PAD_LEFT),
                        );
                    }
                ?>

                    <div class="hbpt-pricing-card<?php echo $is_popular ? ' hbpt-popular' : ''; ?>">

                        <?php if ($is_popular) : ?>
                            <div class="hbpt-popular-badge">
                                <svg width="12" height="12" viewBox="0 0 16 16" fill="none">
                                    <path d="M8 1L10.163 5.38L15 6.11L11.5 9.53L12.326 14.35L8 12.07L3.674 14.35L4.5 9.53L1 6.11L5.837 5.38L8 1Z" fill="currentColor"/>
                                </svg>
                                Meest gekozen
                            </div>
                        <?php endif; ?>

                        <!-- Header: plan naam -->
                        <div class="hbpt-card-header">
                            <h3 class="hbpt-product-name"><?php echo esc_html($product['name']); ?></h3>
                        </div>

                        <!-- Prijs -->
                        <div class="hbpt-card-pricing">
                            <?php if ($has_discount && $discounted_price) : ?>

                                <div class="hbpt-old-price">
                                    <span class="hbpt-currency"><?php echo esc_html($currency); ?></span>
                                    <span class="hbpt-price"><?php echo esc_html($price['amount']); ?></span>
                                    <?php if (!empty($price['decimal'])) : ?>
                                        <span class="hbpt-price-decimal">,<?php echo esc_html($price['decimal']); ?></span>
                                    <?php endif; ?>
                                </div>

                                <div class="hbpt-price-wrapper">
                                    <span class="hbpt-currency"><?php echo esc_html($currency); ?></span>
                                    <span class="hbpt-price"><?php echo esc_html($discounted_price['amount']); ?></span>
                                    <?php if (!empty($discounted_price['decimal'])) : ?>
                                        <span class="hbpt-price-decimal">,<?php echo esc_html($discounted_price['decimal']); ?></span>
                                    <?php endif; ?>
                                    <span class="hbpt-discount-badge">−<?php echo esc_html($discount_percentage); ?>%</span>
                                </div>

                            <?php else : ?>

                                <div class="hbpt-price-wrapper">
                                    <span class="hbpt-currency"><?php echo esc_html($currency); ?></span>
                                    <span class="hbpt-price"><?php echo esc_html($price['amount']); ?></span>
                                    <?php if (!empty($price['decimal'])) : ?>
                                        <span class="hbpt-price-decimal">,<?php echo esc_html($price['decimal']); ?></span>
                                    <?php endif; ?>
                                </div>

                            <?php endif; ?>

                            <div class="hbpt-billing-cycle"><?php echo esc_html($price['cycle']); ?></div>
                        </div>

                        <!-- Features -->
                        <?php if (!empty($features)) : ?>
                            <div class="hbpt-card-features">
                                <ul class="hbpt-features-list">
                                    <?php foreach ($features as $feature) : ?>
                                        <li class="hbpt-feature-item">
                                            <svg class="hbpt-check-icon" width="18" height="18" viewBox="0 0 20 20" fill="none">
                                                <circle cx="10" cy="10" r="10" fill="currentColor" opacity="0.12"/>
                                                <path d="M6 10L9 13L14 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                            <span><?php echo esc_html($feature); ?></span>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <!-- CTA -->
                        <div class="hbpt-card-footer">
                            <a href="<?php echo esc_url($this->get_order_url($product['id'], $discount_code)); ?>"
                               class="hbpt-button<?php echo $is_popular ? ' hbpt-button-popular' : ''; ?>">
                                Bestellen
                                <svg width="14" height="14" viewBox="0 0 16 16" fill="none" class="hbpt-arrow">
                                    <path d="M6 3L11 8L6 13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </a>
                        </div>

                    </div>

                <?php endforeach; ?>
            </div>

        </div>
        <?php
    }

    /**
     * Haal prijs informatie op van product
     */
    private function get_product_price($product) {
        $price_string = '0.00';
        $cycle        = 'per maand';

        if (isset($product['m']) && floatval($product['m']) > 0) {
            $price_string = $product['m'];
            $cycle        = 'per maand';
        } elseif (isset($product['q']) && floatval($product['q']) > 0) {
            $price_string = $product['q'];
            $cycle        = 'per kwartaal';
        } elseif (isset($product['s']) && floatval($product['s']) > 0) {
            $price_string = $product['s'];
            $cycle        = 'per half jaar';
        } elseif (isset($product['a']) && floatval($product['a']) > 0) {
            $price_string = $product['a'];
            $cycle        = 'per jaar';
        } elseif (isset($product['b']) && floatval($product['b']) > 0) {
            $price_string = $product['b'];
            $cycle        = 'per 2 jaar';
        } elseif (isset($product['t']) && floatval($product['t']) > 0) {
            $price_string = $product['t'];
            $cycle        = 'per 3 jaar';
        }

        $parts = explode('.', $price_string);

        return array(
            'amount'  => $parts[0],
            'decimal' => isset($parts[1]) ? $parts[1] : '00',
            'cycle'   => $cycle,
        );
    }

    /**
     * Haal product features op
     */
    private function get_product_features($product) {
        $features = array();

        if (!empty($product['description'])) {
            $description = $product['description'];

            if (preg_match_all('/<li>(.*?)<\/li>/is', $description, $matches)) {
                $features = array_map('strip_tags', $matches[1]);
                $features = array_map('trim', $features);
                $features = array_filter($features);
            }

            if (empty($features)) {
                $description_before_ul = preg_replace('/<ul>.*?<\/ul>/is', '', $description);
                $specs = explode('<br>', $description_before_ul);
                foreach ($specs as $spec) {
                    $spec = strip_tags(trim($spec));
                    if (!empty($spec)) {
                        $features[] = $spec;
                    }
                }
            }
        }

        if (empty($features) && !empty($product['configoptions'])) {
            foreach ($product['configoptions'] as $option) {
                if (!empty($option['name'])) {
                    $features[] = $option['name'];
                }
            }
        }

        if (empty($features)) {
            $features = array(
                'Onbeperkte bandbreedte',
                'Gratis SSL certificaat',
                '24/7 support',
                'Dagelijkse backups',
            );
        }

        return array_slice($features, 0, 10);
    }

    /**
     * Genereer order URL
     */
    private function get_order_url($product_id, $discount_code = '') {
        $api_url = get_option('hbpt_api_url', '');

        if (empty($api_url)) {
            return '#';
        }

        $url = 'https://my.pcpatrol.nl/?cmd=cart&action=add&id=&id=' . intval($product_id);

        if (!empty($discount_code)) {
            $url .= '&promocode=' . urlencode($discount_code);
        }

        return $url;
    }
}

new HBPT_Shortcode();
