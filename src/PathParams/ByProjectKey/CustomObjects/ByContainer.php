<?php

declare(strict_types=1);

namespace CommercetoolsSDK\PathParams\ByProjectKey\CustomObjects;

final class ByContainer extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'container',
        'projectKey',
    ];

    public string $container;
    public string $projectKey;

    public function __construct(string $container, string $projectKey)
    {
        $this->container = $container;
        $this->projectKey = $projectKey;
        $this->validateLevel('request');
    }
}
