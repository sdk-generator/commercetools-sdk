<?php

declare(strict_types=1);

namespace CommercetoolsSDK\PathParams\ByProjectKey\Customers;

final class PasswordTokenPasswordToken extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'passwordToken',
        'projectKey',
    ];

    public string $passwordToken;
    public string $projectKey;

    public function __construct(string $passwordToken, string $projectKey)
    {
        $this->passwordToken = $passwordToken;
        $this->projectKey = $projectKey;
        $this->validateLevel('request');
    }
}
