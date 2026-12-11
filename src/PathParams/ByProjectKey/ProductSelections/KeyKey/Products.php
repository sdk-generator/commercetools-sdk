<?php

declare(strict_types=1);

namespace CommercetoolsSDK\PathParams\ByProjectKey\ProductSelections\KeyKey;

final class Products extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'key',
        'projectKey',
    ];

    public string $key;
    public string $projectKey;

    public function __construct(string $key, string $projectKey)
    {
        $this->key = $key;
        $this->projectKey = $projectKey;
        $this->validateLevel('request');
    }
}
