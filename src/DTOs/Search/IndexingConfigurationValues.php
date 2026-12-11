<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Search;

final class IndexingConfigurationValues extends \SDKGenerator\Runtime\DTO
{
    /**
     * Date and time (UTC) the Project was last updated. Only present on Projects last modified after 1 February 2019.
     * Format: date-time
     */
    public string $lastModifiedAt;
    public \CommercetoolsSDK\DTOs\LastModifiedBy $lastModifiedBy;
    public \CommercetoolsSDK\Enums\IndexingConfigurationStatusEnum $status;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'lastModifiedAt' => is_string($value) ? $this->lastModifiedAt = $value : parent::assignMember($name, $value),
            'status' => is_string($value) ? $this->status = \CommercetoolsSDK\Enums\IndexingConfigurationStatusEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
