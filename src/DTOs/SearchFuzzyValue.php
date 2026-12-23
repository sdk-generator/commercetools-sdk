<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\{SearchFieldType, SearchMatchType};
use \SDKRuntime\Attributes\{Format, NullableField, Range, Required};
use \SDKRuntime\Models\DTO;

final class SearchFuzzyValue extends DTO
{
    public float $boost;

    #[Required]
    public string $field;

    public SearchFieldType $fieldType;

    public string $language;

    #[Required, Format('int32'), Range(min: 0, max: 2)]
    public int $level;

    public SearchMatchType $mustMatch;

    #[Required, NullableField]
    public mixed $value;
}
