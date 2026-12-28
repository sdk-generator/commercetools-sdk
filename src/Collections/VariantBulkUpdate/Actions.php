<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections\VariantBulkUpdate;

use \CommercetoolsSDK\DTOs\{
    VariantAddAssetAction, VariantAddExternalImageAction, VariantChangeAssetNameAction, VariantChangeAssetOrderAction,
    VariantMoveImageToPositionAction, VariantRemoveAssetAction, VariantRemoveImageAction,
    VariantSetAssetCustomFieldAction, VariantSetAssetCustomTypeAction, VariantSetAssetDescriptionAction,
    VariantSetAssetKeyAction, VariantSetAssetSourcesAction, VariantSetAssetTagsAction, VariantSetAssetsAction,
    VariantSetAttributeAction, VariantSetAttributesAction, VariantSetImageLabelAction, VariantSetImagesAction,
    VariantSetKeyAction, VariantSetSkuAction
};
use \CommercetoolsSDK\DTOs\VariantUpdateAction\{Option21, Option22, Option23};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Actions extends TypedCollection
{
    #[Discriminator('action', ['addAsset' => VariantAddAssetAction::class, 'addExternalImage' => VariantAddExternalImageAction::class, 'changeAssetName' => VariantChangeAssetNameAction::class, 'changeAssetOrder' => VariantChangeAssetOrderAction::class, 'moveImageToPosition' => VariantMoveImageToPositionAction::class, 'publish' => Option21::class, 'removeAsset' => VariantRemoveAssetAction::class, 'removeImage' => VariantRemoveImageAction::class, 'removeStagedChanges' => Option22::class, 'setAssetCustomField' => VariantSetAssetCustomFieldAction::class, 'setAssetCustomType' => VariantSetAssetCustomTypeAction::class, 'setAssetDescription' => VariantSetAssetDescriptionAction::class, 'setAssetKey' => VariantSetAssetKeyAction::class, 'setAssetSources' => VariantSetAssetSourcesAction::class, 'setAssetTags' => VariantSetAssetTagsAction::class, 'setAssets' => VariantSetAssetsAction::class, 'setAttribute' => VariantSetAttributeAction::class, 'setAttributes' => VariantSetAttributesAction::class, 'setImageLabel' => VariantSetImageLabelAction::class, 'setImages' => VariantSetImagesAction::class, 'setKey' => VariantSetKeyAction::class, 'setSku' => VariantSetSkuAction::class, 'unpublish' => Option23::class])]
    protected VariantAddAssetAction|VariantAddExternalImageAction|VariantChangeAssetNameAction|VariantChangeAssetOrderAction|VariantMoveImageToPositionAction|VariantRemoveAssetAction|VariantRemoveImageAction|VariantSetAssetCustomFieldAction|VariantSetAssetCustomTypeAction|VariantSetAssetDescriptionAction|VariantSetAssetKeyAction|VariantSetAssetSourcesAction|VariantSetAssetTagsAction|VariantSetAssetsAction|VariantSetAttributeAction|VariantSetAttributesAction|VariantSetImageLabelAction|VariantSetImagesAction|VariantSetKeyAction|VariantSetSkuAction|Option21|Option22|Option23 $type;
}
