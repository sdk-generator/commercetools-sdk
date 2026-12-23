<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\CentPrecisionMoneyDraftType;
use \SDKRuntime\Attributes\{Format, Pattern, Range, Required};
use \SDKRuntime\Models\DTO;

final class CentPrecisionMoneyDraft extends DTO
{
    public int $centAmount;

    #[Required, Pattern('^[A-Z]{3}0?$')]
    public string $currencyCode;

    #[Format('int32'), Range(max: 3)]
    public int $fractionDigits;

    public CentPrecisionMoneyDraftType $type;
}
