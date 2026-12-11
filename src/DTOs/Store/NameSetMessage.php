<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Store;

final class NameSetMessage extends \CommercetoolsSDK\DTOs\Message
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

    public \CommercetoolsSDK\DTOs\LocalizedString $name;
    /**
     * Names set for the [Store](ctp:api:type:Store) in different locales.
     */
    public \CommercetoolsSDK\Collections\LocalizedStringArray $nameAllLocales;
}
