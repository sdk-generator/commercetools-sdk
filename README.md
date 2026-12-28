# commercetools SDK for PHP

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE.md)
[![PHP 8.4+](https://img.shields.io/badge/PHP-8.4%2B-777bb4.svg)](composer.json)
[![PHPStan level max](https://img.shields.io/badge/PHPStan-level%20max-brightgreen.svg)](phpstan.neon)
[![Packagist](https://img.shields.io/packagist/v/sdk-generator/commercetools-sdk.svg)](https://packagist.org/packages/sdk-generator/commercetools-sdk)

**The commercetools Composable Commerce API as typed PHP, from its own RAML.**

Products, product projections, categories, carts, orders, payments, customers, discounts, stores, business units, subscriptions and the rest of a commercetools project, from the [HTTP API](https://docs.commercetools.com/api/), with OAuth 2.0 client credentials handled for you.

> Unofficial. Not affiliated with, endorsed by or supported by commercetools GmbH. See [NOTICE.md](NOTICE.md).

## Runtime 4 preview

Import [`Cart`](docs/OPERATIONS.md#dto-imports) from `CommercetoolsSDK\DTOs`.

Use [`CartOrigin`](docs/OPERATIONS.md#enum-example) for `Cart::$origin`.

The [category example](docs/OPERATIONS.md#runtime-4-preview) uses a project-scoped token. See the offline tests for [OAuth 2.0](Tests/CategoryOAuthTest.php) and [extension validation](Tests/ExtensionValidateTest.php).

The Runtime 4 preview exposes all 834 operations in the main RAML. This includes the four image uploads and the form-encoded `POST /{projectKey}/product-projections/search`. The separate OAuth document is outside this count.

The remaining sections describe the Runtime 3 package.

## Why this SDK

- **Polymorphism kept.** RAML `discriminator`s (update actions, messages, price modes...) become discriminated models: the SDK reads each object as its own subtype.
- **OAuth 2.0 client credentials built in.** Give the API client's id and secret; the runtime fetches, caches and renews the token.
- **Generated from the vendor's RAML.** See the [pinned source and regeneration instructions](contract/SOURCE.md).
- **Typed inputs and results.** Methods declare their request and response types. Model property hooks check input rules at assignment. Generated lists use typed-array, and methods can return a model, list, scalar or no content, according to the contract.
- **Decoded HTTP errors.** `ApiException` preserves the raw response and carries a decoded payload when the contract declares it.
- **Production controls included.** PSR-18 HTTP client (Guzzle by default), timeouts (30 s / 10 s by default), retries with `Retry-After`, redirect policy, middleware and per-environment servers, all in one `Configuration` object.

## Install

PHP 8.4 or later. This guide covers the SDK that uses runtime 3.x. See the [0.4.0 README](https://github.com/sdk-generator/commercetools-sdk/blob/v0.4.0/README.md) for the previous release.

```bash
composer require sdk-generator/commercetools-sdk
```

## Quick start

Set `CTP_PROJECT_KEY`, `CTP_CLIENT_ID` and `CTP_CLIENT_SECRET` for a project and API client with `view_categories`. Set `$region` to the project's region.

```php
<?php
use CommercetoolsSDK\ByProjectKey\Categories;
use CommercetoolsSDK\Client;
use CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK;
use CommercetoolsSDK\Configuration;
use CommercetoolsSDK\Params\Query\ByProjectKey\Categories\Get;
use SDKGenerator\Runtime\Security\{OAuth2Client, OAuth2ClientCredentials, OAuth2Endpoints, OAuth2Options, SecurityCredentials};

$region = 'europe-west1.gcp';
$projectKey = getenv('CTP_PROJECT_KEY') ?: 'my-project';

$configuration = new Configuration();
$configuration->baseUrl = Client::serverUrl(variables: ['region' => $region]);
$configuration->securityCredentials = new SecurityCredentials([
    'oauth_2_0' => new OAuth2ClientCredentials(
        new OAuth2Endpoints("https://auth.$region.commercetools.com/oauth/token"),
        new OAuth2Client(getenv('CTP_CLIENT_ID') ?: '', getenv('CTP_CLIENT_SECRET') ?: ''),
        new OAuth2Options(scopes: ["view_categories:$projectKey"]),
    ),
]);
CommercetoolsComposableCommerceAPISDK::configure($configuration);

$categories = Categories::get($projectKey, query: new Get(limit: 20));
echo $categories->total ?? count($categories->results), " categories\n";
```

The same example is in [examples/quickstart.php](examples/quickstart.php). Every operation is listed in the [operations catalog](docs/OPERATIONS.md).

A route with several path values accepts a generated `PathParams` instance. This call uses the project and category ID.

```php
use CommercetoolsSDK\ByProjectKey\Categories;
use CommercetoolsSDK\PathParams\ByProjectKey\Categories\ByID;

$category = Categories::getByID(new ByID(ID: $categoryId, projectKey: $projectKey));
```

## What it covers

All 829 generated operations are scoped to a project.

The pinned contract leaves five operations outside the generated SDK. These are four image uploads with unsupported request media declarations and the deprecated form-encoded `POST /{projectKey}/product-projections/search`. The SDK includes the `GET` search. [Contract source](contract/SOURCE.md)

## Handling errors

```php
use SDKGenerator\Runtime\ApiException;

try {
    // ... any call from the quick start
} catch (ApiException $e) {
    echo $e->response->status, "\n";   // the HTTP status
    echo $e->response->body, "\n";     // the raw body, always kept
    var_dump($e->error);                // the decoded error model, when the API documents one
}
```

## Configuration

Set credentials, timeouts, HTTP client, retry and redirect policies and server variables in `Configuration`. `Client::connect($configuration)` creates an independent connection for use with `resource()`.

## Good to know

- You need a commercetools project and an API client (Merchant Center, Settings, Developer settings) with the scopes of what you call. Use a test project first.
- SDK checks cover generation, PHPUnit with mocked HTTP and PHPStan. The quick start uses your own project credentials for live calls.
- The region is a server variable (`us-central1.gcp`, `europe-west1.gcp`, `eu-central-1.aws`...): set the one your project lives in.
- The public SDK follows the API contract. Pin a compatible version and review the changelog before upgrading.

## Documentation

- [Operations catalog](docs/OPERATIONS.md)
- [Vendor documentation](https://docs.commercetools.com/api/)
- [sdk-runtime](https://github.com/sdk-generator/sdk-runtime) (what every SDK shares) and [sdk-generator](https://github.com/sdk-generator/sdk-generator)
- [CHANGELOG.md](CHANGELOG.md), [CONTRIBUTING.md](CONTRIBUTING.md), [SECURITY.md](SECURITY.md)

## License

MIT, see [LICENSE.md](LICENSE.md). The license covers this SDK's code, not the API, its trademarks or its terms: see [NOTICE.md](NOTICE.md).
