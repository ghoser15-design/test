<?php
/*
* version    1.6, 2015-07-16
*/


$app_settings_model = new waAppSettingsModel();
$settings = json_decode($app_settings_model->get(array('shop', 'storequickorder'), 'options'), true);



if (!isset($settings['window_display_product_image'])) {
$settings['window_display_product_image'] = '1';
}

if (!isset($settings['window_display_product_image_size'])) {
    $settings['window_display_product_image_size'] = '96x96';
}

if (!isset($settings['window_display_product_name'])) {
    $settings['window_display_product_name'] = '1';
}



$settings_enc = json_encode($settings);
$app_settings_model->set(array('shop', 'storequickorder'), 'options', $settings_enc);