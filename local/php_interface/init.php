<?php

    // \Bitrix\Main\UI\Extension::load('custom.time');
    // \Bitrix\Main\UI\Extension::load('main.popup');
    

    if (file_exists(__DIR__ . '/../../vendor/autoload.php')) {
        require_once (__DIR__ . '/../../vendor/autoload.php');
    }

    AddEventHandler('iblock', 'OnAfterIBlockElementAdd', ['App\Classes\Applications', 'OnAfterIBlockAddHandler']);
    AddEventHandler('iblock', 'OnAfterIBlockElementUpdate', ['App\Classes\Applications', 'OnAfterIBlockUpdateHandler']);
    AddEventHandler('iblock', 'OnBeforeIBlockElementDelete', ['App\Classes\Applications', 'OnBeforeIBlockDeleteHandler']);
    AddEventHandler('iblock', 'OnAfterIBlockElementDelete', ['App\Classes\Applications', 'OnAfterIBlockDeleteHandler']);