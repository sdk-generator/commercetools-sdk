<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\GraphQL;

/**
 * Contains an error message, the location of the code that caused the error, and other information to help you correct the error.
 */
final class Error extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'extensions',
        'locations',
        'message',
    ];

    public \CommercetoolsSDK\DTOs\GraphQL\ErrorObject $extensions;
    /**
     * Location within your query where the error occurred.
     */
    public \CommercetoolsSDK\Collections\GraphQL\ErrorLocationArray $locations;
    /**
     * Detailed description of the error explaining the root cause of the problem and suggesting how to correct the error.
     */
    public string $message;
    /**
     * Query fields listed in order from the root of the query response up to the field in which the error occurred. `path` is displayed in the response only if an error is associated with a particular field in the query result.
     *
     * @var list<mixed>
     */
    public array $path;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'extensions' => $value instanceof \stdClass ? $this->extensions = new \CommercetoolsSDK\DTOs\GraphQL\ErrorObject($value) : parent::assignMember($name, $value),
            'locations' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->locations = new \CommercetoolsSDK\Collections\GraphQL\ErrorLocationArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\GraphQL\ErrorLocation::class)) : parent::assignMember($name, $value),
            'message' => is_string($value) ? $this->message = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
