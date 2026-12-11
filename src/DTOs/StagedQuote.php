<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class StagedQuote extends \CommercetoolsSDK\DTOs\Base\Resource
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'lastModifiedAt',
        'quotationCart',
        'quoteRequest',
        'stagedQuoteState',
        'version',
    ];

    public \CommercetoolsSDK\DTOs\BusinessUnit\KeyReference $businessUnit;
    public \CommercetoolsSDK\DTOs\CreatedBy $createdBy;
    public \CommercetoolsSDK\DTOs\Custom\Fields $custom;
    public \CommercetoolsSDK\DTOs\Customer\Reference $customer;
    /**
     * User-specific unique identifier of the staged quote.
     */
    public string $key;
    public \CommercetoolsSDK\DTOs\LastModifiedBy $lastModifiedBy;
    /**
     * The purchase order number is typically set by the [Buyer](/quotes-overview#buyer) on a [QuoteRequest](ctp:api:type:QuoteRequest) to
     * track the purchase order during the [quote and order flow](/api/quotes-overview#intended-workflow).
     */
    public string $purchaseOrderNumber;
    public \CommercetoolsSDK\DTOs\Cart\Reference $quotationCart;
    public \CommercetoolsSDK\DTOs\Quote\RequestReference $quoteRequest;
    /**
     * Message from the [Seller](/api/quotes-overview#seller) included in the offer.
     */
    public string $sellerComment;
    public \CommercetoolsSDK\Enums\StagedQuoteStateEnum $stagedQuoteState;
    public \CommercetoolsSDK\DTOs\State\Reference $state;
    public \CommercetoolsSDK\DTOs\Store\KeyReference $store;
    /**
     * Expiration date for the Quote. Once a Quote expires, it cannot be ordered.
     * Format: date-time
     */
    public string $validTo;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'businessUnit' => $value instanceof \stdClass ? $this->businessUnit = new \CommercetoolsSDK\DTOs\BusinessUnit\KeyReference($value) : parent::assignMember($name, $value),
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\Fields($value) : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'purchaseOrderNumber' => is_string($value) ? $this->purchaseOrderNumber = $value : parent::assignMember($name, $value),
            'sellerComment' => is_string($value) ? $this->sellerComment = $value : parent::assignMember($name, $value),
            'stagedQuoteState' => is_string($value) ? $this->stagedQuoteState = \CommercetoolsSDK\Enums\StagedQuoteStateEnum::from($value) : parent::assignMember($name, $value),
            'store' => $value instanceof \stdClass ? $this->store = new \CommercetoolsSDK\DTOs\Store\KeyReference($value) : parent::assignMember($name, $value),
            'validTo' => is_string($value) ? $this->validTo = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
