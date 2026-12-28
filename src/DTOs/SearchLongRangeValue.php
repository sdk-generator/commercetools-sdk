<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\SearchFieldType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SearchLongRangeValue extends DTO
{
    public float $boost;

    #[Required]
    public string $field;

    public SearchFieldType $fieldType;

    public int $gt;

    public int $gte;

    public int $lt;

    public int $lte;
}
