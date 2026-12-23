<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Enums\{OrderSearchMatchType, SearchFieldType};
use \SDKRuntime\Attributes\{NullableField, Required};
use \SDKRuntime\Models\DTO;

final class SearchFullTextPrefixValue extends DTO
{
    public float $boost;

    #[Required]
    public string $field;

    public SearchFieldType $fieldType;

    public string $language;

    public OrderSearchMatchType $mustMatch;

    #[Required, NullableField]
    public mixed $value;
}
