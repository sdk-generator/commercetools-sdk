<?php

declare(strict_types=1);

namespace CommercetoolsSDK\PathParams\ByProjectKey\InBusinessUnit\KeyBusinessUnitKey\Me;

final class Customers extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'businessUnitKey',
        'projectKey',
    ];

    public string $businessUnitKey;
    public string $projectKey;

    public function __construct(string $businessUnitKey, string $projectKey)
    {
        $this->businessUnitKey = $businessUnitKey;
        $this->projectKey = $projectKey;
        $this->validateLevel('request');
    }
}
