<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\{
    VariantAddAssetAction, VariantAddExternalImageAction, VariantChangeAssetNameAction, VariantChangeAssetOrderAction,
    VariantMoveImageToPositionAction, VariantPublishAction, VariantRemoveAssetAction, VariantRemoveImageAction,
    VariantRemoveStagedChangesAction, VariantSetAssetCustomFieldAction, VariantSetAssetCustomTypeAction,
    VariantSetAssetDescriptionAction, VariantSetAssetKeyAction, VariantSetAssetSourcesAction, VariantSetAssetTagsAction,
    VariantSetAssetsAction, VariantSetAttributeAction, VariantSetAttributesAction, VariantSetImageLabelAction,
    VariantSetImagesAction, VariantSetKeyAction, VariantSetSkuAction, VariantUnpublishAction
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class VariantBulkUpdateActions extends TypedCollection
{
    #[Discriminator('action', ['addAsset' => VariantAddAssetAction::class, 'addExternalImage' => VariantAddExternalImageAction::class, 'changeAssetName' => VariantChangeAssetNameAction::class, 'changeAssetOrder' => VariantChangeAssetOrderAction::class, 'moveImageToPosition' => VariantMoveImageToPositionAction::class, 'publish' => VariantPublishAction::class, 'removeAsset' => VariantRemoveAssetAction::class, 'removeImage' => VariantRemoveImageAction::class, 'removeStagedChanges' => VariantRemoveStagedChangesAction::class, 'setAssetCustomField' => VariantSetAssetCustomFieldAction::class, 'setAssetCustomType' => VariantSetAssetCustomTypeAction::class, 'setAssetDescription' => VariantSetAssetDescriptionAction::class, 'setAssetKey' => VariantSetAssetKeyAction::class, 'setAssetSources' => VariantSetAssetSourcesAction::class, 'setAssetTags' => VariantSetAssetTagsAction::class, 'setAssets' => VariantSetAssetsAction::class, 'setAttribute' => VariantSetAttributeAction::class, 'setAttributes' => VariantSetAttributesAction::class, 'setImageLabel' => VariantSetImageLabelAction::class, 'setImages' => VariantSetImagesAction::class, 'setKey' => VariantSetKeyAction::class, 'setSku' => VariantSetSkuAction::class, 'unpublish' => VariantUnpublishAction::class])]
    protected VariantAddAssetAction|VariantAddExternalImageAction|VariantChangeAssetNameAction|VariantChangeAssetOrderAction|VariantMoveImageToPositionAction|VariantRemoveAssetAction|VariantRemoveImageAction|VariantSetAssetCustomFieldAction|VariantSetAssetCustomTypeAction|VariantSetAssetDescriptionAction|VariantSetAssetKeyAction|VariantSetAssetSourcesAction|VariantSetAssetTagsAction|VariantSetAssetsAction|VariantSetAttributeAction|VariantSetAttributesAction|VariantSetImageLabelAction|VariantSetImagesAction|VariantSetKeyAction|VariantSetSkuAction|VariantPublishAction|VariantRemoveStagedChangesAction|VariantUnpublishAction $type;
}
