<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class PostByProjectKeyVariantsByIDImagesQuery extends QueryParams
{
    public string $filename;

    public bool $staged;
}
