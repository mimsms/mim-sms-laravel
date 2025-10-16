<?php

namespace MiMSMS;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use MiMSMS\Exceptions\MiMSMSException;

class MiMSMSManager
{
    protected string $username;
    protected string $apiKey;
    protected string $baseUrl;

    public function __construct(string $username, string $apiKey, string $baseUrl)
    {
        $this->username = $username;
        $this->apiKey = $apiKey;
        $this->baseUrl = $baseUrl;
    }

    /**
     * Get the HTTP client instance.
     *
     * @return PendingRequest
     */
    protected function httpClient(): PendingRequest
    {
        return Http::baseUrl($this->baseUrl)
            ->withHeaders([
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ]);
    }

    /**
     * Send a POST request to the MiM SMS API.
     *
     * @param string $endpoint
     * @param array $data
     * @return array
     * @throws MiMSMSException
     */
    protected function post(string $endpoint, array $data): array
    {
        $response = $this->httpClient()->post($endpoint, array_merge($data, [
            'UserName' => $this->username,
            'Apikey' => $this->apiKey,
        ]));

        if ($response->failed()) {
            throw new MiMSMSException('MiM SMS API request failed: ' . $response->body(), $response->status());
        }

        $responseData = $response->json();

        if (isset($responseData['statusCode']) && $responseData['statusCode'] !== '200') {
            throw new MiMSMSException($responseData['responseResult'] ?? 'Unknown MiM SMS API error', (int)$responseData['statusCode']);
        }

        return $responseData;
    }

    /**
     * Send a GET request to the MiM SMS API.
     *
     * @param string $endpoint
     * @param array $query
     * @return array
     * @throws MiMSMSException
     */
    protected function get(string $endpoint, array $query = []): array
    {
        $response = $this->httpClient()->get($endpoint, array_merge($query, [
            'UserName' => $this->username,
            'Apikey' => $this->apiKey,
        ]));

        if ($response->failed()) {
            throw new MiMSMSException('MiM SMS API request failed: ' . $response->body(), $response->status());
        }

        $responseData = $response->json();

        if (isset($responseData['statusCode']) && $responseData['statusCode'] !== '200') {
            throw new MiMSMSException($responseData['responseResult'] ?? 'Unknown MiM SMS API error', (int)$responseData['statusCode']);
        }

        return $responseData;
    }

    /**
     * Send a single SMS.
     *
     * @param string $mobileNumber
     * @param string $message
     * @param string $senderName
     * @param string $transactionType 'T' for transactional, 'P' for promotional
     * @param string|null $campaignId
     * @return array
     * @throws MiMSMSException
     */
    public function sendSms(string $mobileNumber, string $message, string $senderName, string $transactionType, ?string $campaignId = null): array
    {
        $payload = [
            'MobileNumber' => $mobileNumber,
            'Message' => $message,
            'SenderName' => $senderName,
            'TransactionType' => $transactionType,
        ];

        if ($campaignId !== null) {
            $payload['CampaignId'] = $campaignId;
        }

        return $this->post('/SMS', $payload);
    }

    /**
     * Send one-to-many SMS.
     *
     * @param array|string $mobileNumbers Comma-separated string or array of mobile numbers.
     * @param string $message
     * @param string $senderName
     * @param string $transactionType 'T' for transactional, 'P' for promotional
     * @param string|null $campaignId
     * @return array
     * @throws MiMSMSException
     */
    public function sendOneToManySms($mobileNumbers, string $message, string $senderName, string $transactionType, ?string $campaignId = null): array
    {
        if (is_array($mobileNumbers)) {
            $mobileNumbers = implode(',', $mobileNumbers);
        }

        $payload = [
            'MobileNumber' => $mobileNumbers,
            'Message' => $message,
            'SenderName' => $senderName,
            'TransactionType' => $transactionType,
        ];

        if ($campaignId !== null) {
            $payload['CampaignId'] = $campaignId;
        }

        return $this->post('/OneToMany', $payload);
    }

    /**
     * Send dynamic SMS to multiple recipients with individual messages.
     *
     * @param array $smsData Array of ['MobNumber' => '...', 'Message' => '...']
     * @param string $senderName
     * @param string $transactionType 'D' for dynamic
     * @return array
     * @throws MiMSMSException
     */
    public function sendDynamicSms(array $smsData, string $senderName, string $transactionType = 'D'): array
    {
        return $this->post('/DSMS', [
            'SenderName' => $senderName,
            'TransactionType' => $transactionType,
            'SmsData' => $smsData,
        ]);
    }

    /**
     * Get delivery report for a specific SMS.
     *
     * @param string $mobileNumber
     * @param string $trxnId
     * @return array
     * @throws MiMSMSException
     */
    public function getDeliveryReport(string $mobileNumber, string $trxnId): array
    {
        return $this->post('/DlrApi', [
            'MobileNumber' => $mobileNumber,
            'trxnId' => $trxnId,
        ]);
    }

    /**
     * Check account balance.
     *
     * @return array
     * @throws MiMSMSException
     */
    public function getBalance(): array
    {
        return $this->post('/balanceCheck', []);
    }
}
