<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Payment;

final class Method extends \CommercetoolsSDK\DTOs\Base\Resource
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'default',
        'id',
        'lastModifiedAt',
        'paymentMethodStatus',
        'version',
    ];

    protected const array VALIDATION = [
        'key' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[A-Za-z0-9_-]+$',
        ],
    ];

    public \CommercetoolsSDK\DTOs\BusinessUnit\KeyReference $businessUnit;
    public \CommercetoolsSDK\DTOs\CreatedBy $createdBy;
    public \CommercetoolsSDK\DTOs\Custom\Fields $custom;
    public \CommercetoolsSDK\DTOs\Customer\Reference $customer;
    /**
     * Indicates if the PaymentMethod is the default.
     *
     * The default applies per Customer, Business Unit, or the combination of both (Associate).
     */
    public bool $default;
    /**
     * Account or instance of the payment interface when multiple accounts are used (per interface).
     */
    public string $interfaceAccount;
    /**
     * User-defined unique identifier of the PaymentMethod.
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    public \CommercetoolsSDK\DTOs\LastModifiedBy $lastModifiedBy;
    /**
     * Payment Method used for the Payment—for example, a credit card or direct debit.
     */
    public string $method;
    public \CommercetoolsSDK\DTOs\LocalizedString $name;
    /**
     * Payment service that processes the Payment—for example, a PSP.
     */
    public string $paymentInterface;
    /**
     * Status of the PaymentMethod.
     */
    public \CommercetoolsSDK\Enums\RuleStatusEnum $paymentMethodStatus;
    public \CommercetoolsSDK\DTOs\Payment\MethodToken $token;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'businessUnit' => $value instanceof \stdClass ? $this->businessUnit = new \CommercetoolsSDK\DTOs\BusinessUnit\KeyReference($value) : parent::assignMember($name, $value),
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\Fields($value) : parent::assignMember($name, $value),
            'default' => is_bool($value) ? $this->default = $value : parent::assignMember($name, $value),
            'interfaceAccount' => is_string($value) ? $this->interfaceAccount = $value : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'method' => is_string($value) ? $this->method = $value : parent::assignMember($name, $value),
            'paymentInterface' => is_string($value) ? $this->paymentInterface = $value : parent::assignMember($name, $value),
            'paymentMethodStatus' => is_string($value) ? $this->paymentMethodStatus = \CommercetoolsSDK\Enums\RuleStatusEnum::from($value) : parent::assignMember($name, $value),
            'token' => $value instanceof \stdClass ? $this->token = new \CommercetoolsSDK\DTOs\Payment\MethodToken($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
