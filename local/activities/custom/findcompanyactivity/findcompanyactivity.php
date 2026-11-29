<?php

use Bitrix\Bizproc\FieldType;



if ( ! defined("B_PROLOG_INCLUDED") ) {
    die;
};

\Bitrix\Main\Loader::includeModule('crm');
use Bitrix\Crm\CompanyTable;
use Bitrix\Bizproc\Activity\BaseActivity;
use App\Classes\Dadata;



class CBPFindCompanyActivity extends BaseActivity {
        public function __construct($name) {
            parent::__construct($name);
            $this->arProperties = [
                'Inn' => '',
                
                // return
                'CompanyID' => null,
            ];
        }

        public function Execute() {
            $token = 'db48cc80aa463a04aabdcfb821bcd4af0a8d9056';
            $secret = 'ce374c9c174ac55bcfdfeef9d522e30121efc9d5';

            $dadata = new Dadata($token, $secret);
            $dadata->init();

            // Найти компанию по ИНН
            $fields = array("query" => $this->Inn, "count" => 1);
            $result = $dadata->findById("party", $fields);
            $companyName = $result['suggestions'][0]['value'];
            $companyAdress = $result['suggestions'][0]['data']['address']['value'];

            global $USER;
            $userId = (is_object($USER) && (int)$USER->GetID() > 0) ? (int)$USER->GetID() : 1;

            $this->WriteToTrackingService('INN=[' . $this->Inn . '], user=' . $userId);

            //Добавление компании

            $isCompanyExists = CompanyTable::getList([
                'select' => ['ID'],
                'filter' => [
                    '=TITLE' => $companyName,
                ],
                'limit' => 1,
            ])->fetch();
            if ($isCompanyExists) {
                $companyId = (int)$isCompanyExists['ID'];
            } else {
                $result = CompanyTable::add([
                    'TITLE' => $companyName,
                    'COMPANY_TYPE' => 'PARTNER',
                    'ASSIGNED_BY_ID' => $userId,
                    'ADDRESS' => $companyAdress,
                    'CREATED_BY_ID' => $userId,
                    'MODIFY_BY_ID' => $userId,
                ]);
                if (!$result->isSuccess()) {
                    $this->WriteToTrackingService(implode('; ', $result->getErrorMessages()));
                    return CBPActivityExecutionStatus::Closed;
                }
                $companyId = (int)$result->getId();
            }

            $dadata->close();
            $this->setProperty('CompanyID', $companyId);
            return CBPActivityExecutionStatus::Closed;

        }

        protected static function getFileName(): string
        {
            return __FILE__;
        }

        public static function getPropertiesDialogMap(?\Bitrix\Bizproc\Activity\PropertiesDialog $dialog = null): array
        {
            return [
                'Inn' => [
                    'Name' => 'ИНН',
                    'FieldName' => 'inn',
                    'Type' => FieldType::STRING,
                    'Required' => true,
                ],
            ];
        }
        
        
}