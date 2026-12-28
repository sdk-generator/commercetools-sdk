<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\{SearchFieldType, SearchMatchType};
use \SDKRuntime\Attributes\{NullableField, Required};
use \SDKRuntime\Models\DTO;

final class SearchFullTextPrefixValue extends DTO
{
    public float $boost;

    #[Required]
    public string $field;

    public SearchFieldType $fieldType;

    public string $language;

    public SearchMatchType $mustMatch;

    #[Required, NullableField]
    public mixed $value;
}
