<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\SearchFieldType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SearchDateTimeRangeValue extends DTO
{
    public float $boost;

    #[Required]
    public string $field;

    public SearchFieldType $fieldType;

    public string $gt;

    public string $gte;

    public string $lt;

    public string $lte;
}
