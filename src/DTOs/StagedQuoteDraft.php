<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class StagedQuoteDraft extends DTO
{
    public CustomFieldsDraft $custom;

    #[Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $key;

    #[Required]
    public QuoteRequestResourceIdentifier $quoteRequest;

    public bool $quoteRequestStateToAccepted;

    #[Required]
    public int $quoteRequestVersion;

    public StateReference $state;
}
