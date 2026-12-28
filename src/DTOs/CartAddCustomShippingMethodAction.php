<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\DeliveryDraftArray;
use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class CartAddCustomShippingMethodAction extends DTO
{
    #[Required]
    public string $action;

    public CustomFieldsDraft $custom;

    public DeliveryDraftArray $deliveries;

    public ExternalTaxRateDraft $externalTaxRate;

    #[Required]
    public BaseAddress $shippingAddress;

    #[Required]
    public string $shippingKey;

    #[Required]
    public string $shippingMethodName;

    #[Required]
    public ShippingRateDraft $shippingRate;

    #[Discriminator('type', ['Classification' => ClassificationShippingRateInputDraft::class, 'Score' => ScoreShippingRateInputDraft::class])]
    public ClassificationShippingRateInputDraft|ScoreShippingRateInputDraft $shippingRateInput;

    public TaxCategoryResourceIdentifier $taxCategory;
}
