<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\RecurrencePolicyReferenceArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ApplicableRecurrencePolicies extends DTO
{
    #[Required]
    public string $type;

    #[Required, Length(min: 1, max: 20)]
    public RecurrencePolicyReferenceArray $recurrencePolicies;
}
