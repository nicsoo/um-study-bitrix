<?php

if ( ! defined("B_PROLOG_INCLUDED") ) {
    die;
};

use Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);

$arActivityDescription = [
    'NAME' => Loc::getMessage('FCA_NAME'),
    'DESCRIPTION' => Loc::getMessage('FCA_DESC'),
    'TYPE' => 'ACTIVITY',
    'CLASS' => 'FindCompanyActivity',
    'JSCLASS' => 'BizProcActivity',
    'CATEGORY' => [
        'ID' => 'other',
    ],
    'RETURN' => [ //Возвращаемый результат
		'CompanyID' => [
			'NAME' => Loc::getMessage('FCA_RETURN_NAME'),
			'TYPE' => 'int',
		],
	],
    
];