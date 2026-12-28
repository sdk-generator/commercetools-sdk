<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Query\ByProjectKey\Variants\ByID\Images;

use \SDKRuntime\Request\QueryParams;

final class Post extends QueryParams
{
    public string $filename;

    public bool $staged;
}
