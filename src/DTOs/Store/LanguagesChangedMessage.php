<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Store;

final class LanguagesChangedMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'lastModifiedAt',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * [Locales](ctp:api:type:Locale) added to the [Store](ctp:api:type:Store) after the [Set Languages](ctp:api:type:StoreSetLanguagesAction) update action.
     */
    public \TypedArray\StringArray $addedLanguages;
    /**
     * [Locales](ctp:api:type:Locale) removed from the [Store](ctp:api:type:Store) during the [Set Languages](ctp:api:type:StoreSetLanguagesAction) update action.
     */
    public \TypedArray\StringArray $removedLanguages;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'addedLanguages' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->addedLanguages = $list : parent::assignMember($name, $value),
            'removedLanguages' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->removedLanguages = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
