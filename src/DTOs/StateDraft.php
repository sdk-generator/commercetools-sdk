<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{LocalizedString, StateResourceIdentifierArray};
use \CommercetoolsSDK\Collections\StateDraft\Roles;
use \CommercetoolsSDK\Enums\StateTypeEnum;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StateDraft extends DTO
{
    public LocalizedString $description;

    public bool $initial;

    #[Required]
    public string $key;

    public LocalizedString $name;

    public Roles $roles;

    public StateResourceIdentifierArray $transitions;

    #[Required]
    public StateTypeEnum $type;
}
