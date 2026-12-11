<?php

declare(strict_types=1);

namespace CommercetoolsSDK\PathParams\ByProjectKey\CustomObjects\ByContainer;

final class ByKey extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'container',
        'key',
        'projectKey',
    ];

    public string $container;
    public string $key;
    public string $projectKey;

    public function __construct(string $container, string $key, string $projectKey)
    {
        $this->container = $container;
        $this->key = $key;
        $this->projectKey = $projectKey;
        $this->validateLevel('request');
    }
}
