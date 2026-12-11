<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * Possible values for the `fieldType` property on [simple expressions](/api/search-query-language#simple-expressions) indicating the data type of the `field`.
 *
 * Used by:
 * - SearchFieldType
 */
enum FieldTypeEnum: string
{
    case Boolean = 'boolean';
    case Date = 'date';
    case Datetime = 'datetime';
    case Enum_ = 'enum';
    case Lenum = 'lenum';
    case Ltext = 'ltext';
    case Money = 'money';
    case Number = 'number';
    case Reference = 'reference';
    case SetBoolean = 'set_boolean';
    case SetDate = 'set_date';
    case SetDatetime = 'set_datetime';
    case SetEnum = 'set_enum';
    case SetLenum = 'set_lenum';
    case SetLtext = 'set_ltext';
    case SetMoney = 'set_money';
    case SetNumber = 'set_number';
    case SetReference = 'set_reference';
    case SetText = 'set_text';
    case SetTime = 'set_time';
    case Text = 'text';
    case Time = 'time';
}
