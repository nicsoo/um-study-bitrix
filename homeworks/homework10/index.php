<?

use Bitrix\Main\Page\Asset;

require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php"); ?>
<?php
$APPLICATION->SetTitle("ДЗ #10: Обработка событий");

Asset::getInstance()->addCss('//cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css');


?>
<h1 class="mb-3"><? $APPLICATION->ShowTitle() ?></h1>

<h4 class="mb-3">Пояснительная записка</h4>
<div>
    Создан класс Applications. В нем созданы хендлеры, которые будут вызываться при событиях в заявках.
    На событие добавления - OnAfterIBlockElementAdd создан хендлер OnAfterIBlockAddHandler. В котором создается сделка. В этом ДЗ я исхожу из того, что сделка создается только по заявке. Соответственно поле "Сделка" недоступно для редактирования в "Заявке", а создается автоматически.
    На событие обновление "Заявки" - OnAfterIBlockElementUpdate создан хендлер - OnAfterIBlockUpdateHandler.
    На событие удаления мы завязываемся уже на 2 события OnBeforeIBlockElementDelete и OnAfterIBlockElementDelete и создаем 2 хендлера. Перед удалением мы получаем ID сделки, которая привязана к удаляемой "Заявке" для удаления и помещаем его в массив нашего обьекта класса в переменную $dealsToDelete с ключом ID удаленной заявки. После удаления "Заявки" - мы получаем только ID удаленной заявки и уже по нему в массиве $dealsToDelete находим сделки для удаления. Далее происходит простое удаление по ID сделки. 
</div>
<br>
<br>


    <div class="card shadow-sm mt-4">
        <div class="card-header bg-success text-white">
            Файлы проекта
        </div>
        <ul class="list-group list-group-flush">

            <li class="list-group-item list-group-item-action">
                <a href="/bitrix/admin/iblock_list_admin.php?IBLOCK_ID=25&type=lists&lang=ru&find_section_section=0&SECTION_ID=0&apply_filter=Y"
                   class="d-flex justify-content-between align-items-center">
                <span>
                    Ссылка на ИБ Заявки
                </span>
                    <span class="badge bg-primary">
                    Ссылка на просмотр
                </span>
                </a>
            </li>

            <li class="list-group-item list-group-item-action">
                <a href="/crm/deal/category/0/"
                   class="d-flex justify-content-between align-items-center">
                <span>
                    Сделки
                </span>
                    <span class="badge bg-warning">
                    Ссылка на просмотр
                </span>
                </a>
            </li>

            <li class="list-group-item list-group-item-action">
                <a href="/bitrix/admin/fileman_file_view.php?path=/local/App/Classes/Applications.php"
                   class="d-flex justify-content-between align-items-center">
                <span>
                    local/App/Classes/Applications.php
                </span>
                    <span class="badge bg-warning">
                    файл в админке
                </span>
                </a>
            </li>

            <li class="list-group-item list-group-item-action">
                <a href="/bitrix/admin/fileman_file_view.php?path=/local/php_interface/init.php"
                   class="d-flex justify-content-between align-items-center">
                <span>
                    local/php_interface/init.php
                </span>
                    <span class="badge bg-warning">
                    файл в админке
                </span>
                </a>
            </li>

        </ul>
    </div>


<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>