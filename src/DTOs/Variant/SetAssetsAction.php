<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Variant;

final class SetAssetsAction extends \CommercetoolsSDK\DTOs\Variant\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'assets',
    ];

    /**
     * Assets to set for the Variant.
     */
    public \CommercetoolsSDK\Collections\Asset\DraftArray $assets;
    /**
     * Whether only the staged assets are set. If `false`, both the current and staged assets are updated.
     */
    public bool $staged;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'assets' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->assets = new \CommercetoolsSDK\Collections\Asset\DraftArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Asset\Draft::class)) : parent::assignMember($name, $value),
            'staged' => is_bool($value) ? $this->staged = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
