<?

use Bitrix\Main\Page\Asset;

require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php"); ?>
<?php
$APPLICATION->SetTitle("ДЗ #11: Локальное REST приложение дата последней коммуникации");

Asset::getInstance()->addCss('//cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css');


?>
<h1 class="mb-3"><? $APPLICATION->ShowTitle() ?></h1>

<h4 class="mb-3">Пояснительная записка</h4>
<div>
    Создан исходящий веб-хук при событии ONCRMACTIVITYADD на файл crmLeadComment.php
    Создано поле "Дата последнего контакта" - UF_CRM_1797881612
    В crmLeadComment.php получаем из запроса $_POST ID дела и через входящий вебхук crm.activity.get получаем лида.
    Далее у лида через crm.lead.update обновляем UF_CRM_1797881612 и выставляем текущее время/дату через new DateTime.
</div>
<br>

    <div class="card shadow-sm mt-4">
        <div class="card-header bg-success text-white">
            Файлы проекта
        </div>
        <ul class="list-group list-group-flush">

            <li class="list-group-item list-group-item-action">
                <a href="https://b24-vhcy7f.bitrix24.ru/crm/lead/details/1/"
                   class="d-flex justify-content-between align-items-center" target="_blank">
                <span>
                    Ссылка на карточку контакта для теста (Ведет на облачный сайт)
                </span>
                    <span class="badge bg-primary">
                    Ссылка на просмотр
                </span>
                </a>
            </li>

            <li class="list-group-item list-group-item-action">
                <a href="https://b24-vhcy7f.bitrix24.ru/devops/list/"
                   class="d-flex justify-content-between align-items-center" target="_blank">
                <span>
                    Ссылка на хуки (Ведет на облачный сайт)
                </span>
                    <span class="badge bg-warning">
                    Ссылка на просмотр
                </span>
                </a>
            </li>

            <li class="list-group-item list-group-item-action">
                <a href="/bitrix/admin/fileman_file_view.php?path=/webhooks/crmLeadComment.php"
                   class="d-flex justify-content-between align-items-center">
                <span>
                    /webhooks/crmLeadComment.php - файл
                </span>
                    <span class="badge bg-warning">
                    файл в админке
                </span>
                </a>
            </li>
        </ul>
    </div>



<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>