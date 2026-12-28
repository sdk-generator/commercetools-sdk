<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections\StoreUpdate;

use \CommercetoolsSDK\DTOs\{
    StoreAddCountryAction, StoreAddDistributionChannelAction, StoreAddProductSelectionAction,
    StoreAddSupplyChannelAction, StoreChangeProductSelectionAction, StoreRemoveCountryAction,
    StoreRemoveDistributionChannelAction, StoreRemoveProductSelectionAction, StoreRemoveSupplyChannelAction,
    StoreSetCheckoutUrlTemplateAction, StoreSetContactUrlAction, StoreSetCookiePolicyUrlAction, StoreSetCountriesAction,
    StoreSetCustomFieldAction, StoreSetCustomTypeAction, StoreSetDistributionChannelsAction, StoreSetFaqUrlAction,
    StoreSetImprintUrlAction, StoreSetLanguagesAction, StoreSetNameAction, StoreSetOrderUrlTemplateAction,
    StoreSetPrivacyPolicyUrlAction, StoreSetProductSelectionsAction, StoreSetRefundPolicyUrlAction,
    StoreSetShippingPolicyUrlAction, StoreSetSupplyChannelsAction, StoreSetTermsOfServiceUrlAction
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Actions extends TypedCollection
{
    #[Discriminator('action', ['addCountry' => StoreAddCountryAction::class, 'addDistributionChannel' => StoreAddDistributionChannelAction::class, 'addProductSelection' => StoreAddProductSelectionAction::class, 'addSupplyChannel' => StoreAddSupplyChannelAction::class, 'changeProductSelectionActive' => StoreChangeProductSelectionAction::class, 'removeCountry' => StoreRemoveCountryAction::class, 'removeDistributionChannel' => StoreRemoveDistributionChannelAction::class, 'removeProductSelection' => StoreRemoveProductSelectionAction::class, 'removeSupplyChannel' => StoreRemoveSupplyChannelAction::class, 'setCheckoutUrlTemplate' => StoreSetCheckoutUrlTemplateAction::class, 'setContactUrl' => StoreSetContactUrlAction::class, 'setCookiePolicyUrl' => StoreSetCookiePolicyUrlAction::class, 'setCountries' => StoreSetCountriesAction::class, 'setCustomField' => StoreSetCustomFieldAction::class, 'setCustomType' => StoreSetCustomTypeAction::class, 'setDistributionChannels' => StoreSetDistributionChannelsAction::class, 'setFaqUrl' => StoreSetFaqUrlAction::class, 'setImprintUrl' => StoreSetImprintUrlAction::class, 'setLanguages' => StoreSetLanguagesAction::class, 'setName' => StoreSetNameAction::class, 'setOrderUrlTemplate' => StoreSetOrderUrlTemplateAction::class, 'setPrivacyPolicyUrl' => StoreSetPrivacyPolicyUrlAction::class, 'setProductSelections' => StoreSetProductSelectionsAction::class, 'setRefundPolicyUrl' => StoreSetRefundPolicyUrlAction::class, 'setShippingPolicyUrl' => StoreSetShippingPolicyUrlAction::class, 'setSupplyChannels' => StoreSetSupplyChannelsAction::class, 'setTermsOfServiceUrl' => StoreSetTermsOfServiceUrlAction::class])]
    protected StoreAddCountryAction|StoreAddDistributionChannelAction|StoreAddProductSelectionAction|StoreAddSupplyChannelAction|StoreChangeProductSelectionAction|StoreRemoveCountryAction|StoreRemoveDistributionChannelAction|StoreRemoveProductSelectionAction|StoreRemoveSupplyChannelAction|StoreSetCheckoutUrlTemplateAction|StoreSetContactUrlAction|StoreSetCookiePolicyUrlAction|StoreSetCountriesAction|StoreSetCustomFieldAction|StoreSetCustomTypeAction|StoreSetDistributionChannelsAction|StoreSetFaqUrlAction|StoreSetImprintUrlAction|StoreSetLanguagesAction|StoreSetNameAction|StoreSetOrderUrlTemplateAction|StoreSetPrivacyPolicyUrlAction|StoreSetProductSelectionsAction|StoreSetRefundPolicyUrlAction|StoreSetShippingPolicyUrlAction|StoreSetSupplyChannelsAction|StoreSetTermsOfServiceUrlAction $type;
}
