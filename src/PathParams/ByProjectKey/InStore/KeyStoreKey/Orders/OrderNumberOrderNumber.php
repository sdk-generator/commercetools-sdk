<?php

declare(strict_types=1);

namespace CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Orders;

final class OrderNumberOrderNumber extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'orderNumber',
        'projectKey',
        'storeKey',
    ];

    public string $orderNumber;
    public string $projectKey;
    public string $storeKey;

    public function __construct(string $orderNumber, string $projectKey, string $storeKey)
    {
        $this->orderNumber = $orderNumber;
        $this->projectKey = $projectKey;
        $this->storeKey = $storeKey;
        $this->validateLevel('request');
    }
}
