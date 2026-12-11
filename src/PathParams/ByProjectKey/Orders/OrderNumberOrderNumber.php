<?php

declare(strict_types=1);

namespace CommercetoolsSDK\PathParams\ByProjectKey\Orders;

final class OrderNumberOrderNumber extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'orderNumber',
        'projectKey',
    ];

    public string $orderNumber;
    public string $projectKey;

    public function __construct(string $orderNumber, string $projectKey)
    {
        $this->orderNumber = $orderNumber;
        $this->projectKey = $projectKey;
        $this->validateLevel('request');
    }
}
