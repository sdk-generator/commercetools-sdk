<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ApplicableRecurrencePoliciesDraftRecurrencePolicies;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class ApplicableRecurrencePoliciesDraft extends DTO
{
    #[Required]
    public string $type;

    #[Required, Items(min: 1, max: 20)]
    public ApplicableRecurrencePoliciesDraftRecurrencePolicies $recurrencePolicies;
}
