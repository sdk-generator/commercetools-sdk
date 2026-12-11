<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class TaxCategory extends \CommercetoolsSDK\DTOs\Base\Resource
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'lastModifiedAt',
        'name',
        'rates',
        'version',
    ];

    protected const array VALIDATION = [
        'key' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[A-Za-z0-9_-]+$',
        ],
    ];

    public \CommercetoolsSDK\DTOs\CreatedBy $createdBy;
    /**
     * Description of the TaxCategory.
     */
    public string $description;
    /**
     * User-defined unique identifier of the TaxCategory.
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    public \CommercetoolsSDK\DTOs\LastModifiedBy $lastModifiedBy;
    /**
     * Name of the TaxCategory.
     */
    public string $name;
    /**
     * Tax rates and subrates of states and countries. Each TaxRate in the array has a unique ID.
     */
    public \CommercetoolsSDK\Collections\TaxRateArray $rates;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'description' => is_string($value) ? $this->description = $value : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            'rates' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->rates = new \CommercetoolsSDK\Collections\TaxRateArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\TaxRate::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
