<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{LocalizedString, StateReferenceArray};
use \CommercetoolsSDK\Collections\State\Roles;
use \CommercetoolsSDK\Enums\StateTypeEnum;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class State extends DTO
{
    #[Required]
    public string $createdAt;

    #[Required]
    public string $id;

    #[Required]
    public string $lastModifiedAt;

    #[Required]
    public int $version;

    #[Required]
    public bool $builtIn;

    public CreatedBy $createdBy;

    public LocalizedString $description;

    #[Required]
    public bool $initial;

    #[Required]
    public string $key;

    public LastModifiedBy $lastModifiedBy;

    public LocalizedString $name;

    public Roles $roles;

    public StateReferenceArray $transitions;

    #[Required]
    public StateTypeEnum $type;
}
