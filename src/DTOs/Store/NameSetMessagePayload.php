<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Store;

final class NameSetMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    public \CommercetoolsSDK\DTOs\LocalizedString $name;
    /**
     * Names set for the [Store](ctp:api:type:Store) in different locales.
     */
    public \CommercetoolsSDK\Collections\LocalizedStringArray $nameAllLocales;
}
