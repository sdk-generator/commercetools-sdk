<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections\ProductTailoringUpdate;

use \CommercetoolsSDK\DTOs\{
    ProductTailoringAddAssetAction, ProductTailoringAddExternalImageAction, ProductTailoringAddVariantAction,
    ProductTailoringChangeAssetNameAction, ProductTailoringChangeAssetOrderAction,
    ProductTailoringMoveImageToPositionAction, ProductTailoringRemoveAssetAction, ProductTailoringRemoveImageAction,
    ProductTailoringRemoveVariantAction, ProductTailoringSetAssetCustomFieldAction,
    ProductTailoringSetAssetCustomTypeAction, ProductTailoringSetAssetDescriptionAction,
    ProductTailoringSetAssetKeyAction, ProductTailoringSetAssetSourcesAction, ProductTailoringSetAssetTagsAction,
    ProductTailoringSetAttributeAction, ProductTailoringSetAttributeInAllVariantsAction,
    ProductTailoringSetDescriptionAction, ProductTailoringSetExternalImagesAction, ProductTailoringSetImageLabelAction,
    ProductTailoringSetKeyAction, ProductTailoringSetMetaAttributesAction, ProductTailoringSetMetaDescriptionAction,
    ProductTailoringSetMetaKeywordsAction, ProductTailoringSetMetaTitleAction, ProductTailoringSetNameAction,
    ProductTailoringSetProductAttributeAction, ProductTailoringSetSlugAction
};
use \CommercetoolsSDK\DTOs\ProductTailoringUpdateAction\{Option29, Option30};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Actions extends TypedCollection
{
    #[Discriminator('action', ['addAsset' => ProductTailoringAddAssetAction::class, 'addExternalImage' => ProductTailoringAddExternalImageAction::class, 'addVariant' => ProductTailoringAddVariantAction::class, 'changeAssetName' => ProductTailoringChangeAssetNameAction::class, 'changeAssetOrder' => ProductTailoringChangeAssetOrderAction::class, 'moveImageToPosition' => ProductTailoringMoveImageToPositionAction::class, 'publish' => Option29::class, 'removeAsset' => ProductTailoringRemoveAssetAction::class, 'removeImage' => ProductTailoringRemoveImageAction::class, 'removeVariant' => ProductTailoringRemoveVariantAction::class, 'setAssetCustomField' => ProductTailoringSetAssetCustomFieldAction::class, 'setAssetCustomType' => ProductTailoringSetAssetCustomTypeAction::class, 'setAssetDescription' => ProductTailoringSetAssetDescriptionAction::class, 'setAssetKey' => ProductTailoringSetAssetKeyAction::class, 'setAssetSources' => ProductTailoringSetAssetSourcesAction::class, 'setAssetTags' => ProductTailoringSetAssetTagsAction::class, 'setAttribute' => ProductTailoringSetAttributeAction::class, 'setAttributeInAllVariants' => ProductTailoringSetAttributeInAllVariantsAction::class, 'setDescription' => ProductTailoringSetDescriptionAction::class, 'setImageLabel' => ProductTailoringSetImageLabelAction::class, 'setImages' => ProductTailoringSetExternalImagesAction::class, 'setKey' => ProductTailoringSetKeyAction::class, 'setMetaAttributes' => ProductTailoringSetMetaAttributesAction::class, 'setMetaDescription' => ProductTailoringSetMetaDescriptionAction::class, 'setMetaKeywords' => ProductTailoringSetMetaKeywordsAction::class, 'setMetaTitle' => ProductTailoringSetMetaTitleAction::class, 'setName' => ProductTailoringSetNameAction::class, 'setProductAttribute' => ProductTailoringSetProductAttributeAction::class, 'setSlug' => ProductTailoringSetSlugAction::class, 'unpublish' => Option30::class])]
    protected ProductTailoringAddAssetAction|ProductTailoringAddExternalImageAction|ProductTailoringAddVariantAction|ProductTailoringChangeAssetNameAction|ProductTailoringChangeAssetOrderAction|ProductTailoringMoveImageToPositionAction|ProductTailoringRemoveAssetAction|ProductTailoringRemoveImageAction|ProductTailoringRemoveVariantAction|ProductTailoringSetAssetCustomFieldAction|ProductTailoringSetAssetCustomTypeAction|ProductTailoringSetAssetDescriptionAction|ProductTailoringSetAssetKeyAction|ProductTailoringSetAssetSourcesAction|ProductTailoringSetAssetTagsAction|ProductTailoringSetAttributeAction|ProductTailoringSetAttributeInAllVariantsAction|ProductTailoringSetDescriptionAction|ProductTailoringSetExternalImagesAction|ProductTailoringSetImageLabelAction|ProductTailoringSetKeyAction|ProductTailoringSetMetaAttributesAction|ProductTailoringSetMetaDescriptionAction|ProductTailoringSetMetaKeywordsAction|ProductTailoringSetMetaTitleAction|ProductTailoringSetNameAction|ProductTailoringSetProductAttributeAction|ProductTailoringSetSlugAction|Option29|Option30 $type;
}
