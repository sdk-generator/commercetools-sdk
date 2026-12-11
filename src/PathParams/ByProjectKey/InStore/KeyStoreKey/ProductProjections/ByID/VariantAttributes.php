<?php

declare(strict_types=1);

namespace CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\ProductProjections\ByID;

final class VariantAttributes extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'ID',
        'projectKey',
        'storeKey',
    ];

    public string $ID;
    public string $projectKey;
    public string $storeKey;

    public function __construct(string $ID, string $projectKey, string $storeKey)
    {
        $this->ID = $ID;
        $this->projectKey = $projectKey;
        $this->storeKey = $storeKey;
        $this->validateLevel('request');
    }
}
