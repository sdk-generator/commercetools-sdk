<?php

declare(strict_types=1);

namespace CommercetoolsSDK\PathParams\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ApprovalRules;

final class KeyKey extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'associateId',
        'businessUnitKey',
        'key',
        'projectKey',
    ];

    public string $associateId;
    public string $businessUnitKey;
    public string $key;
    public string $projectKey;

    public function __construct(string $associateId, string $businessUnitKey, string $key, string $projectKey)
    {
        $this->associateId = $associateId;
        $this->businessUnitKey = $businessUnitKey;
        $this->key = $key;
        $this->projectKey = $projectKey;
        $this->validateLevel('request');
    }
}
