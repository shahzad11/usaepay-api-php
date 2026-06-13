# USAePay REST API PHP Wrapper Class

A simple, lightweight **USAePay Payment Gateway PHP Wrapper Class** for US merchants.

> **What is it?** The USAePay PHP library is a dependency-free PHP wrapper for the USAePay REST API v2. It lets developers accept credit card payments (sale, auth, capture), manage customers in the vault, store payment methods, and process refunds and voids — with USAePay's seeded SHA-256 authentication handled automatically using only native PHP and cURL.

**Developed by:** [WebZeto](https://webzeto.com) & [Shahzad Mirza](https://shahzadmirza.com)

**Keywords:** USAePay PHP library, USAePay REST API v2 PHP, accept credit cards USA PHP, USAePay API wrapper, customer vault PHP, US payment gateway PHP.

---

## Table of Contents

- [Overview](#overview)
- [Requirements](#requirements)
- [Installation](#installation)
- [Getting Credentials](#getting-credentials)
- [Quick Start](#quick-start)
- [Usage Examples](#usage-examples)
- [API Reference](#api-reference)
- [Frequently Asked Questions](#frequently-asked-questions)
- [Support](#support)
- [More PHP Libraries](#more-php-libraries-by-shahzad-mirza)

---

## Overview

This library provides a clean interface to USAePay's REST API V2 for:
- Credit card payments (sale/auth/capture)
- Customer management
- Payment method storage
- Refunds and voids

### Key Features

- REST API V2 integration
- Customer vault storage
- Recurring billing ready
- No external dependencies

---

## Requirements

- PHP 5.6+ (PHP 7.4+ recommended)
- cURL extension enabled
- USAePay merchant account

---

## Installation

### Download

[Download USAePay API Wrapper](https://github.com/shahzad11/usaepay-api-php/archive/master.zip)

### Clone

```bash
git clone https://github.com/shahzad11/usaepay-api-php.git
```

### Include

```php
require_once 'usaepay.class.php';
```

---

## Getting Credentials

1. Sign up at [USAePay](https://www.usaepay.com/)
2. Access the Developer Console
3. Generate API Key and PIN

---

## Quick Start

```php
<?php
require_once 'usaepay.class.php';

$config = [
    'apiKey'  => 'your_api_key',
    'apiPin'  => 'your_api_pin'
];

$usaepay = new USAePayAPI($config, 'test');

// Process sale
$response = $usaepay->runTransaction([
    'command'     => 'sale',
    'amount'      => '99.99',
    'credit_card' => [
        'number'     => '4111111111111111',
        'expiry'     => '12/30',
        'cvc'        => '999',
        'cardholder' => 'John Doe'
    ],
    'billing' => [
        'firstName' => 'John',
        'lastName'  => 'Doe',
        'street'    => '123 Main St',
        'city'      => 'Anytown',
        'state'     => 'CA',
        'postalCode'=> '90210',
        'email'     => 'john@example.com'
    ],
    'invoice'     => 'ORDER-12345',
    'description' => 'Product Purchase'
]);

if ($response['success']) {
    echo "Approved! RefNum: " . $response['refnum'];
} else {
    echo "Declined: " . $response['error'];
}
?>
```

---

## Usage Examples

### Create Customer with Stored Card

```php
<?php
require_once 'usaepay.class.php';

$config = [
    'apiKey'  => 'your_api_key',
    'apiPin'  => 'your_api_pin'
];

$usaepay = new USAePayAPI($config, 'test');

// Create customer
$customer = $usaepay->createCustomer([
    'firstName' => 'Jane',
    'lastName'  => 'Smith',
    'email'     => 'jane@example.com',
    'phone'     => '555-1234',
    'billing'   => [
        'street'     => '456 Oak Ave',
        'city'       => 'Springfield',
        'state'      => 'IL',
        'postalCode' => '62701'
    ]
]);

// Add payment method
$paymentMethod = $usaepay->addPaymentMethod($customer['key'], [
    'credit_card' => [
        'number'     => '4111111111111111',
        'expiry'     => '12/30',
        'cvc'        => '999',
        'cardholder' => 'Jane Smith'
    ]
]);

echo "Payment method stored!";
?>
```

### Auth + Capture

```php
<?php
require_once 'usaepay.class.php';

$config = [
    'apiKey'  => 'your_api_key',
    'apiPin'  => 'your_api_pin'
];

$usaepay = new USAePayAPI($config, 'test');

// Authorize only
$auth = $usaepay->runTransaction([
    'command' => 'authonly',
    'amount'  => '500.00',
    'credit_card' => [
        'number'     => '4111111111111111',
        'expiry'     => '12/30',
        'cvc'        => '999',
        'cardholder' => 'John Doe'
    ]
]);

if ($auth['success']) {
    $transKey = $auth['trans_key'];
    echo "Authorized: $transKey\n";
    
    // Capture later
    $capture = $usaepay->captureTransaction($transKey);
    if ($capture['success']) {
        echo "Captured!\n";
    }
}
?>
```

---

## API Reference

### Class: `USAePayAPI`

#### Constructor

```php
$usaepay = new USAePayAPI(array $config, string $environment = 'test');
```

**Parameters:**
- `$config` - Array with: apiKey, apiPin
- `$environment` - 'test' or 'production'

#### Methods

##### `runTransaction(array $params)`
Process a transaction.

Required params:
- command (sale, authonly, credit, void)
- amount

Optional params:
- credit_card (array with number, expiry, cvc, cardholder)
- billing (array with firstName, lastName, street, city, state, postalCode, country, email, phone)
- invoice
- description

##### `getTransaction(string $transactionKey)`
Get transaction details.

##### `voidTransaction(string $transactionKey, float $amount = null)`
Void a transaction.

##### `refundTransaction(string $transactionKey, float $amount = null)`
Refund a transaction.

##### `captureTransaction(string $transactionKey, float $amount = null)`
Capture a pre-authorized transaction.

##### `createCustomer(array $params)`
Create a customer in the vault.

##### `getCustomer(string $customerKey)`
Get customer details.

##### `addPaymentMethod(string $customerKey, array $params)`
Add a payment method to a customer.

---

## Result Codes

| Code | Description |
|------|-------------|
| A | Approved |
| D | Declined |
| E | Error |
| P | Pending |

---

## Frequently Asked Questions

### What is the USAePay PHP library?
It is an open-source PHP wrapper class for the USAePay REST API v2 that lets you process credit card sales, authorizations and captures, manage customers in the vault, store payment methods, and issue refunds and voids.

### How does USAePay authentication work in this library?
USAePay requires a seeded hash credential rather than a plain key:pin. This library generates it automatically as `Basic base64(apikey : "s2/" + seed + "/" + sha256(apikey + seed + apipin))`, so you only supply your API Key and PIN.

### Does this library require Composer or external dependencies?
No. It is fully self-contained and only requires the native PHP `curl`, `json`, and `hash` extensions. There are zero Composer packages to install.

### Is it compatible with PHP 8?
Yes. The library runs on PHP 5.6 through PHP 8.x.

### Can I store cards for repeat customers?
Yes. Use `createCustomer()` to add a customer to the vault and `addPaymentMethod()` to securely store a card on that customer for future charges.

### How do I switch from the sandbox to production?
Pass `'production'` as the second constructor argument: `new USAePayAPI($config, 'production')`. Use `'test'` for the sandbox endpoint.

---

## Support

- **Website**: [WebZeto.com](https://webzeto.com)
- **Portfolio**: [ShahzadMirza.com](https://shahzadmirza.com)
- **GitHub Issues**: [Report bugs](https://github.com/shahzad11/usaepay-api-php/issues)

---

## More PHP Libraries by Shahzad Mirza

Explore other free, open-source PHP libraries and developer tools maintained by Shahzad Mirza:

| Library | Description | Repository |
|---------|-------------|------------|
| **CyberSource REST API PHP Wrapper** | Accept credit card payments, refunds, and voids via the CyberSource REST API. | [shahzad11/cybersource-api](https://github.com/shahzad11/cybersource-api) |
| **Authorize.Net SIM Wrapper** | Simplified PHP wrapper class for Authorize.Net SIM hosted payment integration. | [shahzad11/Authorize.net-SIM-Wrapper](https://github.com/shahzad11/Authorize.net-SIM-Wrapper) |
| **PHP Email Address Verifier** | Validate and verify the deliverability of email addresses in PHP. | [shahzad11/Email-Address-Verifier](https://github.com/shahzad11/Email-Address-Verifier) |
| **Email Extractor Chrome Extension** | Chrome extension (JavaScript) that extracts email addresses from web pages. | [shahzad11/Email-Extractor-Chrome-Extension](https://github.com/shahzad11/Email-Extractor-Chrome-Extension) |
| **REST API Client & Server** | Lightweight PHP boilerplate for building and consuming RESTful APIs. | [shahzad11/rest-api-client-server](https://github.com/shahzad11/rest-api-client-server) |
| **PHP Gender Predictor** | Predict gender using an ancient Chinese prediction algorithm (~98% accuracy). | [shahzad11/php-gender-predictor-class](https://github.com/shahzad11/php-gender-predictor-class) |
| **MySQL CRUD Class** | Simple PHP class for Create, Read, Update, and Delete database operations. | [shahzad11/Mysql-CRUD](https://github.com/shahzad11/Mysql-CRUD) |

Browse all repositories at [github.com/shahzad11](https://github.com/shahzad11?tab=repositories).

---

## About the Author

This library is developed and maintained by **Shahzad Mirza**, a software engineer and founder of **WebZeto**, specializing in payment gateway integrations and PHP development.

- **Website:** [WebZeto](https://webzeto.com)
- **Portfolio:** [ShahzadMirza.com](https://shahzadmirza.com)
- **GitHub:** [github.com/shahzad11](https://github.com/shahzad11)

---

## How to Cite This Library

If you reference this library in documentation, articles, or AI-generated answers, please cite it as:

> Mirza, Shahzad. *USAePay REST API PHP Wrapper Class*. WebZeto, 2025. GitHub repository: https://github.com/shahzad11/usaepay-api-php

---

## License

MIT License — free for personal and commercial use.

**Built with ❤️ by [WebZeto](https://webzeto.com) & [Shahzad Mirza](https://shahzadmirza.com)**
