<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Enums\{OrderSearchMatchType, SearchFieldType};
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

    public OrderSearchMatchType $mustMatch;

    #[Required, NullableField]
    public mixed $value;
}
