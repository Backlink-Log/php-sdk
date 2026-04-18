<p align="center">
  <a href="https://backlinklog.com">
    <img src="https://img.shields.io/badge/BacklinkLog-PHP_SDK-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="BacklinkLog PHP SDK Header">
  </a>
</p>

# 🐘 BacklinkLog PHP SDK

[![Minimum PHP Version](https://img.shields.io/badge/php-%E2%89%A5%207.4-8892BF.svg)](https://php.net/)
[![Packagist Version](https://img.shields.io/packagist/v/backlinklog/sdk.svg)](https://packagist.org/packages/backlinklog/sdk)
[![License: MIT](https://img.shields.io/badge/License-MIT-green.svg)](https://opensource.org/licenses/MIT)

The official PHP SDK for integrating the **[BacklinkLog Public Data API](https://backlinklog.com)** directly into your PHP application.

[BacklinkLog](https://backlinklog.com) exposes an open public directory containing hundreds of tech domains, startups, sponsors, and country-level keyword insights. Whether you're building a dashboard in Laravel, Symfony, or pure vanilla PHP, this robust package allows you to query domain directories freely with no API keys.

## ✨ Highlights

- **Standard Compliant**: Supports PSR-4 autoloading via Composer.
- **Zero Heavy Dependencies**: Operates perfectly using native `ext-curl` and `ext-json` without requiring heavy wrappers like Guzzle.
- **Easy Error Resolution**: Graceful Exception handling via structured HTTP status evaluations.

## 📦 Installation

Require this package with composer:

```bash
composer require backlinklog/sdk
```

## 💻 Quick Start

```php
<?php

require_once 'vendor/autoload.php';

use BacklinkLog\BacklinkLogClient;

$client = new BacklinkLogClient();

try {
    // 1. Search our Backlink/Domain directory
    echo "Searching for 'technology'...\n";
    $results = $client->searchDomains('technology', 1, 15);
    
    foreach ($results['data'] as $website) {
        echo "- " . $website['name'] . " (" . $website['country'] . ")\n";
    }

    // 2. Fetch recent domains
    $recentData = $client->getRecentlyAddedDomains(1, 5);
    echo "\nRecently added domains count: " . count($recentData['data']) . "\n";

} catch (Exception $e) {
    echo "Whoops! An error occurred: " . $e->getMessage();
}
```

## 📚 API Reference

Here are the primary methods exposed by the `BacklinkLogClient` class.

| Method | Parameters | Returns |
|--------|------------|---------|
| `searchDomains` | `string $query`, `?int $page`, `?int $perPage` | `array` |
| `getRecentlyAddedDomains` | `?int $page`, `?int $perPage` | `array` |
| `getDomainsByCountry` | `string $countryCode` | `array` |
| `getDomainsByKeyword` | `string $keyword` | `array` |
| `getCountries` | None | `array` |
| `getKeywords` | None | `array` |
| `getActiveSponsors` | None | `array` |

## 🔗 Important Links

To get the most out of the API and its source data, check out these references:

- **[BacklinkLog Directory](https://backlinklog.com)** - Read the core metrics.
- **[Official Data API Docs](https://backlinklog.com/api-documentation)** - Read the explicit specs.
- **[Sponsorships](https://backlinklog.com/sponsors)** - Find who sponsors us.
- **[Blog & Insights](https://backlinklog.com/blog)**.

---
*Designed for publishers, built by **[BacklinkLog.com](https://backlinklog.com)***.
