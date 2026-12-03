<?php
/*
* version    1.5, 2015-06-22
*/


$app_settings_model = new waAppSettingsModel();
$settings = json_decode($app_settings_model->get(array('shop', 'storequickorder'), 'options'), true);



if (!isset($settings['button_cart_name'])) {
$settings['button_cart_name'] = _wp('Buy in 1 click');
}

if (!isset($settings['button_cart_default_background_color'])) {
    $settings['button_cart_default_background_color'] = '';
}

if (!isset($settings['button_cart_hover_background_color'])) {
    $settings['button_cart_hover_background_color'] = '';
}

if (!isset($settings['butpos_cart'])) {
    $settings['butpos_cart'] = '0';
}
if (!isset($settings['butpos_cart_align'])) {
    $settings['butpos_cart_align'] = 'left';
}

if (!isset($settings['button_class'])) {
    $settings['button_class'] = 'button';
}

if (!isset($settings['button_cart_class'])) {
    $settings['button_cart_class'] = 'button';
}

if (!isset($settings['window_button_class'])) {
    $settings['window_button_class'] = 'button';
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