<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\MoneyType;
use \SDKRuntime\Attributes\{Format, Pattern, Range, Required};
use \SDKRuntime\Models\DTO;

final class HighPrecisionMoney extends DTO
{
    #[Required]
    public int $centAmount;

    #[Required, Pattern('^[A-Z]{3}0?$')]
    public string $currencyCode;

    #[Required, Format('int32'), Range(max: 20)]
    public int $fractionDigits;

    #[Required]
    public MoneyType $type;

    #[Required]
    public int $preciseAmount;
}
