<?php
define('NO_KEEP_STATISTIC', true);
define('NOT_CHECK_PERMISSIONS', true);
require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php';

Use Bitrix\Main\Loader;
use Bitrix\Main\Type\DateTime;
use Bitrix\Crm\Timeline\Entity\TimelineBindingTable;
Loader::includeModule('crm');

$token = $_POST['auth']['application_token'] ?? '';
if ($token !== 'qsol7l3ghw1bx32yfjv0jw8exctayzjw') {
    http_response_code(403);
    exit;
}

if ($_POST['event'] == 'ONCRMTIMELINECOMMENTADD') {
    $taskID = (int)$_POST['data']['FIELDS']['ID'];
    $row = TimelineBindingTable::getList([
        'filter' => [
            '=OWNER_ID' => $taskID,
            '=ENTITY_TYPE_ID' => \CCrmOwnerType::Lead,
        ],
        'select' => ['ENTITY_ID'],
    ])->fetch();
    if ($row === false) {
        return;
    }
    $leadId = (int)$row['ENTITY_ID'];
    $lead = new \CCrmLead(false);
    $fields = [
        'UF_CRM_1797101387580' => new DateTime(),
    ];
    $result = $lead->Update($leadId, $fields);
    if ($result === false) {
        \CEventLog::Add([
            'SEVERITY' => 'ERROR',
            'AUDIT_TYPE_ID' => 'LEAD_UPDATE_ERROR',
            'MODULE_ID' => 'crm',
            'ITEM_ID' => $leadId,
            'DESCRIPTION' => $lead->LAST_ERROR,
        ]);
        return;
    }
}