<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\HighPrecisionMoneyDraftType;
use \SDKRuntime\Attributes\{Format, Pattern, Range, Required};
use \SDKRuntime\Models\DTO;

final class HighPrecisionMoneyDraft extends DTO
{
    public int $centAmount;

    #[Required, Pattern('^[A-Z]{3}0?$')]
    public string $currencyCode;

    #[Required, Format('int32'), Range(max: 20)]
    public int $fractionDigits;

    #[Required]
    public int $preciseAmount;

    public HighPrecisionMoneyDraftType $type;
}
