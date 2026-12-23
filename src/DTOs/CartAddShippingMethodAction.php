<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\CartAddShippingMethodActionDeliveries;
use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class CartAddShippingMethodAction extends DTO
{
    #[Required]
    public string $action;

    public CustomFieldsDraft $custom;

    public CartAddShippingMethodActionDeliveries $deliveries;

    public EstimatedDelivery $estimatedDelivery;

    public ExternalTaxRateDraft $externalTaxRate;

    #[Required]
    public BaseAddress $shippingAddress;

    #[Required]
    public string $shippingKey;

    #[Required]
    public ShippingMethodResourceIdentifier $shippingMethod;

    #[Discriminator('type', ['Classification' => ClassificationShippingRateInputDraft::class, 'Score' => ScoreShippingRateInputDraft::class])]
    public ClassificationShippingRateInputDraft|ScoreShippingRateInputDraft $shippingRateInput;
}
