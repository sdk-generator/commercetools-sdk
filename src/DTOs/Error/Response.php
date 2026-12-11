<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Error;

/**
 * Base representation of an error response containing common fields to all errors.
 */
class Response extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'message',
        'statusCode',
    ];

    /**
     * Errors returned for a request.
     *
     * A single error response can contain multiple errors if the errors are related to the same HTTP status code such as `400`.
     */
    public \CommercetoolsSDK\Collections\ErrorObjectArray $errors;
    /**
     * First error message in the `errors` array.
     */
    public string $message;
    /**
     * HTTP status code corresponding to the error.
     */
    public int $statusCode;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'errors' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->errors = new \CommercetoolsSDK\Collections\ErrorObjectArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\ErrorObject::class)) : parent::assignMember($name, $value),
            'message' => is_string($value) ? $this->message = $value : parent::assignMember($name, $value),
            'statusCode' => is_int($value) ? $this->statusCode = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
