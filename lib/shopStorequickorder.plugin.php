<?php

/*
 *
 * Storequickorder plugin for Webasyst framework.
 *
 * @name Storequickorder
 * @author EasyIT LLC
 * @link http://easy-it.ru/
 * @copyright Copyright (c) 2015, EasyIT LLC
 * @version    1.6.4.1, 2016-03-21
 *
 */

class shopStorequickorderPlugin extends shopPlugin
{

    public function frontendHead() {
        //$this->addJs('js/storequickorder.js');
        //$this->addCss('css/storequickorder.css');

        /* доп стили и скрипты */
        $app_settings_model = new waAppSettingsModel();
        $settings = json_decode($app_settings_model->get(array('shop', 'storequickorder'), 'options'), true);
        $app_static_url = wa()->getAppStaticUrl('shop') . 'plugins/storequickorder/';
        /* стили */
        $style = '<link rel="stylesheet" href="' . $app_static_url . 'css/storequickorder.css">'. "\n" . self::getStyles();



        $script = '<script  type="text/javascript" src="' . $app_static_url . 'js/storequickorder.js">' . "\n" . '</script><script  type="text/javascript">';
        /* Добавляем доп. скрипты, например для отправки параметров в яндекс.метрику */
        if (!empty($settings['additional_script'])) {
            $additional = $settings['additional_script'];
            $additional = str_replace(
                '$("input[name=\'customer[phone]\']").mask',
                '$("#storequickorder input[name=\'customer[phone]\']").mask',
                $additional
            );
            $additional = str_replace(
                '<input type="checkbox" name="agreement">',
                '<input type="checkbox" name="agreement" checked="checked" value="1">',
                $additional
            );
            $script .= "\n" . $additional . "\n";
            $script .= "\n" . '$(function(){ function wcCheckAgree(){ $(\'input[name=agreement],input[name=service_agreement],input[name=terms]\').prop(\'checked\', true); } wcCheckAgree(); setTimeout(wcCheckAgree, 500); });' . "\n";
        }

        $script.= self::getScripts();
        $script.='</script>';
        return $style . "\n" . $script;
    }

    public function frontendProduct()
    {
        $but_html = '';
        $app_settings_model = new waAppSettingsModel();
        $settings = json_decode($app_settings_model->get(array('shop', 'storequickorder'), 'options'), true);

        if ($settings['butpos_hook']) {
            $but_html = $this->getHtmlButton('product');
        }

        return array('cart' => $but_html);
    }

    /* кнопка в корзине */
    public function frontendCart()
    {
        //$this->addJs('js/storequickorder.js');
        //$this->addCss('css/storequickorder.css');
        $but_html = '';

        $app_settings_model = new waAppSettingsModel();
        $settings = json_decode($app_settings_model->get(array('shop', 'storequickorder'), 'options'), true);

        if ($settings['butpos_cart_hook']) {
            $but_html = $this->getHtmlButton('frontend_cart');
        }

        return  $but_html;
    }


    /* доп содержимое рядом с номером заказа */
    public function backendOrder($order_data)
    {
        $return = array();

        if ( isset($order_data['params']['plugin_storequickorder_preorder']) && ($order_data['params']['plugin_storequickorder_preorder'] == true)  ) {
            $return['title_suffix'] = '<span class="label"><i class="icon16 plugins"></i>' . _wp('Buy in 1 click') . ':' . _wp('Preorder') . '</span>';
        } elseif ( isset($order_data['params']['plugin_storequickorder'])  ) {
            $return['title_suffix'] = '<span class="label"><i class="icon16 plugins"></i>' . _wp('Buy in 1 click') . '</span>';
        } else {

        }
        return $return;
    }


    /* для вставки в произвольное место карточки товара, и в списки товаров(категорий) */
    public static function product_button($product = null) {
        return self::getHtmlButton('product', $product);
    }


    /* для вставки в произвольное место корзины */
    public static function cart_button() {
        return self::getHtmlButton('frontend_cart');
    }

    public static function getHtmlButton($place = null, $product = false) {
        $app_settings_model = new waAppSettingsModel();
        $settings = json_decode($app_settings_model->get(array('shop', 'storequickorder'), 'options'), true);

        $product_preorder_enabled = false;
        $product_id = false;
        if (empty($product)) {

        } elseif (is_array($product)) {
            $product_id = $product['id'];
        } elseif (is_numeric($product)) {
            $product_id = $product;
        } elseif (isset($product['id'])) {
            $product_id = $product['id'];
        }

        if (!empty($product_id)) {
           // TODO: 1.7
        }

        $but_html = '';
        $butpos_beg = $butpos_end = '';
        $button_id = 'storequickorder-button_' . md5(uniqid(rand(), true));
        if ($settings['status']) {
            $button_class = '';
            if ($place == 'product') {
                if ($settings['butpos']) {
                    $butpos_beg = '<div class="storequickorder_pos '.$settings['butpos_align'].'">';
                    $butpos_end = '</div>';
                }

                $button_class = (!empty($settings['button_class'])? $settings['button_class'] : '');

            } elseif ($place == 'frontend_cart') {
                if ($settings['butpos_cart']) {
                    $butpos_beg = '<div class="storequickorder_pos '.$settings['butpos_cart_align'].'">';
                    $butpos_end = '</div>';
                }

                $button_class = (!empty($settings['button_cart_class'])? $settings['button_cart_class'] : '');

            }

            $script = '<script  type="text/javascript">';
//            $init_options = '{button_id: "' . $button_id . '" }';
            $init_options = '{button_id: "' . $button_id . '", preorder_enabled: "' . $product_preorder_enabled . '", product_id: "' . $product_id . '"  }';

            /* начало doc.ready */
            $script.='
            $(function(){';

            if ($place == 'product') {
                // инит кнопки купить в 1 клик в Карточке товара
                $script.= "\n" . '$.storequickorder.initProduct(' . $init_options . ')';
            } elseif ($place == 'frontend_cart') {
                // инит кнопки купить в 1 клик в Карточке товара
                $script.= "\n" . '$.storequickorder.initFrontendCart(' . $init_options . ')';
            } else {
                // инит кнопки купить в 1 клик в других случаях
                $script.= "\n" . '$.storequickorder.initProduct(' . $init_options . ')';
            }

            /* конец doc.ready */
            $script.='
            })
</script>' ;
            $but_html =  $script . $butpos_beg
                . '<input data-app-url="' . wa()->getAppUrl() . '" class="storequickorder-button ' . $button_class . ' ' . $button_id . '" value="' . ($place == 'frontend_cart'? $settings['button_cart_name'] : $settings['button_name']) . '" type="button" data-button_id="' . $button_id . '">'
                . $butpos_end;

            /*$but_html =  $script . $butpos_beg
            . '<input data-app-url="' . wa()->getAppUrl() . '" class="storequickorder-button ' . $button_class . '" value="' . ($place == 'frontend_cart'? $settings['button_cart_name'] : $settings['button_name']) . '" type="button" id="' . $button_id . '">'
            . $butpos_end;*/
        }
        return $but_html;
    }


    public static function getScripts() {
        $app_settings_model = new waAppSettingsModel();
        $settings = json_decode($app_settings_model->get(array('shop', 'storequickorder'), 'options'), true);
        $options = '{';
        $options .= 'always_show_active_button : ' . (!empty($settings['always_show_active_button'])? 'true' : 'false') . ',' ;
        $options .= 'button_name : "' . (!empty($settings['button_name'])? $settings['button_name'] : '') . '",' ;
        $options .= 'button_cart_name : "' . (!empty($settings['button_cart_name'])? $settings['button_cart_name'] : '') . '",' ;
        $options .= 'button_name_not_available : "' . (!empty($settings['button_name_not_available'])? $settings['button_name_not_available'] : '') . '",' ;
        $options .= 'window_vert_align : ' . (!empty($settings['window_vert_align'])? 'true' : 'false') . ',' ;
        $options .= 'window_style_position_absolute : ' . (!empty($settings['window_style_position_absolute'])? 'true' : 'false') . ',' ;
        $options .= 'window_margin_top : "' . (!empty($settings['window_margin_top'])? $settings['window_margin_top'] : '') . '",' ;
        $options .= 'check_stock_delay : "' . (!empty($settings['check_stock_delay'])? $settings['check_stock_delay'] : '') . '",' ;

        $options .= 'yaCounter_enabled : ' . (!empty($settings['yaCounter_enabled'])? $settings['yaCounter_enabled'] : 'false') . ',' ;
        $options .= 'ga_enabled : ' . (!empty($settings['ga_enabled'])? $settings['ga_enabled'] : 'false') . ',' ;

        $options .= 'yaCounter_id : "' . (!empty($settings['yaCounter_id'])? $settings['yaCounter_id'] : '') . '",' ;
        $options .= 'yaCounter_target_name : "' . (!empty($settings['yaCounter_target_name'])? $settings['yaCounter_target_name'] : '') . '",' ;

        $options .= 'ga_id : "' . (!empty($settings['ga_id'])? $settings['ga_id'] : '') . '",' ;
        $options .= 'ga_target_name : "' . (!empty($settings['ga_target_name'])? $settings['ga_target_name'] : '') . '"' ;

        $options .= '}';


        return '$(function(){ $.storequickorder.setOptions(' . $options . ') });';
    }

    public static function getStyles() {
        $app_settings_model = new waAppSettingsModel();
        $settings = json_decode($app_settings_model->get(array('shop', 'storequickorder'), 'options'), true);
        $style_data = array();

        if (!empty($settings['button_default_background_color'])) {
            $style_data['button']['default']['background'] = '#' . str_replace('#', '', $settings['button_default_background_color']) . ' !important';
        }
        if (!empty($settings['button_hover_background_color'])) {
            $style_data['button']['hover']['background'] = '#' . str_replace('#', '', $settings['button_hover_background_color']) . ' !important';
        }


        if (!empty($settings['button_cart_default_background_color'])) {
            $style_data['button']['default']['background'] = '#' . str_replace('#', '', $settings['button_cart_default_background_color']) . ' !important';
        }
        if (!empty($settings['button_cart_hover_background_color'])) {
            $style_data['button']['hover']['background'] = '#' . str_replace('#', '', $settings['button_cart_hover_background_color']) . ' !important';
        }

        $style = "<style>\n" . self::getButtonStyleByData($style_data) . (!empty($settings['more_styles']) ? " \n" . $settings['more_styles'] : '') . "\n</style>";
        return $style;
    }


    public static function styleHelper($style_data = array()) {
        $style = '';
        foreach ($style_data as $key => $value) {
            $style .= $key . ' : ' . $value . ';';
        }
        return $style;
    }

    public static function getButtonStyleByData($full_style_data = array()) {
        $style_button_beg = '.storequickorder-button { ';
$style_button_end = ' }';
$style_button_hover_beg = '.storequickorder-button:hover { ';
$style_button_hover_end = ' }';

return (!empty($full_style_data['button']['default'])?$style_button_beg . self::styleHelper($full_style_data['button']['default']) . $style_button_end : '')
. (!empty($full_style_data['button']['hover'])? $style_button_hover_beg . self::styleHelper($full_style_data['button']['hover']) . $style_button_hover_end: '') ;
}


    public static function isOrderedThroughBuyoneclick($order) {
        if (isset($order['params']['plugin_storequickorder'])) {
            return true;
        } else {
            return false;
        }
    }

    public function backendProduct($product)
    {
        /* TODO: 1.7 */
        return array();
        $model = new shopStorequickorderPreorderPluginModel();
        $data = $model->getById($product->id);
        $preorder_checked = '';
        if ($data['preorder_enabled']) {
            $preorder_checked = ' checked="checked"';
        }
        $edit_basics = <<<HTML
<div id="s-product-form-storequickorder--preorder-field" class="field">
	<div class="name">
		Под заказ
		<p class="hint">Если вкл, тогда вместо кнопки "Купить" появится кнопка "Купить под заказ"</p>
	</div>
	<div class="value">
	    <input type="checkbox" id="s-product-form-storequickorder-preorder" name="storequickorder_preorder" {$preorder_checked}></textarea>
	</div>
</div>
HTML;
        return compact('edit_basics');

    }

    public function productSave($product)
    {
        /* TODO: 1.7 */
        return true;
        $model = new shopStorequickorderPreorderPluginModel();
        $prep_preorder = waRequest::issetPost('storequickorder_preorder', null, 'int') ? 1 : 0;
        $id = $product['data']['id'];
        $sql = "insert into shop_storequickorder_preorder (product_id, preorder_enabled) values (?, ?) on duplicate key update preorder_enabled=?";
        $model->query($sql, $id, $prep_preorder, $prep_preorder);
    }

public static function getFields()
    {

        $settings = wa('shop')->getConfig()->getCheckoutSettings();
        if (!isset($settings['contactinfo'])) {
            $settings = wa('shop')->getConfig()->getCheckoutSettings(true);
        }

        self::fillDefaultCheckoutArray($settings['contactinfo']['fields']);

        $fields_config = ifset($settings['contactinfo']['fields'], array());
        $address_config = ifset($fields_config['address'], array());
        unset($fields_config['address']);
        if (!isset($fields_config['address.billing']) && !isset($fields_config['address.shipping'])) {
            $fields_config['address'] = $address_config;
        }

        return $fields_config;
    }

    public static function findType($fields, $type)
    {

        foreach ($fields as $field) {
            if ($field['type'] == $type) {
                return $field;
            }
        }
        return null;
    }

    /**
     * Гостевой «1 клик» не должен падать, если телефон уже есть у зарегистрированного покупателя.
     * Заказ всё равно создаётся как гостевой, без входа в чужой аккаунт.
     */
    public static function allowGuestCheckoutPhone(waContactForm $form)
    {
        if (wa()->getUser()->isAuth()) {
            return;
        }
        try {
            $ref = new ReflectionProperty('waContactForm', 'errors');
            $ref->setAccessible(true);
            $errors = $ref->getValue($form);
        } catch (Exception $e) {
            return;
        }
        if (!is_array($errors) || empty($errors['phone'])) {
            return;
        }
        $kept = array();
        foreach ((array) $errors['phone'] as $msg) {
            if (is_array($msg)) {
                $msg = implode(' ', $msg);
            }
            $msg = (string) $msg;
            if ($msg === '') {
                continue;
            }
            if (stripos($msg, 'зарегистрирован') !== false || stripos($msg, 'already registered') !== false) {
                continue;
            }
            $kept[] = $msg;
        }
        if ($kept) {
            $errors['phone'] = $kept;
        } else {
            unset($errors['phone']);
        }
        $ref->setValue($form, $errors);
    }

    private static function fillDefaultCheckoutArray(&$array){
        if ($array == array('firstname' => array(), 'lastname' => array(), 'phone' => array(), 'email' => array(), 'address.shipping' => array())) {
            $array = array (
                'firstname' =>
                array (
                  'localized_names' => _wp('Firstname'),
                  'required' => '',
                ),
                'lastname' =>
                array (
                  'localized_names' => _wp('Lastname'), //'Фамилия',
                  'required' => '',
                ),
                'phone' =>
                array (
                  'localized_names' => _wp('Phone'),//'Телефон',
                  'required' => '',
                ),
                'email' =>
                array (
                  'localized_names' => _wp('Email'),
                  'required' => '',
                ),
                'address' =>
                array (
                  'localized_names' => _wp('Address'), //'Адрес',
                  'fields' =>
                  array (
                    'street' =>
                    array (
                      'localized_names' => _wp('Street, house, flat'), //'Улица, дом, квартира',
                      'required' => '',
                    ),
                    'city' =>
                    array (
                      'localized_names' => _wp('City'),//'Город',
                      'required' => '',
                    ),
                    'region' =>
                    array (
                      'localized_names' => _wp('Region'),//'Регион',
                      'required' => '',
                    ),
                    'zip' =>
                    array (
                      'localized_names' => _wp('Zip'),//'Индекс',
                      'required' => '',
                    ),
                    'country' =>
                    array (
                      'localized_names' => _wp('Country'),//'Страна',
                      'required' => '',
                    ),
                  ),
                ),
                'address.shipping' =>
                array (
                  'localized_names' => _wp('Address'),//'Адрес',
                  'fields' =>
                  array (
                    'street' =>
                    array (
                      'localized_names' => _wp('Street, house, flat'), //'Улица, дом, квартира',
                      'required' => '',
                    ),
                    'city' =>
                    array (
                      'localized_names' => _wp('City'),//'Город',
                      'required' => '',
                    ),
                    'region' =>
                    array (
                      'localized_names' => _wp('Region'),//'Регион',
                      'required' => '',
                    ),
                    'zip' =>
                    array (
                      'localized_names' => _wp('Zip'),//'Индекс',
                      'required' => '',
                    ),
                    'country' =>
                    array (
                      'localized_names' => _wp('Country'),//'Страна',
                      'required' => '',
                    ),
                  ),
                ),
              );
        }
    }

    public static function getTypes($array)
    {
        self::fillDefaultCheckoutArray($array);
        foreach ($array as $key => $value) {
                if (isset($value['fields'])) {
                        $types = array_merge($types, self::getTypes($value['fields']));
                } else {
                        $types[$key] = $value['localized_names'];
                }
        }
        return $types;
    }

    public static function getOrderForNotification($order_id) {
        $order_model = new shopOrderModel();
        $order = $order_model->getById($order_id);
        $params_model = new shopOrderParamsModel();
        $order['params'] = $params_model->get($order_id);
        $order_items_model = new shopOrderItemsModel;
        $order['items'] = $order_items_model->getItems($order_id);
        return $order;
    }

    public static function getNormalizeFields($fields, &$fields_config = null)
    {

        $fields_config = $fields_config ? $fields_config : self::getFields();

        foreach ($fields_config as $type => &$field) {
            if (isset($field['fields'])) {
                $field['fields'] = self::getNormalizeFields($fields, $field['fields']);
                if (empty($field['fields'])) {
                    unset($fields_config[$type]);
                }
            } else {
                $f = shopStorequickorderPlugin::findType($fields, $type);
                if ($f) {
                    $field['required'] = $f['required'];
                    $field['localized_names'] = $f['name'];
                } else {
                    unset($fields_config[$type]);
                }
            }
        }
        unset($field);

        return $fields_config;
    }

    public static function getParamsForYaAndGa($order_id){
        /* TODO: 1.7 */
        return '';
        $order_model = new shopOrderModel();
        $currency_model = new shopCurrencyModel();
        $order = $order_model->getById($order_id);
        $currency = $currency_model->getById($order['currency']);
        $order_items_model = new shopOrderItemsModel();
        $items = $order_items_model->getByField('order_id', $order_id, true);

        $html = '<script type="text/javascript">
			$(document).ready(function(){
					var yaParams_'.$order['id'].' = {
						order_id: "'.$order['id'].'",
						order_price: '.$order['total'].',
						currency: "'.($order['currency'] == 'RUB' ? 'RUR' : $order['currency']).'",
						exchange_rate: '.$currency['rate'].',
						goods:[';
        foreach ($items as $item)
            $html .= '{id: '.$item['product_id'].', name: "'.$item['name'].'", price: '.$item['price'].', quantity: '.$item['quantity'].'},';
        $html .= ']
					};

					//console.log(yaParams_'.$order['id'].');
					//metrikaReach("metrikaOrder", yaParams_'.$order['id'].');
			});
					</script>';

        return $html;
    }


}