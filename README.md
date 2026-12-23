![SharpAPI GitHub cover](https://sharpapi.com/sharpapi-github-laravel-bg.jpg "SharpAPI PHP Client")

# Content Address Detector API for PHP

## 📝 Detect addresses in text using AI - extracts and validates postal addresses

[![Latest Version on Packagist](https://img.shields.io/packagist/v/sharpapi/php-content-address-detector.svg?style=flat-square)](https://packagist.org/packages/sharpapi/php-content-address-detector)
[![Total Downloads](https://img.shields.io/packagist/dt/sharpapi/php-content-address-detector.svg?style=flat-square)](https://packagist.org/packages/sharpapi/php-content-address-detector)

Check the full documentation on the [Content Address Detector API for PHP API](https://sharpapi.com/en/catalog/ai/content-marketing-automation/address-detector) page.

---

## Quick Links

| Resource | Link |
|----------|------|
| **Main API Documentation** | [Authorization, Webhooks, Polling & More](https://sharpapi.com/documentation) |
| **Product Details** | [SharpAPI.com](https://sharpapi.com/en/catalog/ai/content-marketing-automation/address-detector) |
| **SDK Libraries** | [GitHub - SharpAPI SDKs](https://github.com/sharpapi) |

---

## Requirements

- PHP >= 8.0

---

## Installation

### Step 1. Install the package via Composer:

```bash
composer require sharpapi/php-content-address-detector
```

### Step 2. Visit [SharpAPI](https://sharpapi.com/) to get your API key.

---
## Laravel Integration

Building a Laravel application? Check the Laravel package version for better integration.

---

## What it does

Detect addresses in text using AI - extracts and validates postal addresses

---

## Usage
```php
<?php

require __DIR__ . '/vendor/autoload.php';

use SharpAPI\ContentAddress\AddressDetectorClient;
use GuzzleHttp\Exception\GuzzleException;

$apiKey = 'your_api_key_here';
$client = new AddressDetectorClient(apiKey: $apiKey);

try {
    $statusUrl = $client->detectAddress(
        content: 'Your text content here'
    );

    // Optional: Configure polling
    $client->setApiJobStatusPollingInterval(10);
    $client->setApiJobStatusPollingWait(180);

    // Fetch results (polls automatically)
    $result = $client->fetchResults($statusUrl);
    $resultData = $result->getResultJson();

    echo $resultData;
} catch (GuzzleException $e) {
    echo "API error: " . $e->getMessage();
}
```

---

## Example Response
```json

{
    "data": {
        "type": "api_job_result",
        "id": "06f4a1ba-b6b1-48b3-b071-807e3d41db4d",
        "attributes": {
            "status": "success",
            "type": "content_detect_address",
            "result": [
                "123 Main Street, Springfield, IL 62701",
                "456 Oak Avenue, Suite 200, Portland, OR 97201"
            ]
        }
    }
}

```
---

## Links

Learn more about the [Address Detector API](https://sharpapi.com/en/catalog/ai/content-marketing-automation/address-detector) on SharpAPI.com.

Related APIs on SharpAPI.com:

- [Spam Detector API](https://sharpapi.com/en/catalog/ai/content-marketing-automation/spam-detector)
- [Web Scraping API](https://sharpapi.com/en/catalog/utility/web-scraping-api)
- [Keywords/Tags Generator API](https://sharpapi.com/en/catalog/ai/content-marketing-automation/keywords-tags-generator)

SharpAPI is a product of [A2Z WEB PTE. LTD.](https://a2zweb.co/).

---

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

---

## Credits

- [A2Z WEB LTD](https://github.com/a2zwebltd)
- [Dawid Makowski](https://github.com/makowskid)
- Boost your [PHP AI](https://sharpapi.com/) capabilities!

---

## License

[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE.md)

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.

---

## Social Media

🚀 For the latest news, tutorials, and case studies, don't forget to follow us on:
- [SharpAPI X (formerly Twitter)](https://x.com/SharpAPI)
- [SharpAPI YouTube](https://www.youtube.com/@SharpAPI)
- [SharpAPI Vimeo](https://vimeo.com/SharpAPI)
- [SharpAPI LinkedIn](https://www.linkedin.com/products/a2z-web-ltd-sharpapicom-automate-with-aipowered-api/)
- [SharpAPI Facebook](https://www.facebook.com/profile.php?id=61554115896974)
