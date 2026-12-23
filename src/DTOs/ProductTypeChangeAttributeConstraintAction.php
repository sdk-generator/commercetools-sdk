<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Pattern, Required, Wire};
use \SDKRuntime\Models\DTO;

final class ProductTypeChangeAttributeConstraintAction extends DTO
{
    #[Required]
    public string $action;

    #[Required, Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $attributeName;

    #[Wire('newValue')]
    public const string NEWVALUE = 'None';
}
