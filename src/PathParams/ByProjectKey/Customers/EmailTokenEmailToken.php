<?php

declare(strict_types=1);

namespace CommercetoolsSDK\PathParams\ByProjectKey\Customers;

final class EmailTokenEmailToken extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'emailToken',
        'projectKey',
    ];

    public string $emailToken;
    public string $projectKey;

    public function __construct(string $emailToken, string $projectKey)
    {
        $this->emailToken = $emailToken;
        $this->projectKey = $projectKey;
        $this->validateLevel('request');
    }
}
