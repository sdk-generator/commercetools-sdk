<?php

declare(strict_types=1);

namespace CommercetoolsSDK\PathParams\ByProjectKey\AsAssociate\ByAssociateId;

final class BusinessUnits extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'associateId',
        'projectKey',
    ];

    public string $associateId;
    public string $projectKey;

    public function __construct(string $associateId, string $projectKey)
    {
        $this->associateId = $associateId;
        $this->projectKey = $projectKey;
        $this->validateLevel('request');
    }
}
