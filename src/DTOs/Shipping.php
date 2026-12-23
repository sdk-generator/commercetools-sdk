<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class Shipping extends DTO
{
    #[Required]
    public Address $shippingAddress;

    public CustomFields $shippingCustomFields;

    #[Required]
    public ShippingInfo $shippingInfo;

    #[Required]
    public string $shippingKey;

    #[Discriminator('type', ['Classification' => ClassificationShippingRateInput::class, 'Score' => ScoreShippingRateInput::class])]
    public ClassificationShippingRateInput|ScoreShippingRateInput $shippingRateInput;
}
