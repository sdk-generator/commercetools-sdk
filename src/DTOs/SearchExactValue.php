<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\NullableMixeds;
use \CommercetoolsSDK\Enums\SearchFieldType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SearchExactValue extends DTO
{
    public float $boost;

    #[Required]
    public string $field;

    public SearchFieldType $fieldType;

    public bool $caseInsensitive;

    public string $language;

    public mixed $value;

    public NullableMixeds $values;
}
