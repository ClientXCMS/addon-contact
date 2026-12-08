<?php

/*
 * This file is part of the CLIENTXCMS project.
 * This file is the property of the CLIENTXCMS association. Any unauthorized use, reproduction, or download is prohibited.
 * For more information, please consult our support: clientxcms.com/client/support.
 * Year: 2024
 */
return [
    'title' => 'Contacten',
    'pending' => 'In behandeling zijnde contactverzoeken',
    'description' => 'Contactverzoeken van uw gebruikers in uw klantengedeelte verwerken.',
    'management_title' => 'Beheer van contactverzoeken',
    'management_description' => 'Lijst met alle contactverzoeken',
    'show_title' => 'Contactgegevens',
    'show_description' => 'Details van contactverzoek bekijken',
    'title_page' => 'Neem contact met ons op',
    'subject' => 'Onderwerp van het verzoek',
    'content_label' => 'Beschrijf uw verzoek',
    'object_label' => 'Doel van het verzoek',
    'max_characters' => 'Beperkt tot :max tekens',
    'send' => 'Verzoek verzenden',
    'subtitle_page' => 'Wij ontvangen graag uw berichten. Vul onderstaand formulier in en wij reageren zo snel mogelijk.',
    'actions' => [
        'delete_success' => 'Contactverzoek is succesvol verwijderd',
        'update_success' => 'De status van het contactverzoek is succesvol bijgewerkt',
        'reply_email' => 'Antwoord per e-mail',
        'send_mail' => 'Stuur een e-mail naar de klant',
        'limit_error' => 'U heeft minder dan 5 minuten geleden al een contactverzoek verzonden',
        'store_success' => 'Het contactverzoek is succesvol geregistreerd',
    ],
    'status' => [
        'read' => 'Verdrag',
        'unread' => 'Niet verwerkt',
    ],
    'webhook' => [
        'title' => 'Nieuw contactverzoek',
        'description' => 'Er is een nieuw contactverzoek ontvangen',
    ],
    'errors' => [
        'not_found' => 'Contactverzoek is niet gevonden',
        'update_failed' => 'Updaten van contactverzoek mislukt',
    ],
    'status_updated_at' => 'Status bijgewerkt op :date',
    'settings' => [
        'title' => 'Voorkeuren voor contactpagina\'s',
        'description' => 'Configureer uw voorkeuren voor de contactpagina.',
        'security_settings' => 'Beveiligingsinstellingen',
        'media_settings' => 'Media-instellingen',
        'enable_captcha' => 'Captcha activeren',
        'enable_captcha_description' => 'Voeg extra bescherming tegen spam toe',
        'webhook' => 'Een externe URL waarschuwen',
        'webhook_description' => 'Contactverzoeken naar een externe URL verzenden',
        'subscribers' => 'Personeel op de hoogte stellen',
        'subscribers_description' => 'Contactverzoeken naar specifiek personeel sturen',
        'require_login' => 'Een verbinding vereisen',
        'require_login_description' => 'Gebruikers moeten ingelogd zijn om een bericht te kunnen verzenden',
        'page_image' => 'Afbeelding van de pagina',
        'disabled' => 'Invalide',
        'enabled' => 'Geactiveerd',
    ],
    'name_placeholder' => 'Uw naam',
];
