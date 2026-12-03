<?php

/*
 *
 * Storequickorder plugin for Webasyst framework.
 *
 * @name Storequickorder
 * @author EasyIT LLC
 * @link http://easy-it.ru/
 * @copyright Copyright (c) 2015, EasyIT LLC
 * @version    1.6.4, 2016-03-17
 *
 */

$app_settings_model = new waAppSettingsModel();
$settings_data = array (
    'status' => '1', // с 1.6.4
    'button_name' => _wp('Buy in 1 click'),//'Купить в 1 клик',
    'window_name' => _wp('Quick order'),//'Быстрый заказ',
    'window_button_name' => _wp('To order'),
    'window_description' => '',
    'captcha' => '0',
    'comment' => '0',
    'fields' =>
        array (
            0 => array (
                    'name' => _wp('Phone'), //'Телефон',
                    'type' => 'phone',
                    'required' => '1',
                ),
        ),
    'butpos' => '0',
    'butpos_align' => 'left',
    'butpos_hook' => '1',
    'more_styles' => '/* ' . _wp('Style is responsible for the "To order" button in the dialog box') . ' */
#storequickorder input.submit-button {
   /* width: 96%; margin-left: 2%; - ' . _wp('button full-width') . ' */
}
'   . '

/* ' . _wp('Style names of the fields in the dialog box') . ' */
#storequickorder div.wa-name {
    /* text-align: right; - ' . _wp('presses the right name') . ' */
}',
    'additional_script' => 'function storequickorder_event_order_created() {
    //yaCounterXXXXXX.reachGoal(\'TARGET_NAME\');
    //return true;
}',
    'butpos_cart_hook' => '1',
    'always_show_active_button' => false,
    'button_name_not_available' => _wp('Buy in 1 click'),//'Купить в 1 клик',
    'yaCounter_enabled' => false,
    'ga_enabled' => false,

    /* 1.5 */
    'button_cart_name' => _wp('Buy in 1 click'),
    'button_cart_default_background_color' => '',
    'button_cart_hover_background_color' => '',
    'butpos_cart' => '0',
    'butpos_cart_align' => 'left',
    'button_class' => 'button storequickorder_product_button',
    'button_cart_class' => 'button storequickorder_cart_button',
    'window_button_class' => 'button',

    /* 1.6 */
    'window_display_product_image_size' => '96x96',
    'window_display_product_image' => '1',
    'window_display_product_name' => '1',

    /* 1.6.2 */
    'window_vert_align' => true,
    'window_style_position_absolute' => false,

    /* 1.6.4 */
    'include_cart' => true,
    'check_stock_delay' => '200',
    'window_margin_top' => '200'
);


$json_settings_data = json_encode($settings_data);
$app_settings_model->set(array('shop', 'storequickorder'), 'options', $json_settings_data);