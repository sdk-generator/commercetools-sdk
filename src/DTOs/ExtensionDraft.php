<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{ExtensionDraftDependencies, ExtensionDraftTriggers, Strings};
use \SDKRuntime\Attributes\{Discriminator, Items, Length, Pattern, Range, Required};
use \SDKRuntime\Models\DTO;

final class ExtensionDraft extends DTO
{
    public ExtensionAdditionalContextDraft $additionalContext;

    #[Items(max: 5)]
    public ExtensionDraftDependencies $dependencies;

    #[Discriminator('type', ['AWSLambda' => AWSLambdaDestination::class, 'GoogleCloudFunction' => GoogleCloudFunctionDestination::class, 'HTTP' => HttpDestination::class]), Required]
    public AWSLambdaDestination|GoogleCloudFunctionDestination|HttpDestination $destination;

    #[Items(max: 3)]
    public Strings $expansionPaths;

    #[Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $key;

    #[Range(max: 10000)]
    public int $timeoutInMs;

    #[Required]
    public ExtensionDraftTriggers $triggers;
}
