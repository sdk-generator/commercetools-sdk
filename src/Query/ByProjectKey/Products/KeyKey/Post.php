<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Query\ByProjectKey\Products\KeyKey;

use \CommercetoolsSDK\Collections\Strings;
use \SDKRuntime\Attributes\Pattern;
use \SDKRuntime\Request\QueryParams;

final class Post extends QueryParams
{
    public Strings $expand;

    public string $priceChannel;

    #[Pattern('^[A-Z]{2}$')]
    public string $priceCountry;

    #[Pattern('^[A-Z]{3}0?$')]
    public string $priceCurrency;

    public string $priceCustomerGroup;

    public Strings $priceCustomerGroupAssignments;

    public string $priceRecurrencePolicy;
}
