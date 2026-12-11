<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Category;

final class SetAssetSourcesAction extends \CommercetoolsSDK\DTOs\Category\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'sources',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * New value to set. Either `assetId` or `assetKey` is required.
     */
    public string $assetId;
    /**
     * New value to set. Either `assetId` or `assetKey` is required.
     */
    public string $assetKey;
    /**
     * Must not be empty. At least one entry is required.
     */
    public \CommercetoolsSDK\Collections\Asset\SourceArray $sources;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'assetId' => is_string($value) ? $this->assetId = $value : parent::assignMember($name, $value),
            'assetKey' => is_string($value) ? $this->assetKey = $value : parent::assignMember($name, $value),
            'sources' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->sources = new \CommercetoolsSDK\Collections\Asset\SourceArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Asset\Source::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
