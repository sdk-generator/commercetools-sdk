<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Agent\ResponsesMultipart;

/**
 * `multipart/form-data` body for a [/responses](/api/projects/intake#create-a-cart-quote-request-or-shopping-list) request when files are attached. The JSON fields go in the `payload` part; files go in `files` parts.
 */
final class Request extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'payload',
    ];

    protected const array VALIDATION = [
        'files' => [
            'minItems' => 1,
            'maxItems' => 3,
        ],
    ];

    /**
     * Supporting files. Repeat this part for each file. Maximum of 3 files, 20 MB each. Allowed content types: `application/pdf`, `text/plain`, `text/csv`, `application/vnd.openxmlformats-officedocument.wordprocessingml.document`, `application/vnd.openxmlformats-officedocument.spreadsheetml.sheet`, `message/rfc822`, `text/markdown`, `text/html`.
     */
    public \TypedArray\StringArray $files {
        set {
            $this->assigning('files', $value);
            $this->files = $value;
        }
    }
    public \CommercetoolsSDK\DTOs\Agent\ResponsesPayload $payload;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'payload' => $value instanceof \stdClass ? $this->payload = new \CommercetoolsSDK\DTOs\Agent\ResponsesPayload($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
