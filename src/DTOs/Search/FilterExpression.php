<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Search;

final class FilterExpression extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'filter',
    ];

    public \CommercetoolsSDK\Collections\AndArray $filter;
}
