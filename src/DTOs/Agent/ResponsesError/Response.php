<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Agent\ResponsesError;

/**
 * Error response from a [/responses](/api/projects/intake#create-a-cart-quote-request-or-shopping-list) request. Extends [ErrorResponse](ctp:api:type:ErrorResponse) with a `threadId` for support.
 */
final class Response extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'errors',
        'message',
        'statusCode',
    ];

    protected const array VALIDATION = [
        'errors' => [
            'minItems' => 1,
        ],
    ];

    /**
     * Errors returned for a request.
     *
     * A single error response can contain multiple errors if the errors are related to the same HTTP status code such as `400`.
     */
    public \CommercetoolsSDK\Collections\ErrorObjectArray $errors {
        set {
            $this->assigning('errors', $value);
            $this->errors = $value;
        }
    }
    /**
     * First error message in the `errors` array.
     */
    public string $message;
    /**
     * HTTP status code corresponding to the error.
     */
    public int $statusCode;
    /**
     * Identifier of the workflow run that raised the error. Present on errors raised once the workflow has started. Absent on errors raised while parsing the request, before the workflow starts.
     */
    public string $threadId;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'errors' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->errors = new \CommercetoolsSDK\Collections\ErrorObjectArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\ErrorObject::class)) : parent::assignMember($name, $value),
            'message' => is_string($value) ? $this->message = $value : parent::assignMember($name, $value),
            'statusCode' => is_int($value) ? $this->statusCode = $value : parent::assignMember($name, $value),
            'threadId' => is_string($value) ? $this->threadId = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
