<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class PostByProjectKeyProductsByIDImagesQuery extends QueryParams
{
    public string $filename;

    public string $sku;

    public bool $staged;

    public int $variant;
}
