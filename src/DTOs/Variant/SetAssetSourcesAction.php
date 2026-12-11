<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Variant;

final class SetAssetSourcesAction extends \CommercetoolsSDK\DTOs\Variant\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'sources',
    ];

    protected const array VALIDATION = [
        'sources' => [
            'minItems' => 1,
        ],
    ];

    /**
     * The `id` of the Asset to update.
     */
    public string $assetId;
    /**
     * The `key` of the Asset to update.
     */
    public string $assetKey;
    /**
     * Value to set.
     */
    public \CommercetoolsSDK\Collections\Asset\SourceArray $sources {
        set {
            $this->assigning('sources', $value);
            $this->sources = $value;
        }
    }
    /**
     * Whether only the staged Asset is updated. If `false`, both the current and staged Asset is updated.
     */
    public bool $staged;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'assetId' => is_string($value) ? $this->assetId = $value : parent::assignMember($name, $value),
            'assetKey' => is_string($value) ? $this->assetKey = $value : parent::assignMember($name, $value),
            'sources' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->sources = new \CommercetoolsSDK\Collections\Asset\SourceArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Asset\Source::class)) : parent::assignMember($name, $value),
            'staged' => is_bool($value) ? $this->staged = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
