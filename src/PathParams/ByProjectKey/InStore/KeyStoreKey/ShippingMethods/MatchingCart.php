<?php

declare(strict_types=1);

namespace CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\ShippingMethods;

final class MatchingCart extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'projectKey',
        'storeKey',
    ];

    public string $projectKey;
    public string $storeKey;

    public function __construct(string $projectKey, string $storeKey)
    {
        $this->projectKey = $projectKey;
        $this->storeKey = $storeKey;
        $this->validateLevel('request');
    }
}
