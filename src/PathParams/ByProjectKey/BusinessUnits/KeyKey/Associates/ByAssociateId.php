<?php

declare(strict_types=1);

namespace CommercetoolsSDK\PathParams\ByProjectKey\BusinessUnits\KeyKey\Associates;

final class ByAssociateId extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'associateId',
        'key',
        'projectKey',
    ];

    public string $associateId;
    public string $key;
    public string $projectKey;

    public function __construct(string $associateId, string $key, string $projectKey)
    {
        $this->associateId = $associateId;
        $this->key = $key;
        $this->projectKey = $projectKey;
        $this->validateLevel('request');
    }
}
