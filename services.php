<?php

return [
    'services' => '服务',
    'product' => '产品',
    'price' => '价格',
    'status' => '状态',
    'name' => '名称',
    'actions' => '操作',
    'view' => '查看',

    'product_details' => '产品详情',
    'billing_cycle' => '计费周期',
    'cancel' => '取消',
    'cancellation' => ':service 的取消',
    'cancel_are_you_sure' => '您确定要取消此服务吗？',
    'cancel_reason' => '取消原因',
    'cancel_type' => '取消类型',
    'cancel_immediate' => '立即取消',
    'cancel_end_of_period' => '在计费周期结束时取消',
    'cancel_immediate_warning' => '当您按下下方按钮时，服务将立即取消，您将无法再使用它。',
    'cancellation_requested' => '已申请取消',

    'current_plan' => '当前套餐',
    'new_plan' => '新套餐',
    'change_plan' => '更换套餐',
    'current_price' => '当前价格',
    'new_price' => '新价格',
    'upgrade' => '升级',
    'upgrade_summary' => '升级摘要',
    'total_today' => '今日总计',
    'upgrade_service' => '升级服务',
    'upgrade_choose_product' => '选择要升级到的产品',
    'upgrade_choose_config' => '选择升级配置',
    'next_step' => '下一步',

    'upgrade_pending' => '存在未支付的升级/降级发票时，无法进行升级',

    'outstanding_invoice' => '您有未支付的发票。',
    'view_and_pay' => '点击此处查看并支付',

    'statuses' => [
        'pending' => '待处理',
        'active' => '活跃',
        'cancelled' => '已取消',
        'suspended' => '已暂停',
        'cancellation_pending' => '取消待处理',
    ],
    'billing_cycles' => [
        'day' => '天|天',
        'week' => '周|周',
        'month' => '月|月',
        'year' => '年|年',
    ],
    'every_period' => '每 :period :unit',
    'price_every_period' => '每 :period :unit :price',
    'price_one_time' => '一次性 :price',
    'expires_at' => '到期时间',
    'auto_pay' => '自动支付方式',
    'auto_pay_not_configured' => '未配置',

    'no_services' => '未找到服务',
    'update_billing_agreement' => '更新计费协议',
    'clear_billing_agreement' => '清除计费协议',
    'select_billing_agreement' => '选择计费协议',

    'remove_payment_method' => '移除支付方式',
    'remove_payment_method_confirm' => '您确定要从该服务中移除支付方式 ":name" 吗？您的服务将无法再自动支付发票。',
];