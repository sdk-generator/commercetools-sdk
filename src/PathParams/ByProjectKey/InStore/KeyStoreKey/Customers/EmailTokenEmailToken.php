<?php

declare(strict_types=1);

namespace CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Customers;

final class EmailTokenEmailToken extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'emailToken',
        'projectKey',
        'storeKey',
    ];

    public string $emailToken;
    public string $projectKey;
    public string $storeKey;

    public function __construct(string $emailToken, string $projectKey, string $storeKey)
    {
        $this->emailToken = $emailToken;
        $this->projectKey = $projectKey;
        $this->storeKey = $storeKey;
        $this->validateLevel('request');
    }
}
