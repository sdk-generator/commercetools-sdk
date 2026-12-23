<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\CartSetCartTotalTaxActionExternalTaxPortions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CartSetCartTotalTaxAction extends DTO
{
    #[Required]
    public string $action;

    public CartSetCartTotalTaxActionExternalTaxPortions $externalTaxPortions;

    #[Required]
    public Money $externalTotalGross;
}
