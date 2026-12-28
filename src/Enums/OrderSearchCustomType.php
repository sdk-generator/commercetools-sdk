<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum OrderSearchCustomType: string
{
    case BooleanType = 'BooleanType';
    case DateTimeType = 'DateTimeType';
    case DateType = 'DateType';
    case EnumType = 'EnumType';
    case LocalizedEnumType = 'LocalizedEnumType';
    case LocalizedStringType = 'LocalizedStringType';
    case NumberType = 'NumberType';
    case SetTypeDateTimeType = 'SetType.DateTimeType';
    case SetTypeDateType = 'SetType.DateType';
    case SetTypeEnumType = 'SetType.EnumType';
    case SetTypeLocalizedEnumType = 'SetType.LocalizedEnumType';
    case SetTypeLocalizedStringType = 'SetType.LocalizedStringType';
    case SetTypeNumberType = 'SetType.NumberType';
    case SetTypeStringType = 'SetType.StringType';
    case SetTypeTimeType = 'SetType.TimeType';
    case StringType = 'StringType';
    case TimeType = 'TimeType';
}
