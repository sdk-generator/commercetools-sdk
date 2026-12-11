<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Search;

final class OrExpression extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'or',
    ];

    public \CommercetoolsSDK\Collections\AndArray $or;
}
