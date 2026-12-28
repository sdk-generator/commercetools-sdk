<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections\ProjectUpdate;

use \CommercetoolsSDK\DTOs\{
    ProjectChangeBusinessUnitSearchStatusAction, ProjectChangeBusinessUnitStatusOnCreationAction,
    ProjectChangeCartsConfigurationAction, ProjectChangeCountriesAction,
    ProjectChangeCountryTaxRateFallbackEnabledAction, ProjectChangeCurrenciesAction,
    ProjectChangeCustomerSearchStatusAction, ProjectChangeLanguagesAction, ProjectChangeMessagesConfigurationAction,
    ProjectChangeMessagesEnabledAction, ProjectChangeNameAction, ProjectChangeOrderSearchStatusAction,
    ProjectChangePriceRoundingModeAction, ProjectChangeProductSearchIndexingEnabledAction,
    ProjectChangeShoppingListsConfigurationAction, ProjectChangeTaxRoundingModeAction,
    ProjectSetBusinessUnitAssociateRoleOnCreationAction, ProjectSetDiscountsConfigurationAction,
    ProjectSetExternalOAuthAction, ProjectSetProductCatalogModelAction, ProjectSetReleaseExpiredReservationsAction,
    ProjectSetReservationExpirationInMinutesAction, ProjectSetShippingRateInputTypeAction
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Actions extends TypedCollection
{
    #[Discriminator('action', ['changeBusinessUnitSearchStatus' => ProjectChangeBusinessUnitSearchStatusAction::class, 'changeCartsConfiguration' => ProjectChangeCartsConfigurationAction::class, 'changeCountries' => ProjectChangeCountriesAction::class, 'changeCountryTaxRateFallbackEnabled' => ProjectChangeCountryTaxRateFallbackEnabledAction::class, 'changeCurrencies' => ProjectChangeCurrenciesAction::class, 'changeCustomerSearchStatus' => ProjectChangeCustomerSearchStatusAction::class, 'changeLanguages' => ProjectChangeLanguagesAction::class, 'changeMessagesConfiguration' => ProjectChangeMessagesConfigurationAction::class, 'changeMessagesEnabled' => ProjectChangeMessagesEnabledAction::class, 'changeMyBusinessUnitStatusOnCreation' => ProjectChangeBusinessUnitStatusOnCreationAction::class, 'changeName' => ProjectChangeNameAction::class, 'changeOrderSearchStatus' => ProjectChangeOrderSearchStatusAction::class, 'changePriceRoundingMode' => ProjectChangePriceRoundingModeAction::class, 'changeProductSearchIndexingEnabled' => ProjectChangeProductSearchIndexingEnabledAction::class, 'changeShoppingListsConfiguration' => ProjectChangeShoppingListsConfigurationAction::class, 'changeTaxRoundingMode' => ProjectChangeTaxRoundingModeAction::class, 'setDiscountsConfiguration' => ProjectSetDiscountsConfigurationAction::class, 'setExternalOAuth' => ProjectSetExternalOAuthAction::class, 'setMyBusinessUnitAssociateRoleOnCreation' => ProjectSetBusinessUnitAssociateRoleOnCreationAction::class, 'setProductCatalogModel' => ProjectSetProductCatalogModelAction::class, 'setReleaseExpiredReservations' => ProjectSetReleaseExpiredReservationsAction::class, 'setReservationExpirationInMinutes' => ProjectSetReservationExpirationInMinutesAction::class, 'setShippingRateInputType' => ProjectSetShippingRateInputTypeAction::class])]
    protected ProjectChangeBusinessUnitSearchStatusAction|ProjectChangeBusinessUnitStatusOnCreationAction|ProjectChangeCartsConfigurationAction|ProjectChangeCountriesAction|ProjectChangeCountryTaxRateFallbackEnabledAction|ProjectChangeCurrenciesAction|ProjectChangeCustomerSearchStatusAction|ProjectChangeLanguagesAction|ProjectChangeMessagesConfigurationAction|ProjectChangeMessagesEnabledAction|ProjectChangeNameAction|ProjectChangeOrderSearchStatusAction|ProjectChangePriceRoundingModeAction|ProjectChangeProductSearchIndexingEnabledAction|ProjectChangeShoppingListsConfigurationAction|ProjectChangeTaxRoundingModeAction|ProjectSetBusinessUnitAssociateRoleOnCreationAction|ProjectSetDiscountsConfigurationAction|ProjectSetExternalOAuthAction|ProjectSetProductCatalogModelAction|ProjectSetReleaseExpiredReservationsAction|ProjectSetReservationExpirationInMinutesAction|ProjectSetShippingRateInputTypeAction $type;
}
