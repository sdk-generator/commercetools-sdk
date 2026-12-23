<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\LocalizedString;
use \SDKRuntime\Models\DTO;

final class UserProvidedIdentifiers extends DTO
{
    public ContainerAndKey $containerAndKey;

    public string $customerNumber;

    public string $externalId;

    public string $key;

    public string $orderNumber;

    public string $sku;

    public LocalizedString $slug;
}
