<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CloudEventsPayload extends DTO
{
    #[Required]
    public DeliveryPayload $data;

    public string $dataref;

    #[Required]
    public string $id;

    public string $sequence;

    public string $sequencetype;

    #[Required]
    public string $source;

    #[Required]
    public string $specversion;

    #[Required]
    public string $subject;

    #[Required]
    public string $time;

    #[Required]
    public string $type;
}
