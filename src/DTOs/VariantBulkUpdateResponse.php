<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\VariantBulkUpdateResponseResults;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class VariantBulkUpdateResponse extends DTO
{
    #[Required, Format('int32')]
    public int $failureCount;

    #[Required]
    public VariantBulkUpdateResponseResults $results;

    #[Required, Format('int32')]
    public int $successCount;
}
