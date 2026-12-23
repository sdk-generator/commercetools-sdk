<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class ApiClientDraft extends DTO
{
    #[Format('int32'), Range(min: 3600, max: 604800)]
    public int $accessTokenValiditySeconds;

    public int $deleteDaysAfterCreation;

    #[Required]
    public string $name;

    #[Format('int32'), Range(min: 30, max: 31536000)]
    public int $refreshTokenValiditySeconds;

    #[Required]
    public string $scope;
}
