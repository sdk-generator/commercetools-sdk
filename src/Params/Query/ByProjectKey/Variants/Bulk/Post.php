<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Params\Query\ByProjectKey\Variants\Bulk;

final class Post extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'versionControl' => 'versionControl',
        ],
    ];

    public ?\CommercetoolsSDK\Enums\ByProjectKey\Variants\Bulk\Post\Query\VersionControlEnum $versionControl;

    public function __construct(\CommercetoolsSDK\Enums\ByProjectKey\Variants\Bulk\Post\Query\VersionControlEnum|null|\SDKGenerator\Runtime\Omitted $versionControl = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($versionControl !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->versionControl = $versionControl;
        }
        $this->validateLevel('request');
    }
}
