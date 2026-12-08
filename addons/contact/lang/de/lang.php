<?php

/*
 * This file is part of the CLIENTXCMS project.
 * This file is the property of the CLIENTXCMS association. Any unauthorized use, reproduction, or download is prohibited.
 * For more information, please consult our support: clientxcms.com/client/support.
 * Year: 2024
 */
return [
    'title' => 'Kontakte',
    'pending' => 'Ausstehende Kontaktanfragen',
    'description' => 'Kontaktanfragen Ihrer Nutzer in Ihrem Kundenbereich bearbeiten.',
    'management_title' => 'Verwaltung von Kontaktanfragen',
    'management_description' => 'Liste aller Kontaktanfragen',
    'show_title' => 'Kontaktdaten',
    'show_description' => 'Details zur Kontaktanfrage anzeigen',
    'title_page' => 'Kontaktieren Sie uns',
    'subject' => 'Gegenstand der Anfrage',
    'content_label' => 'Beschreiben Sie Ihr Anliegen',
    'object_label' => 'Zweck der Anfrage',
    'max_characters' => 'Begrenzt auf :max Zeichen',
    'send' => 'Anfrage senden',
    'subtitle_page' => 'Wir freuen uns über Ihre Nachrichten. Füllen Sie das untenstehende Formular aus und wir werden Ihnen so schnell wie möglich antworten.',
    'actions' => [
        'delete_success' => 'Kontaktanfrage wurde erfolgreich gelöscht',
        'update_success' => 'Der Status der Kontaktanfrage wurde erfolgreich aktualisiert',
        'reply_email' => 'Antwort per E-Mail',
        'send_mail' => 'Senden Sie eine E-Mail an den Kunden',
        'limit_error' => 'Sie haben vor weniger als 5 Minuten bereits eine Kontaktanfrage gesendet',
        'store_success' => 'Die Kontaktanfrage wurde erfolgreich registriert',
    ],
    'status' => [
        'read' => 'Vertrag',
        'unread' => 'Nicht verarbeitet',
    ],
    'webhook' => [
        'title' => 'Neue Kontaktanfrage',
        'description' => 'Eine neue Kontaktanfrage ist eingegangen',
    ],
    'errors' => [
        'not_found' => 'Kontaktanfrage wurde nicht gefunden',
        'update_failed' => 'Aktualisierung der Kontaktanfrage fehlgeschlagen',
    ],
    'status_updated_at' => 'Status aktualisiert am :date',
    'settings' => [
        'title' => 'Einstellungen der Kontaktseite',
        'description' => 'Konfigurieren Sie Ihre Einstellungen für die Kontaktseite.',
        'security_settings' => 'Sicherheitseinstellungen',
        'media_settings' => 'Medieneinstellungen',
        'enable_captcha' => 'Captcha aktivieren',
        'enable_captcha_description' => 'Zusätzlichen Schutz vor Spam hinzufügen',
        'webhook' => 'Eine externe URL benachrichtigen',
        'webhook_description' => 'Kontaktanfragen an eine externe URL senden',
        'subscribers' => 'Personal benachrichtigen',
        'subscribers_description' => 'Senden Sie Kontaktanfragen an bestimmte Personen',
        'require_login' => 'Erfordern eine Verbindung',
        'require_login_description' => 'Benutzer müssen angemeldet sein, um eine Nachricht senden zu können',
        'page_image' => 'Bild der Seite',
        'disabled' => 'Arbeitsunfähig',
        'enabled' => 'Aktiviert',
    ],
    'name_placeholder' => 'Dein Name',
];
