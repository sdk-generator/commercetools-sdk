<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\{OrderFromCartDraftOrderState, PaymentState, ShipmentState};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class OrderFromCartDraft extends DTO
{
    public CartResourceIdentifier $cart;

    public CustomFieldsDraft $custom;

    public string $id;

    public string $orderNumber;

    public OrderFromCartDraftOrderState $orderState;

    public PaymentState $paymentState;

    public string $purchaseOrderNumber;

    public ShipmentState $shipmentState;

    public StateResourceIdentifier $state;

    #[Required]
    public int $version;
}
