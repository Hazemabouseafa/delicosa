<?php
if (!defined('WP_CLI') || !WP_CLI) exit;
deli_seed();
deli_trade_install();
deli_guides_install();
deli_collection_install();
deli_import_specs();
if (!did('home') || !did('products') || !count(deli_all_products())) {
    WP_CLI::error('Delicosa content initialization failed.');
}
$address = getenv('DELICOSA_ADMIN_EMAIL');
if (is_email($address) && $address !== 'admin@example.invalid' && !get_option('delicosa_notification_setup')) {
    if (get_option('admin_email') === 'admin@example.invalid') {
        update_option('admin_email', $address);
        $admin = get_user_by('login', 'delicosa_manager');
        if ($admin && $admin->user_email === 'admin@example.invalid') {
            wp_update_user(['ID'=>$admin->ID, 'user_email'=>$address]);
        }
    }
    $options = get_option('deli_options', []);
    if (empty($options['notify'])) {
        $options['notify'] = $address;
        update_option('deli_options', $options);
    }
    update_option('delicosa_notification_setup', 1);
}
WP_CLI::success('Delicosa products: ' . count(deli_all_products()));
