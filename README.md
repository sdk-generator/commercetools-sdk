# commercetools SDK for PHP

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE.md)
[![PHP 8.4+](https://img.shields.io/badge/PHP-8.4%2B-777bb4.svg)](composer.json)
[![PHPStan level max](https://img.shields.io/badge/PHPStan-level%20max-brightgreen.svg)](phpstan.neon)
[![Packagist](https://img.shields.io/packagist/v/sdk-generator/commercetools-sdk.svg)](https://packagist.org/packages/sdk-generator/commercetools-sdk)

**The commercetools Composable Commerce API as typed PHP, from its own RAML.**

Products, product projections, categories, carts, orders, payments, customers, discounts, stores, business units, subscriptions and the rest of a commercetools project, from the [HTTP API](https://docs.commercetools.com/api/), with OAuth 2.0 client credentials handled for you.

> Unofficial. Not affiliated with, endorsed by or supported by commercetools GmbH. See [NOTICE.md](NOTICE.md).

## Install

Version `0.6.0` requires PHP 8.4 or later. Composer installs [SDK Runtime 5](https://github.com/sdk-generator/sdk-runtime/tree/v5.0.0), [SDK Client](https://github.com/sdk-generator/sdk-client) and [Typed Array 2](https://github.com/sdk-generator/typed-array) with the SDK.

```bash
composer require "sdk-generator/commercetools-sdk:^0.6.0"
```

## Quick start

List categories with a project-scoped OAuth token. Set the region to match your project before running the example. Set `CTP_PROJECT_KEY`, `CTP_CLIENT_ID` and `CTP_CLIENT_SECRET` in your environment.

```php
<?php
require __DIR__ . '/vendor/autoload.php';

use \CommercetoolsSDK\Api\ByProjectKey\CategoriesApi;
use \SDKClient\Authentication\OAuth2\ClientCredentials;
use \SDKClient\Authentication\{Bearer, Security};
use \SDKRuntime\Connector;

$project = getenv('CTP_PROJECT_KEY') ?: throw new RuntimeException('Set CTP_PROJECT_KEY.');
$id = getenv('CTP_CLIENT_ID') ?: throw new RuntimeException('Set CTP_CLIENT_ID.');
$secret = getenv('CTP_CLIENT_SECRET') ?: throw new RuntimeException('Set CTP_CLIENT_SECRET.');
$region = 'europe-west1.gcp';
$tokens = new ClientCredentials(
    "https://auth.$region.commercetools.com/oauth/token",
    $id,
    $secret,
    scopes: ["view_categories:$project"],
);
$connector = new Connector(
    "https://api.$region.commercetools.com",
    http_errors: true,
    security: new Security(['oauth_2_0' => new Bearer($tokens)]),
);

$page = CategoriesApi::getByProjectKey($project, connector: $connector);
echo count($page->results), " categories on this page\n";
```

Run [examples/quickstart.php](examples/quickstart.php) from a checkout after `composer install`. Browse the [operation index](docs/OPERATIONS.md#operation-index) for all 834 calls and their signatures.

## Upgrading from 0.5.0

The generated classes and method signatures have changed. The [previous guide](https://github.com/sdk-generator/commercetools-sdk/blob/v0.5.0/README.md) covers the earlier release.

- Import resources from `CommercetoolsSDK\Api` and check the [DTO imports](docs/OPERATIONS.md#dto-imports). Named DTOs follow the schema hierarchy. Inline DTOs follow their route.
- Replace `Configuration` with `SDKRuntime\Connector`. Pass `connector:` to keep accounts separate, or call `\CommercetoolsSDK\CommercetoolsSDK::connect($connector)` once to set a default for this SDK.
- PHP checks native types on assignment. The runtime checks request constraints before sending. Extra JSON fields on a response DTO can appear in its next payload. Review them before reusing a response as input.
- Use the enum declared on the property. See the [example](docs/OPERATIONS.md#enum-example).

The [category example](docs/OPERATIONS.md#operation-example) uses a project-scoped token. See the offline tests for [OAuth 2.0](Tests/CategoryOAuthTest.php) and [extension validation](Tests/ExtensionValidateTest.php).

## Handling errors

Keep `http_errors: true` on the connector. Catch `SDKRuntime\ApiException` for HTTP errors and failed response decoding. Read the status with `$error->response->getStatusCode()`. When available, `$error->error` contains the decoded error. A request that fails model validation raises `SDKRuntime\Models\ValidationException` before any HTTP call.

## What it covers

The [pinned main RAML](contract/SOURCE.md) contributes 834 operations, including four image uploads and the form-encoded `POST /{projectKey}/product-projections/search`. The separate OAuth document is outside this count.

## Good to know

- You need a commercetools project and an API client (Merchant Center, Settings, Developer settings) with the scopes of what you call. Use a test project first.
- The region is a server variable (`us-central1.gcp`, `europe-west1.gcp`, `eu-central-1.aws`...): set the one your project lives in.
- The quick start was checked with a simulated HTTP response. Run it against a test account or development endpoint before using real data.

## Documentation

- [Operations catalog](docs/OPERATIONS.md)
- [Vendor documentation](https://docs.commercetools.com/api/)
- [sdk-runtime](https://github.com/sdk-generator/sdk-runtime) (what every SDK shares) and [sdk-generator](https://github.com/sdk-generator/sdk-generator)
- [CHANGELOG.md](CHANGELOG.md), [CONTRIBUTING.md](CONTRIBUTING.md), [SECURITY.md](SECURITY.md)

## License

MIT, see [LICENSE.md](LICENSE.md). The license covers this SDK's code, not the API, its trademarks or its terms: see [NOTICE.md](NOTICE.md).
