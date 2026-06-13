<?php
/**
 * USAePay API - Example Usage
 */

require_once 'usaepay.class.php';

// Configuration
$config = [
    'apiKey' => 'your_api_key_here',
    'apiPin' => 'your_api_pin_here'
];

$environment = 'test';

// ==================== EXAMPLE 1: Sale Transaction ====================
try {
    echo "=== Example 1: Sale Transaction ===\n\n";
    
    $usaepay = new USAePayAPI($config, $environment);
    
    $response = $usaepay->runTransaction([
        'command'     => 'sale',
        'amount'      => '199.99',
        'credit_card' => [
            'number'     => '4111111111111111',
            'expiry'     => '12/30',
            'cvc'        => '999',
            'cardholder' => 'John Doe'
        ],
        'billing' => [
            'firstName'  => 'John',
            'lastName'   => 'Doe',
            'street'     => '123 Main Street',
            'city'       => 'Anytown',
            'state'      => 'CA',
            'postalCode' => '90210',
            'country'    => 'US',
            'email'      => 'john.doe@example.com',
            'phone'      => '555-123-4567'
        ],
        'invoice'     => 'ORDER-' . time(),
        'description' => 'Premium Product Purchase'
    ]);
    
    if ($response['success']) {
        echo "✓ Payment Approved!\n";
        echo "  RefNum: " . $response['refnum'] . "\n";
        echo "  Transaction Key: " . $response['trans_key'] . "\n";
        echo "  Auth Amount: $" . $response['auth_amount'] . "\n";
        echo "  Auth Code: " . $response['auth_code'] . "\n\n";
    } else {
        echo "✗ Payment Declined\n";
        echo "  Error: " . $response['error'] . "\n";
        echo "  Error Code: " . $response['error_code'] . "\n\n";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n\n";
}

// ==================== EXAMPLE 2: Auth Only + Capture ====================
try {
    echo "=== Example 2: Auth Only + Capture ===\n\n";
    
    $usaepay = new USAePayAPI($config, $environment);
    
    // Authorize only
    $auth = $usaepay->runTransaction([
        'command' => 'authonly',
        'amount'  => '500.00',
        'credit_card' => [
            'number'     => '4111111111111111',
            'expiry'     => '12/30',
            'cvc'        => '999',
            'cardholder' => 'Jane Smith'
        ],
        'invoice' => 'AUTH-' . time()
    ]);
    
    if ($auth['success']) {
        $transKey = $auth['trans_key'];
        echo "✓ Authorized (not captured)\n";
        echo "  Transaction Key: $transKey\n";
        
        // Capture the auth
        $capture = $usaepay->captureTransaction($transKey);
        if ($capture['success']) {
            echo "✓ Capture Successful!\n\n";
        } else {
            echo "✗ Capture Failed: " . $capture['error'] . "\n\n";
        }
    } else {
        echo "✗ Authorization Failed: " . $auth['error'] . "\n\n";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n\n";
}

// ==================== EXAMPLE 3: Refund ====================
try {
    echo "=== Example 3: Refund Transaction ===\n\n";
    
    $usaepay = new USAePayAPI($config, $environment);
    
    $transKey = 'your_transaction_key_here';
    
    // Full refund
    $response = $usaepay->refundTransaction($transKey);
    
    // Or partial refund
    // $response = $usaepay->refundTransaction($transKey, '50.00');
    
    if ($response['success']) {
        echo "✓ Refund Processed!\n";
        echo "  Refund RefNum: " . $response['refnum'] . "\n\n";
    } else {
        echo "✗ Refund Failed: " . $response['error'] . "\n\n";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n\n";
}

// ==================== EXAMPLE 4: Void ====================
try {
    echo "=== Example 4: Void Transaction ===\n\n";
    
    $usaepay = new USAePayAPI($config, $environment);
    
    $transKey = 'your_transaction_key_here';
    
    $response = $usaepay->voidTransaction($transKey);
    
    if ($response['success']) {
        echo "✓ Transaction Voided!\n\n";
    } else {
        echo "✗ Void Failed: " . $response['error'] . "\n\n";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n\n";
}

// ==================== EXAMPLE 5: Customer Management ====================
try {
    echo "=== Example 5: Customer Management ===\n\n";
    
    $usaepay = new USAePayAPI($config, $environment);
    
    // Create customer
    $customer = $usaepay->createCustomer([
        'firstName' => 'Robert',
        'lastName'  => 'Johnson',
        'email'     => 'robert.johnson@example.com',
        'phone'     => '555-987-6543',
        'billing'   => [
            'street'     => '789 Pine Road',
            'city'       => 'Portland',
            'state'      => 'OR',
            'postalCode' => '97201',
            'country'    => 'US'
        ]
    ]);
    
    if (isset($customer['key'])) {
        echo "✓ Customer Created!\n";
        echo "  Customer Key: " . $customer['key'] . "\n";
        
        // Add payment method
        $paymentMethod = $usaepay->addPaymentMethod($customer['key'], [
            'credit_card' => [
                'number'     => '4111111111111111',
                'expiry'     => '12/30',
                'cvc'        => '999',
                'cardholder' => 'Robert Johnson'
            ]
        ]);
        
        echo "✓ Payment Method Added!\n\n";
    } else {
        echo "✗ Customer Creation Failed\n\n";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n\n";
}

// ==================== EXAMPLE 6: Get Transaction ====================
try {
    echo "=== Example 6: Get Transaction Details ===\n\n";
    
    $usaepay = new USAePayAPI($config, $environment);
    
    $transKey = 'your_transaction_key_here';
    
    $transaction = $usaepay->getTransaction($transKey);
    
    echo "Transaction Details:\n";
    echo "  Result: " . $transaction['result'] . "\n";
    echo "  RefNum: " . $transaction['refnum'] . "\n";
    echo "  Amount: $" . $transaction['auth_amount'] . "\n\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n\n";
}

echo "=== End of Examples ===\n";
?>
