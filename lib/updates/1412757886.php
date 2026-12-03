<?php
/*
 * version    1.3, 2014-10-15
 */

$app_settings_model = new waAppSettingsModel();
$settings = json_decode($app_settings_model->get(array('shop', 'storequickorder'), 'options'), true);

if (!isset($settings['button_default_background_color'])) {
	$settings['button_default_background_color'] = '';
}

if (!isset($settings['button_hover_background_color'])) {
	$settings['button_hover_background_color'] = '';
}

if (!isset($settings['butpos_hook'])) {
	$settings['butpos_hook'] = 1;
}

if (!isset($settings['more_styles'])) {
	$settings['more_styles'] = '/* Стиль отвечающий за кнопку "Заказать" в диалоговом окне */
#storequickorder input.submit-button {
   /*width: 100px; закомментирован*/
}
';
}

if (!isset($settings['additional_script'])) {
	$settings['additional_script'] = 'function storequickorder_event_order_created() {
    //yaCounterXXXXXX.reachGoal(\'TARGET_NAME\');
    //return true;
}';
}

$settings_enc = json_encode($settings);
$app_settings_model->set(array('shop', 'storequickorder'), 'options', $settings_enc);
