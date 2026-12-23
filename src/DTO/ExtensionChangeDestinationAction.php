<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class ExtensionChangeDestinationAction extends DTO
{
    #[Required]
    public string $action;

    #[Discriminator('type', ['AWSLambda' => AWSLambdaDestination::class, 'GoogleCloudFunction' => GoogleCloudFunctionDestination::class, 'HTTP' => HttpDestination::class]), Required]
    public AWSLambdaDestination|GoogleCloudFunctionDestination|HttpDestination $destination;
}
