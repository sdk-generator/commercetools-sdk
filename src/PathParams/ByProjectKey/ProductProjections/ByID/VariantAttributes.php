<?php

declare(strict_types=1);

namespace CommercetoolsSDK\PathParams\ByProjectKey\ProductProjections\ByID;

final class VariantAttributes extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'ID',
        'projectKey',
    ];

    public string $ID;
    public string $projectKey;

    public function __construct(string $ID, string $projectKey)
    {
        $this->ID = $ID;
        $this->projectKey = $projectKey;
        $this->validateLevel('request');
    }
}
