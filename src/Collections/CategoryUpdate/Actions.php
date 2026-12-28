<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections\CategoryUpdate;

use \CommercetoolsSDK\DTOs\{
    CategoryAddAssetAction, CategoryAddStoreAction, CategoryAddStoreWithDescendantsAction,
    CategoryChangeAssetNameAction, CategoryChangeAssetOrderAction, CategoryChangeNameAction,
    CategoryChangeOrderHintAction, CategoryChangeParentAction, CategoryChangeSlugAction, CategoryRemoveAssetAction,
    CategoryRemoveStoreAction, CategoryRemoveStoreWithDescendantsAction, CategorySetAssetCustomFieldAction,
    CategorySetAssetCustomTypeAction, CategorySetAssetDescriptionAction, CategorySetAssetKeyAction,
    CategorySetAssetSourcesAction, CategorySetAssetTagsAction, CategorySetCustomFieldAction,
    CategorySetCustomTypeAction, CategorySetDescriptionAction, CategorySetExternalIdAction, CategorySetKeyAction,
    CategorySetMetaDescriptionAction, CategorySetMetaKeywordsAction, CategorySetMetaTitleAction,
    CategorySetStoresAction, CategorySetStoresWithDescendantsAction
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Actions extends TypedCollection
{
    #[Discriminator('action', ['addAsset' => CategoryAddAssetAction::class, 'addStore' => CategoryAddStoreAction::class, 'addStoreWithDescendants' => CategoryAddStoreWithDescendantsAction::class, 'changeAssetName' => CategoryChangeAssetNameAction::class, 'changeAssetOrder' => CategoryChangeAssetOrderAction::class, 'changeName' => CategoryChangeNameAction::class, 'changeOrderHint' => CategoryChangeOrderHintAction::class, 'changeParent' => CategoryChangeParentAction::class, 'changeSlug' => CategoryChangeSlugAction::class, 'removeAsset' => CategoryRemoveAssetAction::class, 'removeStore' => CategoryRemoveStoreAction::class, 'removeStoreWithDescendants' => CategoryRemoveStoreWithDescendantsAction::class, 'setAssetCustomField' => CategorySetAssetCustomFieldAction::class, 'setAssetCustomType' => CategorySetAssetCustomTypeAction::class, 'setAssetDescription' => CategorySetAssetDescriptionAction::class, 'setAssetKey' => CategorySetAssetKeyAction::class, 'setAssetSources' => CategorySetAssetSourcesAction::class, 'setAssetTags' => CategorySetAssetTagsAction::class, 'setCustomField' => CategorySetCustomFieldAction::class, 'setCustomType' => CategorySetCustomTypeAction::class, 'setDescription' => CategorySetDescriptionAction::class, 'setExternalId' => CategorySetExternalIdAction::class, 'setKey' => CategorySetKeyAction::class, 'setMetaDescription' => CategorySetMetaDescriptionAction::class, 'setMetaKeywords' => CategorySetMetaKeywordsAction::class, 'setMetaTitle' => CategorySetMetaTitleAction::class, 'setStores' => CategorySetStoresAction::class, 'setStoresWithDescendants' => CategorySetStoresWithDescendantsAction::class])]
    protected CategoryAddAssetAction|CategoryAddStoreAction|CategoryAddStoreWithDescendantsAction|CategoryChangeAssetNameAction|CategoryChangeAssetOrderAction|CategoryChangeNameAction|CategoryChangeOrderHintAction|CategoryChangeParentAction|CategoryChangeSlugAction|CategoryRemoveAssetAction|CategoryRemoveStoreAction|CategoryRemoveStoreWithDescendantsAction|CategorySetAssetCustomFieldAction|CategorySetAssetCustomTypeAction|CategorySetAssetDescriptionAction|CategorySetAssetKeyAction|CategorySetAssetSourcesAction|CategorySetAssetTagsAction|CategorySetCustomFieldAction|CategorySetCustomTypeAction|CategorySetDescriptionAction|CategorySetExternalIdAction|CategorySetKeyAction|CategorySetMetaDescriptionAction|CategorySetMetaKeywordsAction|CategorySetMetaTitleAction|CategorySetStoresAction|CategorySetStoresWithDescendantsAction $type;
}
