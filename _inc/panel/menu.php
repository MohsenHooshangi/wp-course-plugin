<?php
add_action('admin_menu', 'vip_register_menu');
function vip_register_menu()
{
    add_menu_page(
        'پلاگین اشتراک ویژه ( VIP )',
        'پلاگین اشتراک ویژه',
        'manage_options',
        'vip_home',
        'wp_vip_home_handler'
    );
    add_submenu_page(
        'vip_home',
        'لیست کاربران ( VIP )',
        'لیست کاربران',
        'manage_options',
        'vip_users',
        'wp_vip_user_list_handler'
    );
    add_submenu_page(
        'vip_home',
        'لیست تراکنش های ( VIP )',
        'لیست تراکنش',
        'manage_options',
        'vip_transactions',
        'wp_vip_transaction_list_handler'
    );
    add_submenu_page(
        'vip_home',
        '  پلن های ( VIP )',
        'پلن های VIP',
        'manage_options',
        'vip_plans',
        'wp_vip_plan_list_handler'
    );
    add_submenu_page(
        'vip_home',
        'تنظیمات ( VIP )',
        'تنظیمات',
        'manage_options',
        'vip_settings',
        'wp_vip_setting_handler'
    );
    
}

function wp_vip_home_handler()
{
    echo 'vip home';
}

function wp_vip_user_list_handler()
{
    include_once VIP_PLUGIN_DIR . 'view/admin/delete-user.php';
    include_once VIP_PLUGIN_DIR . 'view/admin/update-user.php';
    include_once VIP_PLUGIN_DIR . 'view/admin/user-list.php';
}

function wp_vip_transaction_list_handler()
{
    echo 'user transactions';
}

function wp_vip_plan_list_handler()
{
    echo 'user plans';
}

function wp_vip_setting_handler()
{
    echo 'settings';
}