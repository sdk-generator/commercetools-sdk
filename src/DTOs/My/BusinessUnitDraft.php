<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\My;

class BusinessUnitDraft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'key',
        'name',
        'unitType',
    ];

    protected const array VALIDATION = [
        'key' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[A-Za-z0-9_-]+$',
        ],
    ];

    /**
     * Addresses used by the Business Unit.
     */
    public \CommercetoolsSDK\Collections\Base\AddressArray $addresses;
    /**
     * Indexes of entries in `addresses` to set as billing addresses.
     * The `billingAddressIds` of the [Customer](ctp:api:type:Customer) will be replaced by these addresses.
     */
    public \TypedArray\IntegerArray $billingAddresses;
    /**
     * Email address of the Business Unit.
     */
    public string $contactEmail;
    public \CommercetoolsSDK\DTOs\Custom\FieldsDraft $custom;
    /**
     * Index of the entry in `addresses` to set as the default billing address.
     */
    public int $defaultBillingAddress;
    /**
     * Index of the entry in `addresses` to set as the default shipping address.
     */
    public int $defaultShippingAddress;
    /**
     * User-defined unique identifier for the BusinessUnit.
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    /**
     * Name of the Business Unit.
     */
    public string $name;
    /**
     * Indexes of entries in `addresses` to set as shipping addresses.
     * The `shippingAddressIds` of the [Customer](ctp:api:type:Customer) will be replaced by these addresses.
     */
    public \TypedArray\IntegerArray $shippingAddresses;
    public \CommercetoolsSDK\Enums\Type\BusinessUnitEnum $unitType;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'addresses' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->addresses = new \CommercetoolsSDK\Collections\Base\AddressArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Base\Address::class)) : parent::assignMember($name, $value),
            'billingAddresses' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\IntegerArray::class, 'int')) !== null ? $this->billingAddresses = $list : parent::assignMember($name, $value),
            'contactEmail' => is_string($value) ? $this->contactEmail = $value : parent::assignMember($name, $value),
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\FieldsDraft($value) : parent::assignMember($name, $value),
            'defaultBillingAddress' => is_int($value) ? $this->defaultBillingAddress = $value : parent::assignMember($name, $value),
            'defaultShippingAddress' => is_int($value) ? $this->defaultShippingAddress = $value : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            'shippingAddresses' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\IntegerArray::class, 'int')) !== null ? $this->shippingAddresses = $list : parent::assignMember($name, $value),
            'unitType' => is_string($value) ? $this->unitType = \CommercetoolsSDK\Enums\Type\BusinessUnitEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
