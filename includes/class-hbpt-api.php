<?php

if (!defined('ABSPATH')) {
    exit;
}

class HBPT_API {
    
    private $api_id;
    private $api_key;
    private $api_url;
    
    public function __construct() {
        $this->api_id = get_option('hbpt_api_id', '');
        $this->api_key = get_option('hbpt_api_key', '');
        $this->api_url = get_option('hbpt_api_url', '');
    }
    
    /**
     * Haal producten op uit HostBill API
     *
     * @param int $id Product group ID om te filteren (optioneel)
     * @return array|WP_Error
     */
    public function get_products($id = null) {
        if (empty($this->api_id) || empty($this->api_key) || empty($this->api_url)) {
            return new WP_Error('missing_credentials', 'HostBill API credentials zijn niet ingesteld.');
        }
        
        // Check cache eerst
        $cache_key = 'hbpt_products_' . md5($id);
        $cached_data = get_transient($cache_key);
        
        if (false !== $cached_data) {
            return $cached_data;
        }
        
        $params = array(
            'api_id' => $this->api_id,
            'api_key' => $this->api_key,
        );
        
        if ($id !== null) {
            $params['id'] = $id;
        }
        
        // Gebruik alleen api.php format voor jouw HostBill
        $url = trailingslashit($this->api_url) . 'api.php?call=getProducts&' . http_build_query($params);
        
        $response = wp_remote_get($url, array(
            'timeout' => 15,
            'sslverify' => false,
        ));
        
        if (is_wp_error($response)) {
            return $response;
        }
        
        $http_code = wp_remote_retrieve_response_code($response);
        
        if ($http_code !== 200) {
            return new WP_Error('http_error', 'HTTP error ' . $http_code);
        }
        
        $body = wp_remote_retrieve_body($response);
        
        // Strip eventuele HTML/PHP errors of whitespace voor de JSON
        $body = trim($body);
        
        // Als response met HTML begint, return error
        if (strpos($body, '<') === 0 || strpos($body, '<!DOCTYPE') !== false) {
            return new WP_Error('html_response', 'Server returned HTML instead of JSON');
        }
        
        // Verwijder BOM en andere invisible characters
        $body = preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $body);
        $body = str_replace("\xEF\xBB\xBF", '', $body); // UTF-8 BOM
        
        // Debug: log de response
        if (defined('WP_DEBUG') && WP_DEBUG) {
            error_log('HostBill API Response: ' . substr($body, 0, 500));
        }
        
        // Probeer JSON te decoderen
        $data = json_decode($body, true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            return new WP_Error(
                'invalid_json', 
                'Ongeldige JSON response van HostBill API. Error: ' . json_last_error_msg() . '. Response: ' . substr($body, 0, 200)
            );
        }
        
        // Check of response een error bevat
        if (isset($data['error']) && !empty($data['error'])) {
            return new WP_Error('api_error', 'HostBill API error: ' . implode(', ', $data['error']));
        }
        
        // Check of we products hebben
        if (!isset($data['products'])) {
            return new WP_Error('no_products_field', 'Response bevat geen products veld');
        }
        
        // Converteer products object naar array als het een object is
        if (is_object($data['products'])) {
            $data['products'] = (array) $data['products'];
        }
        
        // Filter alleen visible products (visible = "1")
        if ($id !== null && isset($data['products'])) {
            $filtered = array();
            foreach ($data['products'] as $product) {
                if (isset($product['visible']) && $product['visible'] == '1') {
                    $filtered[] = $product;
                }
            }
            $data['products'] = $filtered;
        }
        
        // Cache voor 1 uur
        set_transient($cache_key, $data, HOUR_IN_SECONDS);
        
        return $data;
    }
    
    /**
     * Haal product groups op (gebruikt getProducts zonder filter)
     *
     * @return array|WP_Error
     */
    public function get_categories() {
        // Test gewoon of de API werkt door alle producten op te halen
        if (empty($this->api_id) || empty($this->api_key) || empty($this->api_url)) {
            return new WP_Error('missing_credentials', 'HostBill API credentials zijn niet ingesteld.');
        }
        
        // Roep get_products ZONDER parameter aan
        $params = array(
            'api_id' => $this->api_id,
            'api_key' => $this->api_key,
        );
        
        $url = trailingslashit($this->api_url) . 'api.php?call=getProducts&' . http_build_query($params);
        
        $response = wp_remote_get($url, array(
            'timeout' => 15,
            'sslverify' => false,
        ));
        
        if (is_wp_error($response)) {
            return $response;
        }
        
        $body = wp_remote_retrieve_body($response);
        $body = trim($body);
        
        $data = json_decode($body, true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            return new WP_Error('invalid_json', 'Ongeldige JSON response. Error: ' . json_last_error_msg());
        }
        
        if (isset($data['error']) && !empty($data['error'])) {
            return new WP_Error('api_error', 'HostBill API error: ' . implode(', ', $data['error']));
        }
        
        if (!isset($data['products'])) {
            return new WP_Error('no_products', 'Geen products veld in response');
        }
        
        // Maak fake categories response
        return array('categories' => array(array('id' => '', 'name' => 'Alle Producten')));
    }
    
    /**
     * Clear alle API cache
     */
    public function clear_cache() {
        global $wpdb;
        
        $wpdb->query(
            "DELETE FROM {$wpdb->options} 
            WHERE option_name LIKE '_transient_hbpt_%' 
            OR option_name LIKE '_transient_timeout_hbpt_%'"
        );
    }
}
