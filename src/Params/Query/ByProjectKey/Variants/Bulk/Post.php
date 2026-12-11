<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Params\Query\ByProjectKey\Variants\Bulk;

final class Post extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    public ?\CommercetoolsSDK\Enums\VersionControlEnum $versionControl;

    public function __construct(\CommercetoolsSDK\Enums\VersionControlEnum|null|\SDKGenerator\Runtime\Omitted $versionControl = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($versionControl !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->versionControl = $versionControl;
        }
        $this->validateLevel('request');
    }
}
