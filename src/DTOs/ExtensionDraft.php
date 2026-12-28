<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{ExtensionResourceIdentifierArray, ExtensionTriggerArray, Strings};
use \SDKRuntime\Attributes\{Discriminator, Length, Pattern, Range, Required};
use \SDKRuntime\Models\DTO;

final class ExtensionDraft extends DTO
{
    public ExtensionAdditionalContextDraft $additionalContext;

    #[Length(max: 5)]
    public ExtensionResourceIdentifierArray $dependencies;

    #[Discriminator('type', ['AWSLambda' => AWSLambdaDestination::class, 'GoogleCloudFunction' => GoogleCloudFunctionDestination::class, 'HTTP' => HttpDestination::class]), Required]
    public AWSLambdaDestination|GoogleCloudFunctionDestination|HttpDestination $destination;

    #[Length(max: 3)]
    public Strings $expansionPaths;

    #[Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $key;

    #[Range(max: 10000)]
    public int $timeoutInMs;

    #[Required]
    public ExtensionTriggerArray $triggers;
}
