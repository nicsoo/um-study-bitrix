<?php

file_put_contents(__DIR__ . "/hook.log", date("c") . " hit method=" . ($_SERVER["REQUEST_METHOD"] ?? "") . "\n", FILE_APPEND);

define("NO_KEEP_STATISTIC", true);
define("NOT_CHECK_PERMISSIONS", true);
require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php";

use Bitrix\Main\Loader;
use Bitrix\Main\Type\DateTime;

Loader::includeModule("crm");

function leadTrace(string $message): void
{
    file_put_contents(__DIR__ . "/hook.log", date("c") . " " . $message . "\n", FILE_APPEND);
}

$payload = $_POST;
if ($payload === []) {
    parse_str((string)file_get_contents("php://input"), $parsed);
    if (is_array($parsed) && $parsed !== []) {
        $payload = $parsed;
    }
}

$event = (string)($payload["event"] ?? "");
$activityId = (int)($payload["data"]["FIELDS"]["ID"] ?? 0);
$token = (string)($payload["auth"]["application_token"] ?? "");
leadTrace("event=" . $event . " activityId=" . $activityId . " tokenOk=" . ($token === "ighz4p3labnx4di3ubred3xdpxykw2jm" ? "Y" : "N"));

if ($token !== "ighz4p3labnx4di3ubred3xdpxykw2jm") {
    http_response_code(403);
    exit;
}

if ($event !== "ONCRMACTIVITYADD") {
    leadTrace("skip event");
    return;
}

$activity = \CCrmActivity::GetByID($activityId, false);
if (!$activity) {
    leadTrace("activity not found");
    return;
}

$ownerTypeId = (int)$activity["OWNER_TYPE_ID"];
$ownerId = (int)$activity["OWNER_ID"];
leadTrace("ownerType=" . $ownerTypeId . " ownerId=" . $ownerId);

if ($ownerTypeId !== \CCrmOwnerType::Lead || $ownerId <= 0) {
    leadTrace("not a lead");
    return;
}

$lead = new \CCrmLead(false);
$fields = [
    "UF_CRM_1797101387580" => (new DateTime())->toString(),
];
$result = $lead->Update($ownerId, $fields);
if ($result === false) {
    leadTrace("update failed: " . $lead->LAST_ERROR);
    return;
}

leadTrace("update ok lead=" . $ownerId);
