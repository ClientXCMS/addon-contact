<?php

/*
 * This file is part of the CLIENTXCMS project.
 * This file is the property of the CLIENTXCMS association. Any unauthorized use, reproduction, or download is prohibited.
 * For more information, please consult our support: clientxcms.com/client/support.
 * Year: 2024
 */
return [
    'title' => 'Contatos',
    'pending' => 'Solicitações de contato pendentes',
    'description' => 'Processe solicitações de contato de seus usuários em sua área de cliente.',
    'management_title' => 'Gestão de pedidos de contacto',
    'management_description' => 'Lista de todas as solicitações de contato',
    'show_title' => 'Detalhes de contato',
    'show_description' => 'Ver detalhes da solicitação de contato',
    'title_page' => 'Contate-nos',
    'subject' => 'Assunto do pedido',
    'content_label' => 'Descreva sua solicitação',
    'object_label' => 'Finalidade do pedido',
    'max_characters' => 'Limitado a :max caracteres',
    'send' => 'Enviar solicitação',
    'subtitle_page' => 'Teremos o maior prazer em receber suas mensagens. Preencha o formulário abaixo e responderemos o mais breve possível.',
    'actions' => [
        'delete_success' => 'A solicitação de contato foi excluída com sucesso',
        'update_success' => 'O status da solicitação de contato foi atualizado com sucesso',
        'reply_email' => 'Responder por e-mail',
        'send_mail' => 'Enviar um e-mail ao cliente',
        'limit_error' => 'Você já enviou uma solicitação de contato há menos de 5 minutos',
        'store_success' => 'O pedido de contacto foi registado com sucesso',
    ],
    'status' => [
        'read' => 'Tratado',
        'unread' => 'Não processado',
    ],
    'webhook' => [
        'title' => 'Nova solicitação de contato',
        'description' => 'Uma nova solicitação de contato foi recebida',
    ],
    'errors' => [
        'not_found' => 'Solicitação de contato não encontrada',
        'update_failed' => 'Falha na atualização da solicitação de contato',
    ],
    'status_updated_at' => 'Status atualizado em :date',
    'settings' => [
        'title' => 'Preferências da página de contato',
        'description' => 'Configure suas preferências para a página de contato.',
        'security_settings' => 'Configurações de segurança',
        'media_settings' => 'Configurações de mídia',
        'enable_captcha' => 'Ativar captcha',
        'enable_captcha_description' => 'Adicione proteção adicional contra spam',
        'webhook' => 'Notificar uma URL externa',
        'webhook_description' => 'Enviar solicitações de contato para uma URL externa',
        'subscribers' => 'Notificar o pessoal',
        'subscribers_description' => 'Enviar solicitações de contato para pessoal específico',
        'require_login' => 'Requer uma conexão',
        'require_login_description' => 'Os usuários devem estar logados para enviar uma mensagem',
        'page_image' => 'Imagem da página',
        'disabled' => 'Desactivado',
        'enabled' => 'Ativado',
    ],
    'name_placeholder' => 'Seu nome',
];
