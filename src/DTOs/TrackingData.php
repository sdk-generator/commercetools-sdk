<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class TrackingData extends DTO
{
    public string $carrier;

    public bool $isReturn;

    public string $provider;

    public string $providerTransaction;

    public string $trackingId;
}
