<?php

declare(strict_types=1);

namespace CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Carts\CustomerIdCustomerId;

final class Merge extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'customerId',
        'projectKey',
        'storeKey',
    ];

    public string $customerId;
    public string $projectKey;
    public string $storeKey;

    public function __construct(string $customerId, string $projectKey, string $storeKey)
    {
        $this->customerId = $customerId;
        $this->projectKey = $projectKey;
        $this->storeKey = $storeKey;
        $this->validateLevel('request');
    }
}
