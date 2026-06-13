<?php
/**
 * USAePay REST API PHP Wrapper Class
 * 
 * A simple, lightweight PHP library for integrating USAePay Payment Gateway.
 * 
 * Developed by: WebZeto (webzeto.com) & Shahzad Mirza (shahzadmirza.com)
 * 
 * @author Shahzad Mirza
 * @website https://webzeto.com
 * @portfolio https://shahzadmirza.com
 * @version 1.0.0
 * @license MIT
 */

class USAePayAPI {

    /**
     * Configuration Constants
     */
    const TEST_API_ENDPOINT = 'https://sandbox.usaepay.com/api/v2/';
    const PRODUCTION_API_ENDPOINT = 'https://api.usaepay.com/api/v2/';

    /**
     * Merchant Configuration
     */
    private $apiKey;
    private $apiPin;
    private $apiEndpoint;
    private $environment;

    /**
     * Constructor
     * 
     * @param array $config Configuration array
     * @param string $environment 'test' or 'production'
     */
    public function __construct($config = [], $environment = 'test') {
        $this->environment = strtolower($environment);
        
        $this->apiEndpoint = ($this->environment === 'production') 
            ? self::PRODUCTION_API_ENDPOINT 
            : self::TEST_API_ENDPOINT;
        
        $this->apiKey = isset($config['apiKey']) ? $config['apiKey'] : '';
        $this->apiPin = isset($config['apiPin']) ? $config['apiPin'] : '';
    }
    
    /**
     * Process a transaction (sale/auth)
     */
    public function runTransaction($params) {
        $endpoint = 'transactions';
        
        $transactionData = [
            'command' => isset($params['command']) ? $params['command'] : 'sale',
            'amount'  => isset($params['amount']) ? $params['amount'] : '0.00'
        ];
        
        // Add credit card info
        if (isset($params['credit_card'])) {
            $transactionData['credit_card'] = [
                'number'     => isset($params['credit_card']['number']) ? $params['credit_card']['number'] : '',
                'expiry'     => isset($params['credit_card']['expiry']) ? $params['credit_card']['expiry'] : '',
                'cvc2'       => isset($params['credit_card']['cvc']) ? $params['credit_card']['cvc'] : '',
                'cardholder' => isset($params['credit_card']['cardholder']) ? $params['credit_card']['cardholder'] : ''
            ];
        }
        
        // Add billing info
        if (isset($params['billing'])) {
            $transactionData['billing'] = [
                'firstname'  => isset($params['billing']['firstName']) ? $params['billing']['firstName'] : '',
                'lastname'   => isset($params['billing']['lastName']) ? $params['billing']['lastName'] : '',
                'street'     => isset($params['billing']['street']) ? $params['billing']['street'] : '',
                'city'       => isset($params['billing']['city']) ? $params['billing']['city'] : '',
                'state'      => isset($params['billing']['state']) ? $params['billing']['state'] : '',
                'postalcode' => isset($params['billing']['postalCode']) ? $params['billing']['postalCode'] : '',
                'country'    => isset($params['billing']['country']) ? $params['billing']['country'] : 'US',
                'email'      => isset($params['billing']['email']) ? $params['billing']['email'] : '',
                'phone'      => isset($params['billing']['phone']) ? $params['billing']['phone'] : ''
            ];
        }
        
        // Add invoice/reference
        if (isset($params['invoice'])) {
            $transactionData['invoice'] = $params['invoice'];
        }
        
        // Add description
        if (isset($params['description'])) {
            $transactionData['description'] = $params['description'];
        }
        
        return $this->makeRequest('POST', $endpoint, $transactionData);
    }
    
    /**
     * Get transaction details
     */
    public function getTransaction($transactionKey) {
        $endpoint = 'transactions/' . $transactionKey;
        return $this->makeRequest('GET', $endpoint);
    }
    
    /**
     * Void a transaction
     */
    public function voidTransaction($transactionKey, $amount = null) {
        $endpoint = 'transactions';
        
        $voidData = [
            'command'        => 'void',
            'trans_key'      => $transactionKey
        ];
        
        if ($amount !== null) {
            $voidData['amount'] = $amount;
        }
        
        return $this->makeRequest('POST', $endpoint, $voidData);
    }
    
    /**
     * Refund a transaction
     */
    public function refundTransaction($transactionKey, $amount = null) {
        $endpoint = 'transactions';
        
        $refundData = [
            'command'        => 'credit',
            'trans_key'      => $transactionKey
        ];
        
        if ($amount !== null) {
            $refundData['amount'] = $amount;
        }
        
        return $this->makeRequest('POST', $endpoint, $refundData);
    }
    
    /**
     * Adjust (capture) a preauth transaction
     */
    public function captureTransaction($transactionKey, $amount = null) {
        $endpoint = 'transactions';
        
        $captureData = [
            'command'        => 'capture',
            'trans_key'      => $transactionKey
        ];
        
        if ($amount !== null) {
            $captureData['amount'] = $amount;
        }
        
        return $this->makeRequest('POST', $endpoint, $captureData);
    }
    
    /**
     * Create a customer
     */
    public function createCustomer($params) {
        $endpoint = 'customers';
        
        $customerData = [
            'firstname' => isset($params['firstName']) ? $params['firstName'] : '',
            'lastname'  => isset($params['lastName']) ? $params['lastName'] : '',
            'email'     => isset($params['email']) ? $params['email'] : '',
            'phone'     => isset($params['phone']) ? $params['phone'] : ''
        ];
        
        if (isset($params['billing'])) {
            $customerData['billing'] = [
                'street'     => isset($params['billing']['street']) ? $params['billing']['street'] : '',
                'city'       => isset($params['billing']['city']) ? $params['billing']['city'] : '',
                'state'      => isset($params['billing']['state']) ? $params['billing']['state'] : '',
                'postalcode' => isset($params['billing']['postalCode']) ? $params['billing']['postalCode'] : '',
                'country'    => isset($params['billing']['country']) ? $params['billing']['country'] : 'US'
            ];
        }
        
        return $this->makeRequest('POST', $endpoint, $customerData);
    }
    
    /**
     * Get customer
     */
    public function getCustomer($customerKey) {
        $endpoint = 'customers/' . $customerKey;
        return $this->makeRequest('GET', $endpoint);
    }
    
    /**
     * Add payment method to customer
     */
    public function addPaymentMethod($customerKey, $params) {
        $endpoint = 'customers/' . $customerKey . '/paymentmethods';
        
        $paymentMethodData = [];
        
        if (isset($params['credit_card'])) {
            $paymentMethodData['credit_card'] = [
                'number'     => isset($params['credit_card']['number']) ? $params['credit_card']['number'] : '',
                'expiry'     => isset($params['credit_card']['expiry']) ? $params['credit_card']['expiry'] : '',
                'cvc2'       => isset($params['credit_card']['cvc']) ? $params['credit_card']['cvc'] : '',
                'cardholder' => isset($params['credit_card']['cardholder']) ? $params['credit_card']['cardholder'] : ''
            ];
        }
        
        return $this->makeRequest('POST', $endpoint, $paymentMethodData);
    }
    
    /**
     * Generate the USAePay API authentication token.
     *
     * USAePay requires a seeded SHA-256 hash rather than a plain
     * "apikey:pin" Basic credential:
     *   prehash = apikey + seed + apipin
     *   apihash = "s2/" + seed + "/" + sha256(prehash)
     *   token   = base64(apikey + ":" + apihash)
     *
     * @return string Base64 encoded credential for the Authorization header
     */
    private function generateAuthToken() {
        $seed = bin2hex(random_bytes(16));
        $prehash = $this->apiKey . $seed . $this->apiPin;
        $apiHash = 's2/' . $seed . '/' . hash('sha256', $prehash);
        return base64_encode($this->apiKey . ':' . $apiHash);
    }
    
    /**
     * Make API request
     */
    private function makeRequest($method, $endpoint, $data = null) {
        if (empty($this->apiKey)) {
            throw new Exception('API Key is required');
        }
        
        $url = $this->apiEndpoint . $endpoint;
        
        $headers = [
            'Content-Type: application/json',
            'Authorization: Basic ' . $this->generateAuthToken(),
            'User-Agent: WebZeto-USAePay-PHP/1.0.0'
        ];
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        
        if ($method === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);
        
        if ($curlError) {
            throw new Exception('cURL Error: ' . $curlError);
        }
        
        $responseData = json_decode($response, true);
        
        if ($httpCode >= 200 && $httpCode < 300) {
            return $this->normalizeResponse($responseData, true);
        } else {
            $errorMessage = isset($responseData['error']) ? $responseData['error'] : 'API Error';
            throw new Exception(sprintf('USAePay API Error (%d): %s', $httpCode, $errorMessage));
        }
    }
    
    /**
     * Normalize response
     */
    private function normalizeResponse($responseData, $success) {
        return [
            'success'         => $success && isset($responseData['result']) && $responseData['result'] === 'A',
            'result'          => isset($responseData['result']) ? $responseData['result'] : '',
            'result_code'     => isset($responseData['result_code']) ? $responseData['result_code'] : '',
            'refnum'          => isset($responseData['refnum']) ? $responseData['refnum'] : '',
            'trans_key'       => isset($responseData['trans_key']) ? $responseData['trans_key'] : '',
            'auth_amount'     => isset($responseData['auth_amount']) ? $responseData['auth_amount'] : '',
            'auth_code'       => isset($responseData['auth_code']) ? $responseData['auth_code'] : '',
            'error'           => isset($responseData['error']) ? $responseData['error'] : '',
            'error_code'      => isset($responseData['error_code']) ? $responseData['error_code'] : '',
            'raw_response'    => $responseData
        ];
    }
}
?>
