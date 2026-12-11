<?php

declare(strict_types=1);

namespace CommercetoolsSDK\PathParams\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ShoppingLists;

final class ByID extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'ID',
        'associateId',
        'businessUnitKey',
        'projectKey',
    ];

    public string $ID;
    public string $associateId;
    public string $businessUnitKey;
    public string $projectKey;

    public function __construct(string $ID, string $associateId, string $businessUnitKey, string $projectKey)
    {
        $this->ID = $ID;
        $this->associateId = $associateId;
        $this->businessUnitKey = $businessUnitKey;
        $this->projectKey = $projectKey;
        $this->validateLevel('request');
    }
}
