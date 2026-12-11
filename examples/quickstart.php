<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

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
