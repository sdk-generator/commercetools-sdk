<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class BusinessUnitCreatedMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Discriminator('unitType', ['Company' => Company::class, 'Division' => Division::class]), Required]
    public Company|Division $businessUnit;
}
