<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\OrderLineItemRemovedMessagePayloadNewState;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class OrderLineItemRemovedMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public string $lineItemId;

    public string $lineItemKey;

    public Price $newPrice;

    #[Required]
    public int $newQuantity;

    public ItemShippingDetails $newShippingDetail;

    #[Required]
    public OrderLineItemRemovedMessagePayloadNewState $newState;

    public TaxedItemPrice $newTaxedPrice;

    #[Required]
    public CentPrecisionMoney $newTotalPrice;

    #[Required]
    public int $removedQuantity;
}
