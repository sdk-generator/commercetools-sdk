<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Query;

use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Request\QueryParams;

final class CountryOrderEditIdStateQuery extends QueryParams
{
    #[Required, Pattern('^[A-Z]{2}$')]
    public string $country;

    #[Required]
    public string $orderEditId;

    public string $state;
}
