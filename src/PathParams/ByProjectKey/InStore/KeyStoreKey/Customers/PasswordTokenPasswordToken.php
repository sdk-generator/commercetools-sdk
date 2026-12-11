<?php

declare(strict_types=1);

namespace CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Customers;

final class PasswordTokenPasswordToken extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'passwordToken',
        'projectKey',
        'storeKey',
    ];

    public string $passwordToken;
    public string $projectKey;
    public string $storeKey;

    public function __construct(string $passwordToken, string $projectKey, string $storeKey)
    {
        $this->passwordToken = $passwordToken;
        $this->projectKey = $projectKey;
        $this->storeKey = $storeKey;
        $this->validateLevel('request');
    }
}
