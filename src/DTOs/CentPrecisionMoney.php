<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\MoneyType;
use \SDKRuntime\Attributes\{Format, Pattern, Range, Required};
use \SDKRuntime\Models\DTO;

final class CentPrecisionMoney extends DTO
{
    #[Required]
    public int $centAmount;

    #[Required, Pattern('^[A-Z]{3}0?$')]
    public string $currencyCode;

    #[Required, Format('int32'), Range(max: 3)]
    public int $fractionDigits;

    #[Required]
    public MoneyType $type;
}
