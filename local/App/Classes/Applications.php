<?php

namespace App\Classes;

use Bitrix\Main\Loader;
use Bitrix\Iblock\Elements\ElementApplicationsTable;

Loader::includeModule('crm');
Loader::includeModule('iblock');

class Applications {
    private static array $dealsToDelete = [];
    public static function OnAfterIBlockAddHandler(&$arFields) {
        $blockID = (int)$arFields['IBLOCK_ID'];
        if (self::checkBlockID($blockID) === false) {
            return;
        }
        $applicationID = $arFields['RESULT'];
        if ($applicationID === false) {
            return;
        }


        $appData = self::getDataByApplication($applicationID);
        $deal = new \CCrmDeal(false);
        $fields = [
            'TITLE' => $appData['TITLE'],
            'OPPORTUNITY' => $appData['SUM'],
            'IS_MANUAL_OPPORTUNITY' => 'Y',
            'ASSIGNED_BY_ID' => $appData['RESPONSIBLE_ID'],
            'CURRENCY_ID' => 'RUB',
            'STAGE_ID' => 'NEW',
        ];
        $result = $deal->Add($fields);

        if ($result === false) {
            \CEventLog::Add([
                'SEVERITY' => 'ERROR',
                'AUDIT_TYPE_ID' => 'DEAL_ADD_ERROR',
                'MODULE_ID' => 'crm',
                'ITEM_ID' => $applicationID,
                'DESCRIPTION' => $deal->LAST_ERROR,
            ]);
            return;
        }

        \CIBlockElement::SetPropertyValuesEx($applicationID, $blockID, ['DEAL' => 'D_' . $result]);

    }

    public static function OnAfterIBlockUpdateHandler(&$arFields): void {
        $blockID = (int)$arFields['IBLOCK_ID'];
        if (self::checkBlockID($blockID) === false) {
            return;
        }
        $eventResult = $arFields['RESULT'];
        if ($eventResult === false) {
            return;
        }
        
        $applicationID = $arFields['ID'];
        $appData = self::getDataByApplication($applicationID);
        $fields = [
            'TITLE' => $appData['TITLE'],
            'OPPORTUNITY' => $appData['SUM'],
            'IS_MANUAL_OPPORTUNITY' => 'Y',
            'ASSIGNED_BY_ID' => $appData['RESPONSIBLE_ID'],
        ];
        $deal = new \CCrmDeal(false);
        $result = $deal->Update($appData['DEAL'], $fields);
        if ($result === false) {
            \CEventLog::Add([
                'SEVERITY' => 'ERROR',
                'AUDIT_TYPE_ID' => 'DEAL_UPDATE_ERROR',
                'MODULE_ID' => 'crm',
                'ITEM_ID' => $applicationID,
                'DESCRIPTION' => $deal->LAST_ERROR,
            ]);
            return;
        }
    }

    public static function OnBeforeIBlockDeleteHandler($ID): void  {
        $applicationID = (int)$ID;
        $element = \Bitrix\Iblock\ElementTable::getRow([
            'select' => ['IBLOCK_ID'],
            'filter' => ['=ID' => $applicationID],
        ]);
        if ($element === null || self::checkBlockID((int)$element['IBLOCK_ID']) === false) {
            return;
        }
        $appData = self::getDataByApplication($ID);
        self::$dealsToDelete[$applicationID] = $appData['DEAL'];
        
    }

    public static function OnAfterIBlockDeleteHandler($arFields): void {
        $applicationID = (int)$arFields['ID'];
        if (!isset(self::$dealsToDelete[$applicationID])) {
            return;
        }
        $deal = new \CCrmDeal(false);
        $dealID = self::$dealsToDelete[$applicationID];
        unset(self::$dealsToDelete[$applicationID]);
        $result = $deal->Delete($dealID);
        if ($result === false) {
            \CEventLog::Add([
                'SEVERITY' => 'ERROR',
                'AUDIT_TYPE_ID' => 'DEAL_DELETE_ERROR',
                'MODULE_ID' => 'crm',
                'ITEM_ID' => $applicationID,
                'DESCRIPTION' => $deal->LAST_ERROR,
            ]);
            return;
        }
        
    }

    private static function getDataByApplication(int $ID): array {
        if ($ID === 0) {
            return [];
        }
        $result = [];
        $app = ElementApplicationsTable::getByPrimary($ID,
        [
            'select' => ['ID', 'NAME', 'RESPONSIBLE', 'SUM', 'DEAL'],
        ])->fetchObject();
        $title = $app->getName();
        $responsible = (int)$app->getResponsible()->getValue();
        $sum = $app->getSum()->getValue();
        $deal = $app->getDeal();
        $result['RESPONSIBLE_ID'] = $responsible;
        $result['SUM'] = $sum;
        $result['TITLE'] = $title;
        if ($deal != null) {
            $dealID = 0;
            if (preg_match('/^D_(\d+)$/', $deal->getValue(), $matches) === 1) {
                $dealID = (int)$matches[1];
            }
            if ($dealID > 0) {
                $result['DEAL'] = $dealID;
            }
        }
        return $result;

    }
    
    private static function checkBlockID(int $blockID): bool {
        if ($blockID === 25) {
            return true;
        } else {
            return false;
        }
    }
}