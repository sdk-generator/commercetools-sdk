<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\{OrderFromQuoteDraftOrderState, PaymentState, ShipmentState};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class OrderFromQuoteDraft extends DTO
{
    public string $orderNumber;

    public OrderFromQuoteDraftOrderState $orderState;

    public PaymentState $paymentState;

    #[Required]
    public QuoteResourceIdentifier $quote;

    public bool $quoteStateToAccepted;

    public ShipmentState $shipmentState;

    public StateResourceIdentifier $state;

    #[Required]
    public int $version;
}
