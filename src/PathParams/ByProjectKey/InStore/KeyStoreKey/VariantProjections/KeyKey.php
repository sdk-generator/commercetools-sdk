<?php

declare(strict_types=1);

namespace CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\VariantProjections;

final class KeyKey extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'key',
        'projectKey',
        'storeKey',
    ];

    public string $key;
    public string $projectKey;
    public string $storeKey;

    public function __construct(string $key, string $projectKey, string $storeKey)
    {
        $this->key = $key;
        $this->projectKey = $projectKey;
        $this->storeKey = $storeKey;
        $this->validateLevel('request');
    }
}
