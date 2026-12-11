<?php

declare(strict_types=1);

namespace CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Products\KeyProductKey;

final class ProductTailoring extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'productKey',
        'projectKey',
        'storeKey',
    ];

    public string $productKey;
    public string $projectKey;
    public string $storeKey;

    public function __construct(string $productKey, string $projectKey, string $storeKey)
    {
        $this->productKey = $productKey;
        $this->projectKey = $projectKey;
        $this->storeKey = $storeKey;
        $this->validateLevel('request');
    }
}
