<?

use Bitrix\Main\Page\Asset;

require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php"); ?>
<?php
$APPLICATION->SetTitle("ДЗ #9: Написание своих активити для БП");

Asset::getInstance()->addCss('//cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css');


?>
<h1 class="mb-3"><? $APPLICATION->ShowTitle() ?></h1>

<h4 class="mb-3">Пояснительная записка</h4>
<div>
   • Создал активити FindCompany;<br>
   • Данный активити ищет компанию по переданному ИНН через сервис DADATA и в случае, если компании еще не существует - создает ее через CompanyTable::add; <br>
   • ИНН мы передаем в дизайнере БП, когда уже вставляем активити в БП. Ставим галочку на БП "запускать при создании", чтобы БП запускался при создании обьекта в списке<br>
</div>
<br>
<br>
<hr>


    <div style="color: red;font-style: italic;">
        &darr;&darr;&darr; ссылки ниже заменить на свои &darr;&darr;&darr;
    </div>

    <div class="card shadow-sm mt-4">
        <div class="card-header bg-success text-white">
            Файлы проекта
        </div>
        <ul class="list-group list-group-flush">

            <li class="list-group-item list-group-item-action">
                <a href="/services/lists/24/bp_edit/6/"
                   class="d-flex justify-content-between align-items-center">
                <span>
                    Ссылка на БП
                </span>
                    <span class="badge bg-primary">
                    Ссылка на просмотр
                </span>
                </a>
            </li>

            <li class="list-group-item list-group-item-action">
                <a href="/services/lists/24/view/0/?list_section_id="
                   class="d-flex justify-content-between align-items-center">
                <span>
                    Ссылка на ИБ
                </span>
                    <span class="badge bg-success">
                    Ссылка на просмотр
                </span>
                </a>
            </li>

            <li class="list-group-item list-group-item-action">
                <a href="/crm/company/list/"
                   class="d-flex justify-content-between align-items-center">
                <span>
                    Компании
                </span>
                    <span class="badge bg-success">
                    Ссылка на просмотр
                </span>
                </a>
            </li>

            <li class="list-group-item list-group-item-action">
                <a href="/services/lists/24/bp_edit/6/#A57878_85197_48211_40796"
                   class="d-flex justify-content-between align-items-center">
                <span>
                    Ссылка на активити
                </span>
                    <span class="badge bg-secondary">
                    файл в админке
                </span>
                </a>
            </li>

            <li class="list-group-item list-group-item-action">
                <a href="/bitrix/admin/fileman_file_view.php?path=/local/activities/custom/findcompanyactivity/findcompanyactivity.php"
                   class="d-flex justify-content-between align-items-center">
                <span>
                    findcompanyactivity.php
                </span>
                    <span class="badge bg-warning">
                    файл в админке
                </span>
                </a>
            </li>
            <li class="list-group-item list-group-item-action">
                <a href="/bitrix/admin/fileman_file_view.php?path=/local/activities/custom/findcompanyactivity/.description.php"
                   class="d-flex justify-content-between align-items-center">
                <span>
                    .description.php
                </span>
                    <span class="badge bg-warning">
                    файл в админке
                </span>
                </a>
            </li>
            
        </ul>
    </div>



<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>