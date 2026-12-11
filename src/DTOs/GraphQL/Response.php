<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\GraphQL;

/**
 * `error` is present in the response only if the GraphQL query was unsuccessful.
 */
final class Response extends \SDKGenerator\Runtime\DTO
{
    /**
     * JSON object that contains the results of a GraphQL query.
     */
    public mixed $data;
    /**
     * Errors that the GraphQL query returns.
     */
    public \CommercetoolsSDK\Collections\GraphQL\ErrorArray $errors;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'errors' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->errors = new \CommercetoolsSDK\Collections\GraphQL\ErrorArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\GraphQL\Error::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
