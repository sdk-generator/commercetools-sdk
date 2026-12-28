<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\RecurrencePolicyResourceIdentifierArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ApplicableRecurrencePoliciesDraft extends DTO
{
    #[Required]
    public string $type;

    #[Required, Length(min: 1, max: 20)]
    public RecurrencePolicyResourceIdentifierArray $recurrencePolicies;
}
