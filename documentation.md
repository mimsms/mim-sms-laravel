# MiM SMS Laravel Package Documentation

## Introduction

This package provides a simple and expressive way to interact with the MiM SMS API in your Laravel applications. It's designed to be easy to install and use, allowing you to quickly integrate SMS functionality into your projects.

## Installation

To get started, you'll need to install the package via Composer:

```bash
composer require mimsms/mim-sms-laravel
```

## Configuration

After installing the package, you should publish the configuration file using the `vendor:publish` Artisan command:

```bash
php artisan vendor:publish --provider="MiMSMS\\MiMSMSServiceProvider" --tag="mimsms-config"
```

This will create a `config/mimsms.php` file in your application's `config` directory. This file allows you to configure your MiM SMS API credentials.

Next, you should add your MiM SMS `username`, `api_key`, and `base_url` to your `.env` file. You can obtain these credentials from your MiM SMS account.

```
MIMSMS_USERNAME=your_username
MIMSMS_API_KEY=your_api_key
MIMSMS_BASE_URL=https://api.mimsms.com/api/SmsSending
```

## Usage

The package provides a `MiMSMS` facade for easy access to the API methods.

### Sending a Single SMS

To send a single SMS, you can use the `sendSms` method. This method requires the recipient's mobile number, the message content, the sender name, and the transaction type.

```php
use MiMSMS\MiMSMSFacade as MiMSMS;

$response = MiMSMS::sendSms(
    $mobileNumber = '88018xxxxxxxx',
    $message = 'Hello from your Laravel application!',
    $senderName = 'MiM SMS',
    $transactionType = 'T' // 'T' for transactional, 'P' for promotional
);
```

### Sending One-to-Many SMS

To send the same message to multiple recipients, you can use the `sendOneToManySms` method. You can pass the mobile numbers as either a comma-separated string or an array.

```php
use MiMSMS\MiMSMSFacade as MiMSMS;

// Using an array of mobile numbers
$response = MiMSMS::sendOneToManySms(
    $mobileNumbers = ['88018xxxxxxxx', '88017xxxxxxxx'],
    $message = 'This is a message for multiple recipients.',
    $senderName = 'MiM SMS',
    $transactionType = 'T'
);

// Using a comma-separated string of mobile numbers
$response = MiMSMS::sendOneToManySms(
    $mobileNumbers = '88018xxxxxxxx,88017xxxxxxxx',
    $message = 'This is a message for multiple recipients.',
    $senderName = 'MiM SMS',
    $transactionType = 'T'
);
```

### Sending Dynamic SMS

The `sendDynamicSms` method allows you to send different messages to different recipients in a single API call. You need to provide an array of `SmsData`, where each element contains the `MobNumber` and `Message` for a recipient.

```php
use MiMSMS\MiMSMSFacade as MiMSMS;

$response = MiMSMS::sendDynamicSms(
    $smsData = [
        [
            'MobNumber' => '8801844909020',
            'Message' => 'Hello Dear Mohammad'
        ],
        [
            'MobNumber' => '8801844909021',
            'Message' => 'Hello Dear Abdur Rahman'
        ]
    ],
    $senderName = 'ABCD',
    $transactionType = 'D'
);
```

### Getting Delivery Reports

To check the delivery status of a sent SMS, you can use the `getDeliveryReport` method. This method requires the mobile number and the transaction ID (`trxnId`) of the SMS.

```php
use MiMSMS\MiMSMSFacade as MiMSMS;

$response = MiMSMS::getDeliveryReport(
    $mobileNumber = '88018xxxxxxxx',
    $trxnId = '1234567890123456789'
);
```

### Checking Your Balance

You can check your account balance using the `getBalance` method.

```php
use MiMSMS\MiMSMSFacade as MiMSMS;

$response = MiMSMS::getBalance();
```

## Error Handling

If an API request fails, the package will throw a `MiMSMS\Exceptions\MiMSMSException`. You can use a `try-catch` block to handle these exceptions gracefully.

```php
use MiMSMS\MiMSMSFacade as MiMSMS;
use MiMSMS\Exceptions\MiMSMSException;

try {
    $response = MiMSMS::sendSms(
        $mobileNumber = '88018xxxxxxxx',
        $message = 'This is a test message.',
        $senderName = 'MiM SMS',
        $transactionType = 'T'
    );
} catch (MiMSMSException $e) {
    // Log the error or display a user-friendly message
    echo "Error: " . $e->getMessage();
    echo "Status Code: " . $e->getCode();
}
```

## API Reference

### `sendSms(string $mobileNumber, string $message, string $senderName, string $transactionType, ?string $campaignId = null): array`

Sends a single SMS message.

- `$mobileNumber`: The recipient's mobile number.
- `$message`: The content of the SMS message.
- `$senderName`: Your registered sender ID.
- `$transactionType`: The type of transaction ('T' for transactional, 'P' for promotional).
- `$campaignId`: (Optional) The campaign ID for promotional messages.

### `sendOneToManySms(array|string $mobileNumbers, string $message, string $senderName, string $transactionType, ?string $campaignId = null): array`

Sends the same SMS message to multiple recipients.

- `$mobileNumbers`: An array or comma-separated string of recipient mobile numbers.
- `$message`: The content of the SMS message.
- `$senderName`: Your registered sender ID.
- `$transactionType`: The type of transaction ('T' for transactional, 'P' for promotional).
- `$campaignId`: (Optional) The campaign ID for promotional messages.

### `sendDynamicSms(array $smsData, string $senderName, string $transactionType = 'D'): array`

Sends different SMS messages to different recipients.

- `$smsData`: An array of SMS data, where each element is an array with `MobNumber` and `Message` keys.
- `$senderName`: Your registered sender ID.
- `$transactionType`: The type of transaction ('D' for dynamic).

### `getDeliveryReport(string $mobileNumber, string $trxnId): array`

Retrieves the delivery report for a specific SMS.

- `$mobileNumber`: The recipient's mobile number.
- `$trxnId`: The transaction ID of the SMS.

### `getBalance(): array`

Checks your MiM SMS account balance.
