<?php

/*
 * This file is part of the CLIENTXCMS project.
 * This file is the property of the CLIENTXCMS association. Any unauthorized use, reproduction, or download is prohibited.
 * For more information, please consult our support: clientxcms.com/client/support.
 * Year: 2024
 */
return [
    'title' => '联系方式',
    'pending' => '待处理的联系请求',
    'description' => '处理您的客户区域中的用户的联系请求。',
    'management_title' => '管理联系请求',
    'management_description' => '所有联系请求的列表',
    'show_title' => '联系方式',
    'show_description' => '查看联系请求详细信息',
    'title_page' => '联系我们',
    'subject' => '请求主题',
    'content_label' => '描述您的要求',
    'object_label' => '请求的目的',
    'max_characters' => '仅限 :max 个字符',
    'send' => '发送请求',
    'subtitle_page' => '我们很高兴收到您的消息。 填写下面的表格，我们将尽快回复您。',
    'actions' => [
        'delete_success' => '联系请求已成功删除',
        'update_success' => '联系请求状态已成功更新',
        'reply_email' => '通过电子邮件回复',
        'send_mail' => '向客户发送电子邮件',
        'limit_error' => '您在不到 5 分钟前已发送联系请求',
        'store_success' => '联系请求已成功注册',
    ],
    'status' => [
        'read' => '条约',
        'unread' => '未处理',
    ],
    'webhook' => [
        'title' => '新的联系请求',
        'description' => '已收到新的联系请求',
    ],
    'errors' => [
        'not_found' => '未找到联系请求',
        'update_failed' => '联系人请求更新失败',
    ],
    'status_updated_at' => '状态更新于 :date',
    'settings' => [
        'title' => '联系页面首选项',
        'description' => '配置您对联系页面的首选项。',
        'security_settings' => '安全设置',
        'media_settings' => '媒体设置',
        'enable_captcha' => '激活验证码',
        'enable_captcha_description' => '添加针对垃圾邮件的额外保护',
        'webhook' => '通知外部 URL',
        'webhook_description' => '将联系请求发送到外部 URL',
        'subscribers' => '通知人员',
        'subscribers_description' => '向特定人员发送联系请求',
        'require_login' => '需要连接',
        'require_login_description' => '用户必须登录才能发送消息',
        'page_image' => '页面图片',
        'disabled' => '禁用',
        'enabled' => '激活',
    ],
    'name_placeholder' => '你的名字',
];
