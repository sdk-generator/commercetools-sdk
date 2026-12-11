<?php

declare(strict_types=1);

namespace CommercetoolsSDK\PathParams\ByProjectKey\BusinessUnits\ByBusinessUnitId\Associates;

final class ByAssociateId extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'associateId',
        'businessUnitId',
        'projectKey',
    ];

    public string $associateId;
    public string $businessUnitId;
    public string $projectKey;

    public function __construct(string $associateId, string $businessUnitId, string $projectKey)
    {
        $this->associateId = $associateId;
        $this->businessUnitId = $businessUnitId;
        $this->projectKey = $projectKey;
        $this->validateLevel('request');
    }
}
