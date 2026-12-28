<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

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
