<?php
define('NO_KEEP_STATISTIC', true);
define('NOT_CHECK_PERMISSIONS', true);
require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php';

Use Bitrix\Main\Loader;
use Bitrix\Main\Type\DateTime;
use Bitrix\Crm\Timeline\Entity\TimelineBindingTable;
Loader::includeModule('crm');

$token = $_POST['auth']['application_token'] ?? '';
if ($token !== 'ighz4p3labnx4di3ubred3xdpxykw2jm') {
    http_response_code(403);
    exit;
}

if ($_POST['event'] == 'ONCRMACTIVITYADD') {
    $taskID = (int)$_POST['data']['FIELDS']['ID'];
    $activity = \CCrmActivity::GetByID($taskID, false);
    if (
        !$activity
        || (int)$activity['OWNER_TYPE_ID'] !== \CCrmOwnerType::Lead
    ) {
        return;
    }
    $leadId = (int)$activity['OWNER_ID'];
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