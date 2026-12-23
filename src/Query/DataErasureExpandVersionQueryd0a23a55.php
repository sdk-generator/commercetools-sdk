<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Query;

use \CommercetoolsSDK\Collections\Strings;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class DataErasureExpandVersionQueryd0a23a55 extends QueryParams
{
    public bool $dataErasure;

    public Strings $expand;

    #[Required]
    public int $version;
}
