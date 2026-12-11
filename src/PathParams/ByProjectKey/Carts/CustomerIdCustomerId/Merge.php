<?php

declare(strict_types=1);

namespace CommercetoolsSDK\PathParams\ByProjectKey\Carts\CustomerIdCustomerId;

final class Merge extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'customerId',
        'projectKey',
    ];

    public string $customerId;
    public string $projectKey;

    public function __construct(string $customerId, string $projectKey)
    {
        $this->customerId = $customerId;
        $this->projectKey = $projectKey;
        $this->validateLevel('request');
    }
}
