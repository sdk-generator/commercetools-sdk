<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{GraphQLErrorLocations, NullableMixeds};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class GraphQLError extends DTO
{
    #[Required]
    public GraphQLErrorObject $extensions;

    #[Required]
    public GraphQLErrorLocations $locations;

    #[Required]
    public string $message;

    public NullableMixeds $path;
}
