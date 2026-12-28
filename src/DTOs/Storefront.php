<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class Storefront extends DTO
{
    public string $checkoutUrlTemplate;

    public string $contactUrl;

    public string $cookiePolicyUrl;

    public string $faqUrl;

    public string $imprintUrl;

    public string $orderUrlTemplate;

    public string $privacyPolicyUrl;

    public string $refundPolicyUrl;

    public string $shippingPolicyUrl;

    public string $termsOfServiceUrl;
}
