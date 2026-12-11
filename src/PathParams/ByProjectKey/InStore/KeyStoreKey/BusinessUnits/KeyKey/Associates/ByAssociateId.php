<?php

declare(strict_types=1);

namespace CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\BusinessUnits\KeyKey\Associates;

final class ByAssociateId extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'associateId',
        'key',
        'projectKey',
        'storeKey',
    ];

    public string $associateId;
    public string $key;
    public string $projectKey;
    public string $storeKey;

    public function __construct(string $associateId, string $key, string $projectKey, string $storeKey)
    {
        $this->associateId = $associateId;
        $this->key = $key;
        $this->projectKey = $projectKey;
        $this->storeKey = $storeKey;
        $this->validateLevel('request');
    }
}
