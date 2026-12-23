<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ShippingDraftDeliveries;
use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class ShippingDraft extends DTO
{
    public CustomFieldsDraft $custom;

    public ShippingDraftDeliveries $deliveries;

    public ExternalTaxRateDraft $externalTaxRate;

    #[Required]
    public string $key;

    #[Required]
    public BaseAddress $shippingAddress;

    public ShippingMethodReference $shippingMethod;

    #[Discriminator('type', ['Classification' => ClassificationShippingRateInputDraft::class, 'Score' => ScoreShippingRateInputDraft::class])]
    public ClassificationShippingRateInputDraft|ScoreShippingRateInputDraft $shippingRateInput;
}
