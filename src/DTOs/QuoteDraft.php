<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class QuoteDraft extends DTO
{
    public CustomFieldsDraft $custom;

    #[Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $key;

    #[Required]
    public StagedQuoteResourceIdentifier $stagedQuote;

    public bool $stagedQuoteStateToSent;

    #[Required]
    public int $stagedQuoteVersion;

    public StateReference $state;
}
