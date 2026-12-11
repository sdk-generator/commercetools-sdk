<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Project;

final class ChangeCurrenciesAction extends \CommercetoolsSDK\DTOs\Project\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'currencies',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * New value to set. Must not be empty.
     */
    public \CommercetoolsSDK\Collections\CurrenciesArray $currencies;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'currencies' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \CommercetoolsSDK\Collections\CurrenciesArray::class, 'string')) !== null ? $this->currencies = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
