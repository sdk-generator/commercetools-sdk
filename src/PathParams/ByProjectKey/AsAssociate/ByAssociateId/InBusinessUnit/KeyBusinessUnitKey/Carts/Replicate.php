<?php

declare(strict_types=1);

namespace CommercetoolsSDK\PathParams\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Carts;

final class Replicate extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'associateId',
        'businessUnitKey',
        'projectKey',
    ];

    public string $associateId;
    public string $businessUnitKey;
    public string $projectKey;

    public function __construct(string $associateId, string $businessUnitKey, string $projectKey)
    {
        $this->associateId = $associateId;
        $this->businessUnitKey = $businessUnitKey;
        $this->projectKey = $projectKey;
        $this->validateLevel('request');
    }
}
