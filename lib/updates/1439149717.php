<?php
/*
 * @version    1.6.2, 2015-08-10
*/


$app_settings_model = new waAppSettingsModel();
$settings = json_decode($app_settings_model->get(array('shop', 'storequickorder'), 'options'), true);


if (!isset($settings['window_vert_align'])) {
    $settings['window_vert_align'] = true;
}

if (!isset($settings['window_style_position_absolute'])) {
    $settings['window_style_position_absolute'] = false;
}


$settings_enc = json_encode($settings);
$app_settings_model->set(array('shop', 'storequickorder'), 'options', $settings_enc);