<?php

declare(strict_types=1);

namespace CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Products\ByProductID;

final class ProductTailoring extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'productID',
        'projectKey',
        'storeKey',
    ];

    public string $productID;
    public string $projectKey;
    public string $storeKey;

    public function __construct(string $productID, string $projectKey, string $storeKey)
    {
        $this->productID = $productID;
        $this->projectKey = $projectKey;
        $this->storeKey = $storeKey;
        $this->validateLevel('request');
    }
}
