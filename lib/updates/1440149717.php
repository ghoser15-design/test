<?php
/*
 * @version    1.6.4 2016-03-17
*/


$app_settings_model = new waAppSettingsModel();
$settings = json_decode($app_settings_model->get(array('shop', 'storequickorder'), 'options'), true);


if (!isset($settings['include_cart'])) {
    $settings['include_cart'] = true;
    $settings['check_stock_delay'] = '200';
    $settings['window_margin_top'] = '200';
}


$settings_enc = json_encode($settings);
$app_settings_model->set(array('shop', 'storequickorder'), 'options', $settings_enc);