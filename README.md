# MiM SMS Laravel Package

A Laravel package for easy integration with the MiM SMS API.

## Installation

```bash
composer require mimsms/mim-sms-laravel
```

## Configuration

Publish the configuration file:

```bash
php artisan vendor:publish --provider="MiMSMS\\MiMSMSServiceProvider" --tag="mimsms-config"
```

This will create a `config/mimsms.php` file. You should then add your MiM SMS API credentials to your `.env` file:

```
MIMSMS_USERNAME=your_username
MIMSMS_API_KEY=your_api_key
MIMSMS_BASE_URL=https://api.mimsms.com/api/SmsSending
```

## Usage

```php
use MiMSMS\MiMSMSFacade as MiMSMS;

// Send a single SMS
MiMSMS::sendSms(
    $mobileNumber = '88018xxxxxxxx',
    $message = 'Hello from Laravel MiM SMS!',
    $senderName = 'MiM SMS',
    $transactionType = 'T' // 'T' for transactional, 'P' for promotional
);

// Send one-to-many SMS
MiMSMS::sendOneToManySms(
    $mobileNumbers = ['88018xxxxxxxx', '88017xxxxxxxx'], // or '88018xxxxxxxx,88017xxxxxxxx'
    $message = 'Hello to multiple recipients!',
    $senderName = 'MiM SMS',
    $transactionType = 'T'
);

// Send dynamic SMS
MiMSMS::sendDynamicSms(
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

// Get delivery report
MiMSMS::getDeliveryReport(
    $mobileNumber = '88018xxxxxxxx',
    $trxnId = '1234567890123456789'
);

// Check balance
MiMSMS::getBalance();
```

## Error Handling

API errors will throw `MiMSMS\Exceptions\MiMSMSException`.

```php
use MiMSMS\MiMSMSFacade as MiMSMS;
use MiMSMS\Exceptions\MiMSMSException;

try {
    $response = MiMSMS::sendSms(...);
} catch (MiMSMSException $e) {
    // Handle the exception
    echo "Error: " . $e->getMessage();
    echo "Status Code: " . $e->getCode();
}
```
