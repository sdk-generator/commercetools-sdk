<?php

declare(strict_types=1);

namespace CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\BusinessUnits\ByBusinessUnitId\Associates;

final class ByAssociateId extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'associateId',
        'businessUnitId',
        'projectKey',
        'storeKey',
    ];

    public string $associateId;
    public string $businessUnitId;
    public string $projectKey;
    public string $storeKey;

    public function __construct(string $associateId, string $businessUnitId, string $projectKey, string $storeKey)
    {
        $this->associateId = $associateId;
        $this->businessUnitId = $businessUnitId;
        $this->projectKey = $projectKey;
        $this->storeKey = $storeKey;
        $this->validateLevel('request');
    }
}
