<?php

/*
 * This file is part of the CLIENTXCMS project.
 * This file is the property of the CLIENTXCMS association. Any unauthorized use, reproduction, or download is prohibited.
 * For more information, please consult our support: clientxcms.com/client/support.
 * Year: 2024
 */
return [
    'title' => 'Contatti',
    'pending' => 'Richieste di contatto pendenti',
    'description' => 'Elabora le richieste di contatto dei tuoi utenti nella tua area clienti.',
    'management_title' => 'Gestione delle richieste di contatto',
    'management_description' => 'Elenco di tutte le richieste di contatto',
    'show_title' => 'Dettagli di contatto',
    'show_description' => 'Visualizza i dettagli della richiesta di contatto',
    'title_page' => 'Contattaci',
    'subject' => 'Oggetto della richiesta',
    'content_label' => 'Descrivi la tua richiesta',
    'object_label' => 'Oggetto della richiesta',
    'max_characters' => 'Limitato a :max caratteri',
    'send' => 'Invia richiesta',
    'subtitle_page' => 'Saremo lieti di ricevere i vostri messaggi. Compila il modulo sottostante e ti risponderemo il prima possibile.',
    'actions' => [
        'delete_success' => 'La richiesta di contatto è stata eliminata con successo',
        'update_success' => 'Lo stato della richiesta di contatto è stato aggiornato con successo',
        'reply_email' => 'Risposta via e-mail',
        'send_mail' => 'Invia un\'e-mail al cliente',
        'limit_error' => 'Hai già inviato una richiesta di contatto meno di 5 minuti fa',
        'store_success' => 'La richiesta di contatto è stata registrata con successo',
    ],
    'status' => [
        'read' => 'Trattato',
        'unread' => 'Non elaborato',
    ],
    'webhook' => [
        'title' => 'Nuova richiesta di contatto',
        'description' => 'È stata ricevuta una nuova richiesta di contatto',
    ],
    'errors' => [
        'not_found' => 'La richiesta di contatto non è stata trovata',
        'update_failed' => 'Aggiornamento della richiesta di contatto fallito',
    ],
    'status_updated_at' => 'Stato aggiornato il :date',
    'settings' => [
        'title' => 'Preferenze della pagina dei contatti',
        'description' => 'Configura le tue preferenze per la pagina dei contatti.',
        'security_settings' => 'Impostazioni di sicurezza',
        'media_settings' => 'Impostazioni multimediali',
        'enable_captcha' => 'Attiva captcha',
        'enable_captcha_description' => 'Aggiungere ulteriore protezione contro lo spam',
        'webhook' => 'Notifica un URL esterno',
        'webhook_description' => 'Invia richieste di contatto a un URL esterno',
        'subscribers' => 'Avvisare il personale',
        'subscribers_description' => 'Inviare richieste di contatto a personale specifico',
        'require_login' => 'Richiedi una connessione',
        'require_login_description' => 'Gli utenti devono essere registrati per inviare un messaggio',
        'page_image' => 'Immagine della pagina',
        'disabled' => 'Disabile',
        'enabled' => 'Attivante',
    ],
    'name_placeholder' => 'Il tuo nome',
];
