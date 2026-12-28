<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class EstimatedDelivery extends DTO
{
    public string $from;

    public string $until;
}
