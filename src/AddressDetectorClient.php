<?php

declare(strict_types=1);

namespace SharpAPI\ContentAddress;

use GuzzleHttp\Exception\GuzzleException;
use SharpAPI\Core\Client\SharpApiClient;

/**
 * Detect addresses in text using AI - extracts and validates postal addresses
 *
 * @package SharpAPI\ContentAddress
 * @api
 */
class AddressDetectorClient extends SharpApiClient
{
    public function __construct(
        string $apiKey,
        ?string $apiBaseUrl = 'https://sharpapi.com/api/v1',
        ?string $userAgent = 'SharpAPIPHPContentAddress/1.0.0'
    ) {
        parent::__construct($apiKey, $apiBaseUrl, $userAgent);
    }

    /**
     * Detect addresses in text using AI - extracts and validates postal addresses
     *
     * @param string $content The text content to process
     * @return string Status URL for polling the job result
     * @throws GuzzleException
     * @api
     */
    public function detectAddress(
        string $content
    ): string {
        $response = $this->makeRequest('POST', '/content/detect_address', array_filter([
            'content' => $content
        ], fn($v) => $v !== null));

        return $this->parseStatusUrl($response);
    }
}
