<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\My;

final class CustomerSignin extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'email',
        'password',
    ];

    /**
     * - If `MergeWithExistingCustomerCart`, [LineItems](ctp:api:type:LineItem) of the anonymous Cart are merged with the recently modified active Customer Cart.
     * - If `UseAsNewActiveCustomerCart`, the anonymous Cart is used as the new active Customer Cart, and no [LineItems](ctp:api:type:LineItem) are merged.
     */
    public \CommercetoolsSDK\Enums\AnonymousCartSignInModeEnum $activeCartSignInMode;
    /**
     * Email address of the Customer treated as [case-insensitive](/api/customers-overview#email-case-insensitivity).
     */
    public string $email;
    /**
     * Password of the Customer.
     */
    public string $password;
    /**
     * Whether the [LineItem](ctp:api:type:LineItem) Product data (`name`, `variant`, and `productType`) of the returned Cart is updated. If `false`, only the prices, discounts, and tax rates are updated.
     */
    public bool $updateProductData;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'activeCartSignInMode' => is_string($value) ? $this->activeCartSignInMode = \CommercetoolsSDK\Enums\AnonymousCartSignInModeEnum::from($value) : parent::assignMember($name, $value),
            'email' => is_string($value) ? $this->email = $value : parent::assignMember($name, $value),
            'password' => is_string($value) ? $this->password = $value : parent::assignMember($name, $value),
            'updateProductData' => is_bool($value) ? $this->updateProductData = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
