<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Params\Query\ByProjectKey\Subscriptions\KeyKey;

final class Delete extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'version',
    ];

    protected const bool USES_WIRE_ATTRIBUTES = false;

    public int $version;

    public function __construct(int $version)
    {
        $this->version = $version;
        $this->validateLevel('request');
    }
}
