<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\NullableMixedMap;
use \CommercetoolsSDK\Enums\ChannelRoleEnum;
use \SDKRuntime\Attributes\{AdditionalProperties, Required};
use \SDKRuntime\Models\DTO;

final class MissingRoleOnChannelError extends DTO
{
    #[Required]
    public string $code;

    #[Required]
    public string $message;

    public ChannelResourceIdentifier $channel;

    #[Required]
    public ChannelRoleEnum $missingRole;

    #[AdditionalProperties]
    public NullableMixedMap $additionalProperties;
}
