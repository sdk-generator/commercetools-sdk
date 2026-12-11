<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * Major version of this MCP Server type. Supported versions are `v1` (deprecated) and `v4`.
 *
 * Used by:
 * - CommerceMcpServerConfig.MajorVersion
 * - CommerceMcpServerConfigDraft.MajorVersion
 */
enum MajorVersionEnum: string
{
    case V1 = 'v1';
    case V4 = 'v4';
}
