<?php

$app_settings_model = new waAppSettingsModel();
$settings = json_decode($app_settings_model->get(array('shop', 'storequickorder'), 'options'), true);
if (!isset($settings['butpos'])) {
	$settings['butpos'] = '0';
}
if (!isset($settings['butpos_align'])) {
	$settings['butpos_align'] = 'left';
}
$settings_enc = json_encode($settings);
$app_settings_model->set(array('shop', 'storequickorder'), 'options', $settings_enc);
