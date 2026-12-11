<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Search;

final class NotExpression extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'not',
    ];

    public \CommercetoolsSDK\Collections\AndArray $not;
}
