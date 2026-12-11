<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\BusinessUnit\SearchIndexingStatus;

final class Response extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'status',
    ];

    protected const array VALIDATION = [
        'retryCount' => [
            'format' => 'int32',
        ],
    ];

    /**
     * Time when the status was last modified.
     * Format: date-time
     */
    public string $lastModifiedAt;
    /**
     * Indicates how many times the system tried to start indexing after failed attempts. The counter is set to null after an indexing finished successfully.
     * Format: int32
     */
    public int $retryCount {
        set {
            $this->assigning('retryCount', $value);
            $this->retryCount = $value;
        }
    }
    /**
     * Date and time (UTC) when the last indexing started.
     * Format: date-time
     */
    public string $startedAt;
    public \CommercetoolsSDK\DTOs\BusinessUnit\IndexingProgress $states;
    public \CommercetoolsSDK\Enums\IndexingStatusEnum $status;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'lastModifiedAt' => is_string($value) ? $this->lastModifiedAt = $value : parent::assignMember($name, $value),
            'retryCount' => is_int($value) ? $this->retryCount = $value : parent::assignMember($name, $value),
            'startedAt' => is_string($value) ? $this->startedAt = $value : parent::assignMember($name, $value),
            'states' => $value instanceof \stdClass ? $this->states = new \CommercetoolsSDK\DTOs\BusinessUnit\IndexingProgress($value) : parent::assignMember($name, $value),
            'status' => is_string($value) ? $this->status = \CommercetoolsSDK\Enums\IndexingStatusEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
