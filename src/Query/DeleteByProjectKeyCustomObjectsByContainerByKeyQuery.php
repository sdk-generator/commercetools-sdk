<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Query;

use \CommercetoolsSDK\Collections\Strings;
use \SDKRuntime\Request\QueryParams;

final class DeleteByProjectKeyCustomObjectsByContainerByKeyQuery extends QueryParams
{
    public bool $dataErasure;

    public Strings $expand;

    public int $version;
}
