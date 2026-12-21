<?php

function callRest($method, $params)
{
    $curl = curl_init("https://b24-vhcy7f.bitrix24.ru/rest/1/a9yrrsovpojksm8d/" . $method . ".json");
    curl_setopt($curl, CURLOPT_POST, true);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
    curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($params));
    $result = json_decode(curl_exec($curl), true);
    curl_close($curl);

    return $result;
}

$token = $_POST["auth"]["application_token"] ?? "";
if ($token !== "h1awexfboq92kvqb2qa6wopv10kl4jlu") {
    http_response_code(403);
    exit;
}

if ($_POST["event"] == "ONCRMACTIVITYADD") {
    $taskID = (int)$_POST["data"]["FIELDS"]["ID"];
    $response = callRest("crm.activity.get", ["id" => $taskID]);
    $activity = $response["result"] ?? false;
    if (
        !$activity
        || (int)$activity["OWNER_TYPE_ID"] !== 1
    ) {
        return;
    }

    $leadId = (int)$activity["OWNER_ID"];
    callRest("crm.lead.update", [
        "id" => $leadId,
        "fields" => [
            "UF_CRM_1797881612" => (new DateTime())->format("d.m.Y H:i:s"),
        ],
    ]);
}
