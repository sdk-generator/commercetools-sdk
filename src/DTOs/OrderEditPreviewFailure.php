<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\OrderEditPreviewFailureErrors;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class OrderEditPreviewFailure extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public OrderEditPreviewFailureErrors $errors;
}
