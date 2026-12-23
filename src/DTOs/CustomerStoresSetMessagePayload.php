<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{CustomerStoresSetMessagePayloadOldStores, CustomerStoresSetMessagePayloadStores};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CustomerStoresSetMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public CustomerStoresSetMessagePayloadOldStores $oldStores;

    #[Required]
    public CustomerStoresSetMessagePayloadStores $stores;
}
