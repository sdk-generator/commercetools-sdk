<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

/**
 * Represents errors related to authentication and authorization in a format conforming to the [OAuth 2.0 specification](https://datatracker.ietf.org/doc/html/rfc6749#section-5.2).
 */
final class AuthErrorResponse extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'error',
        'errors',
        'message',
        'statusCode',
    ];

    /**
     * Error code as per the [OAuth 2.0 specification](https://datatracker.ietf.org/doc/html/rfc6749#section-5.2). For example: `"access_denied"`.
     */
    public string $error;
    /**
     * Plain text description of the first error.
     */
    public string $error_description;
    /**
     * Authentication and authorization-related errors returned for a request.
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
            'error' => is_string($value) ? $this->error = $value : parent::assignMember($name, $value),
            'error_description' => is_string($value) ? $this->error_description = $value : parent::assignMember($name, $value),
            'errors' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->errors = new \CommercetoolsSDK\Collections\ErrorObjectArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\ErrorObject::class)) : parent::assignMember($name, $value),
            'message' => is_string($value) ? $this->message = $value : parent::assignMember($name, $value),
            'statusCode' => is_int($value) ? $this->statusCode = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
