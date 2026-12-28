<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Query\ByProjectKey\InStore\KeyStoreKey\Products\KeyProductKey\ProductTailoring\Images;

use \SDKRuntime\Request\QueryParams;

final class Post extends QueryParams
{
    public string $filename;

    public string $sku;

    public bool $staged;

    public int $variant;
}
