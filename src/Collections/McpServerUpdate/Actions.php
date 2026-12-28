<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections\McpServerUpdate;

use \CommercetoolsSDK\DTOs\{
    McpServerAddToolAction, McpServerAddToolCustomizationAction, McpServerRemoveToolAction,
    McpServerRemoveToolCustomizationAction, McpServerSetAuthenticationModeAction, McpServerSetDescriptionAction,
    McpServerSetJsonOutputFilteringAction, McpServerSetNameAction, McpServerSetStateAction,
    McpServerSetToolCustomizationsAction, McpServerSetToolOutputFormattingAction, McpServerSetToolsAction
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Actions extends TypedCollection
{
    #[Discriminator('action', ['addTool' => McpServerAddToolAction::class, 'addToolCustomization' => McpServerAddToolCustomizationAction::class, 'removeTool' => McpServerRemoveToolAction::class, 'removeToolCustomization' => McpServerRemoveToolCustomizationAction::class, 'setAuthenticationMode' => McpServerSetAuthenticationModeAction::class, 'setDescription' => McpServerSetDescriptionAction::class, 'setJsonOutputFiltering' => McpServerSetJsonOutputFilteringAction::class, 'setName' => McpServerSetNameAction::class, 'setState' => McpServerSetStateAction::class, 'setToolCustomizations' => McpServerSetToolCustomizationsAction::class, 'setToolOutputFormatting' => McpServerSetToolOutputFormattingAction::class, 'setTools' => McpServerSetToolsAction::class])]
    protected McpServerAddToolAction|McpServerAddToolCustomizationAction|McpServerRemoveToolAction|McpServerRemoveToolCustomizationAction|McpServerSetAuthenticationModeAction|McpServerSetDescriptionAction|McpServerSetJsonOutputFilteringAction|McpServerSetNameAction|McpServerSetStateAction|McpServerSetToolCustomizationsAction|McpServerSetToolOutputFormattingAction|McpServerSetToolsAction $type;
}
