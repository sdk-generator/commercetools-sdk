<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\StagedQuoteState;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StagedQuote extends DTO
{
    #[Required]
    public string $createdAt;

    #[Required]
    public string $id;

    #[Required]
    public string $lastModifiedAt;

    #[Required]
    public int $version;

    public BusinessUnitKeyReference $businessUnit;

    public CreatedBy $createdBy;

    public CustomFields $custom;

    public CustomerReference $customer;

    public string $key;

    public LastModifiedBy $lastModifiedBy;

    public string $purchaseOrderNumber;

    #[Required]
    public CartReference $quotationCart;

    #[Required]
    public QuoteRequestReference $quoteRequest;

    public string $sellerComment;

    #[Required]
    public StagedQuoteState $stagedQuoteState;

    public StateReference $state;

    public StoreKeyReference $store;

    public string $validTo;
}
