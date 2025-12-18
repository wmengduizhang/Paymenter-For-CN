<?php

return [
    'account' => '账户',
    'personal_details' => '个人详情',
    'security' => '安全',
    'credits' => '余额',

    'change_password' => '修改密码',

    'two_factor_authentication' => '双因素认证',
    'two_factor_authentication_description' => '启用双因素认证，为您的账户增加额外的安全层。',
    'two_factor_authentication_enabled' => '您的账户已启用双因素认证。',
    'two_factor_authentication_enable' => '启用双因素认证',
    'two_factor_authentication_disable' => '禁用双因素认证',
    'two_factor_authentication_disable_description' => '您确定要禁用双因素认证吗？这将移除您账户的额外安全层。',
    'two_factor_authentication_enable_description' => '要启用双因素认证，您需要使用认证应用（如Google Authenticator或Authy）扫描下方的二维码。',
    'two_factor_authentication_qr_code' => '使用您的认证应用扫描下方的二维码：',
    'two_factor_authentication_secret' => '或手动输入以下代码：',

    'sessions' => '会话',
    'sessions_description' => '管理并登出您在其他浏览器和设备上的活跃会话。',
    'logout_sessions' => '登出此会话',

    'input' => [
        'current_password' => '当前密码',
        'current_password_placeholder' => '您的当前密码',
        'new_password' => '新密码',
        'new_password_placeholder' => '您的新密码',
        'confirm_password' => '确认密码',
        'confirm_password_placeholder' => '确认您的新密码',

        'two_factor_code' => '输入您认证应用中的代码',
        'two_factor_code_placeholder' => '您的双因素认证代码',

        'currency' => '货币',
        'amount' => '金额',
        'payment_gateway' => '支付网关',
    ],

    'notifications' => [
        'password_changed' => '密码已修改。',
        'password_incorrect' => '当前密码不正确。',
        'two_factor_enabled' => '双因素认证已启用。',
        'two_factor_disabled' => '双因素认证已禁用。',
        'two_factor_code_incorrect' => '代码不正确。',
        'session_logged_out' => '会话已登出。',
    ],

    'no_credit' => '您没有余额。',
    'add_credit' => '添加余额',
    'credit_deposit' => '余额充值（:currency）',

    'payment_methods' => '支付方式',
    'recent_transactions' => '最近交易',
    'saved_payment_methods' => '已保存的支付方式',
    'setup_payment_method' => '添加新的支付方式',
    'no_saved_payment_methods' => '您没有已保存的支付方式。',
    'saved_payment_methods_description' => '管理您已保存的支付方式，以便更快结账和自动支付。',
    'no_saved_payment_methods_description' => '您可以添加支付方式，使未来的支付更快捷，并为您的服务启用自动支付。',
    'add_payment_method' => '添加支付方式',
    'payment_method_statuses' => [
        'active' => '活跃',
        'inactive' => '不活跃',
        'expired' => '已过期',
        'pending' => '待处理',
    ],
    'payment_method_added' => '支付方式已添加。',
    'payment_method_add_failed' => '添加支付方式失败。请重试。',
    'services_linked' => '已关联 :count 个服务',
    'remove' => '移除',
    'remove_payment_method' => '移除支付方式',
    'remove_payment_method_confirm' => '您确定要移除 :name 吗？此操作无法撤销。',
    'expires' => '到期时间 :date',
    'cancel' => '取消',
    'confirm' => '是的，移除',
    'email_notifications' => '邮件通知',
    'in_app_notifications' => '应用内通知',
    'notifications_description' => '管理您的通知偏好。您可以选择通过邮件、应用内（推送）或两者接收通知。',
    'notification' => '通知',

    'push_notifications' => '推送通知',
    'push_notifications_description' => '启用推送通知，即使您不在网站上，也能在浏览器中实时接收更新。',
    'enable_push_notifications' => '启用推送通知',
    'push_status' => [
        'not_supported' => '您的浏览器不支持推送通知。',
        'denied' => '推送通知已被阻止。请在浏览器设置中启用。',
        'subscribed' => '推送通知已启用。',
    ],
];