<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{ExtensionDependencies, ExtensionTriggers, Strings};
use \SDKRuntime\Attributes\{Discriminator, Items, Length, Pattern, Range, Required};
use \SDKRuntime\Models\DTO;

final class Extension extends DTO
{
    #[Required]
    public string $createdAt;

    #[Required]
    public string $id;

    #[Required]
    public string $lastModifiedAt;

    #[Required]
    public int $version;

    public ExtensionAdditionalContext $additionalContext;

    public CreatedBy $createdBy;

    #[Items(max: 5)]
    public ExtensionDependencies $dependencies;

    #[Discriminator('type', ['AWSLambda' => AWSLambdaDestination::class, 'GoogleCloudFunction' => GoogleCloudFunctionDestination::class, 'HTTP' => HttpDestination::class]), Required]
    public AWSLambdaDestination|GoogleCloudFunctionDestination|HttpDestination $destination;

    #[Items(max: 3)]
    public Strings $expansionPaths;

    #[Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $key;

    public LastModifiedBy $lastModifiedBy;

    #[Range(max: 10000)]
    public int $timeoutInMs;

    #[Required]
    public ExtensionTriggers $triggers;
}
