<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{LocalizedString, StoreNameSetMessagePayloadNameAllLocales};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StoreNameSetMessagePayload extends DTO
{
    #[Required]
    public string $type;

    public LocalizedString $name;

    public StoreNameSetMessagePayloadNameAllLocales $nameAllLocales;
}
