<?php

declare(strict_types=1);

namespace CommercetoolsSDK\PathParams\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Orders;

final class OrderNumberOrderNumber extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'associateId',
        'businessUnitKey',
        'orderNumber',
        'projectKey',
    ];

    public string $associateId;
    public string $businessUnitKey;
    public string $orderNumber;
    public string $projectKey;

    public function __construct(string $associateId, string $businessUnitKey, string $orderNumber, string $projectKey)
    {
        $this->associateId = $associateId;
        $this->businessUnitKey = $businessUnitKey;
        $this->orderNumber = $orderNumber;
        $this->projectKey = $projectKey;
        $this->validateLevel('request');
    }
}
