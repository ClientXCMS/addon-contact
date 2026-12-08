<?php

/*
 * This file is part of the CLIENTXCMS project.
 * This file is the property of the CLIENTXCMS association. Any unauthorized use, reproduction, or download is prohibited.
 * For more information, please consult our support: clientxcms.com/client/support.
 * Year: 2024
 */
return [
    'title' => 'Контакти',
    'pending' => 'Очакващи заявки за контакт',
    'description' => 'Обработвайте заявки за контакт от вашите потребители във вашата клиентска зона.',
    'management_title' => 'Управление на заявки за контакт',
    'management_description' => 'Списък на всички заявки за контакт',
    'show_title' => 'Подробности за контактната заявка',
    'show_description' => 'Вижте подробности за контактната заявка',
    'title_page' => 'Свържете се с нас',
    'subject' => 'Тема на заявката',
    'content_label' => 'Опишете вашата заявка',
    'object_label' => 'Тема на заявката',
    'max_characters' => 'Ограничено до :max знака',
    'send' => 'Изпратете заявката',
    'subtitle_page' => 'Ще се радваме да получим вашите съобщения. Попълнете формуляра по-долу и ние ще ви отговорим възможно най-скоро.',
    'actions' => [
        'delete_success' => 'Заявката за контакт е изтрита успешно',
        'update_success' => 'Статусът на заявката за контакт е актуализиран успешно',
        'reply_email' => 'Отговор по имейл',
        'send_mail' => 'Изпратете имейл до клиента',
        'limit_error' => 'Вече сте изпратили заявка за контакт преди по-малко от 5 минути',
        'store_success' => 'Заявката за контакт е регистрирана успешно',
    ],
    'status' => [
        'read' => 'Обработена',
        'unread' => 'Необработена',
    ],
    'webhook' => [
        'title' => 'Нова заявка за контакт',
        'description' => 'Получена е нова заявка за контакт',
    ],
    'errors' => [
        'not_found' => 'Заявката за контакт не беше намерена',
        'update_failed' => 'Неуспешна актуализация на заявката за контакт',
    ],
    'status_updated_at' => 'Състоянието е актуализирано на :date',
    'settings' => [
        'title' => 'Предпочитания на страницата за контакт',
        'description' => 'Конфигурирайте вашите предпочитания за страницата с контакти.',
        'security_settings' => 'Настройки за сигурност',
        'media_settings' => 'Медийни настройки',
        'enable_captcha' => 'Активиране на captcha',
        'enable_captcha_description' => 'Добавете допълнителна защита срещу спам',
        'webhook' => 'Изпращане на уведомление към външен URL адрес',
        'webhook_description' => 'Изпращане на заявките за контакт до външен URL адрес',
        'subscribers' => 'Уведомяване на членове на персонала',
        'subscribers_description' => 'Изпращане на заявките за контакт до конкретни членове на персонала',
        'require_login' => 'Изискване на вход',
        'require_login_description' => 'Потребителите трябва да са влезли в системата, за да изпратят съобщение',
        'page_image' => 'Изображение на страницата',
        'disabled' => 'Деактивирано',
        'enabled' => 'Активирано',
    ],
    'name_placeholder' => 'Вашето име',
];
