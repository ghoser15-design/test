<?php
/*
 * version    1.4, 2015-05-13
 */

$app_settings_model = new waAppSettingsModel();
$settings = json_decode($app_settings_model->get(array('shop', 'storequickorder'), 'options'), true);



if (!isset($settings['butpos_cart_hook'])) {
    $settings['butpos_cart_hook'] = '1';
}

if (!isset($settings['always_show_active_button'])) {
    $settings['always_show_active_button'] = false;
}

if (!isset($settings['button_name_not_available'])) {
    $settings['button_name_not_available'] = _wp('Buy in 1 click');
}

if (!isset($settings['window_button_name'])) {
    $settings['window_button_name'] = _wp('To order');
}

if (!isset($settings['yaCounter_enabled'])) {
    $settings['yaCounter_enabled'] = false;
}

if (!isset($settings['ga_enabled'])) {
    $settings['ga_enabled'] = false;
}

$settings_enc = json_encode($settings);
$app_settings_model->set(array('shop', 'storequickorder'), 'options', $settings_enc);