<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{GraphQLErrorLocationArray, NullableMixeds};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class GraphQLError extends DTO
{
    #[Required]
    public GraphQLErrorObject $extensions;

    #[Required]
    public GraphQLErrorLocationArray $locations;

    #[Required]
    public string $message;

    public NullableMixeds $path;
}
