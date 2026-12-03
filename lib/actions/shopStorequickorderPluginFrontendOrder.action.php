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


class shopStorequickorderPluginFrontendOrderAction extends shopFrontendAction
{

    private $cartKey;
    public $settings = array();

    public function display($clear_assign = true)
    {
        return waViewAction::display(false);
    }

    public function execute()
    {

        if (!waRequest::isXMLHttpRequest()) {
            throw new waException("Page not found", 404);
        }

        $app_settings_model = new waAppSettingsModel();
        $this->settings = json_decode($app_settings_model->get(array('shop', 'storequickorder'), 'options'), true);

        $fields_config = shopStorequickorderPlugin::getNormalizeFields($this->settings['fields']);

        $form = waContactForm::loadConfig($fields_config, array(
            'namespace' => 'customer'
        ));
        $captcha_error = false;
        $contact = $this->getContact();
        $order_success = 0;
        $order_fail = 0;
        if ($contact) {
            $error = false;
            if ($form->isValid($contact)) {
                $ok = true;
            } else {
                shopStorequickorderPlugin::allowGuestCheckoutPhone($form);
                $ok = !$form->errors();
            }
            if ($ok) {
                $data = waRequest::post('customer');
                if ($data && is_array($data)) {
                    foreach ($data as $field => $value) {
                        $contact->set($field, $value);
                    }
                    $this->setSessionData('contact', $contact);
                }
                $form->setValue($contact);
            } else {
                $error = true;
            }
            if (waRequest::post('try_order')) {
                if ($this->settings['captcha'] && !wa()->getCaptcha()->isValid()) {
                    $captcha_error = 'Капча введена неверно';
                } else if (!$error) {
                    if ($order_id = $this->createOrder()) {
                        $order_success = 1;
                        $order_fail = 0;
                        /* for new version */
                        $soM = new shopOrderModel();
                        $order_data = $soM->getById($order_id);
                        $this->view->assign('order_id', $order_id);
                        $this->view->assign('order_total', $order_data['total']);
                    } else {
                        $order_success = 0;
                        $order_fail = 1;
                    }
                }
            }

            // Make sure there are no more than one address of each type in the form
            foreach(array('address', 'address.shipping', 'address.billing') as $fld) {
                if (isset($form->values[$fld]) && count($form->values[$fld]) > 1) {
                    $form->values[$fld] = array(reset($form->values[$fld]));
                }
            }
        }
        if (waRequest::post('product_data')) {
            $buy_data = waRequest::post();
            unset($buy_data['product_data']);
            $product_id = !empty($buy_data['product_id']) ? $buy_data['product_id'] : 0;
            $product = new shopProduct($product_id);
            $buy_data = serialize($buy_data);
        } else {
            $buy_data = waRequest::post('buy_data');
            $unserialise_buy_data = is_string($buy_data) ? @unserialize($buy_data) : false;
            if (!is_array($unserialise_buy_data)) {
                $unserialise_buy_data = array();
            }
            $product = new shopProduct(!empty($unserialise_buy_data['product_id']) ? $unserialise_buy_data['product_id'] : 0);
        }


        $is_preorder = 0;
        $preorder = waRequest::post('is_preorder', 0, 'int');
        if ($preorder == 1) {
            $is_preorder = 1;
        }

//        $product = new shopProduct($buy_data['product_id']);

        $this->view->assign('product_name', $product->name);
        $this->view->assign('product_image_id', $product->image_id);
        $this->view->assign('product_images', $product->getImages());
        $this->view->assign('product', $product);

        $this->view->assign('is_preorder', $is_preorder);

        $this->view->assign('order_success', $order_success);
        $this->view->assign('order_fail', $order_fail);
        $this->view->assign('buy_data', $buy_data);
        $this->view->assign('comment', waRequest::post('comment', ''));
        $this->view->assign('settings', $this->settings);
        $this->view->assign('captcha_error', $captcha_error);
        $this->view->assign('contact_form', $form);
        $this->view->assign('wa', wa());

    }

    protected function addItem($data)
    {

        $code = waRequest::cookie('shop_cart');
        $this->cartKey = $code;
        $code = md5(uniqid(time(), true));

        if ($this->settings['include_cart'] == '1') {
            // header for IE
            wa()->getResponse()->addHeader('P3P', 'CP="NOI ADM DEV COM NAV OUR STP"');
            // set cart cookie
            wa()->getResponse()->setCookie('shop_cart', $code, time() + 30 * 86400, null, '', false, true);
        }


        $_POST = $data;


        //if (!empty($settings['always_show_active_button'])) {
        $CartAddController = new shopStorequickorderCartAddEmul();
        $CartAddController->execute();

        /*$CartAddController = new shopFrontendCartAddController();
        $CartAddController->execute();*/

    }

    protected function createOrder()
    {

        $checkout_data = array(
            'contact' => $this->getContact(),
            'params' => array('plugin_storequickorder' => true)
        );

        if (waRequest::post('comment')) {
            $checkout_data['comment'] = waRequest::post('comment');
        }

        $data = waRequest::post('buy_data');
        $data = unserialize($data);
        $this->addItem($data);

        $this->getStorage()->set('shop/checkout', $checkout_data);


        $checkoutController = new shopStorequickorderCheckoutEmul();
        $checkoutController->order();

        if ($this->settings['include_cart'] == '1') {
            wa()->getResponse()->addHeader('P3P', 'CP="NOI ADM DEV COM NAV OUR STP"');
            wa()->getResponse()->setCookie('shop_cart', $this->cartKey, time() + 30 * 86400, null, '', false, true);
        }
        return wa()->getStorage()->get('shop/order_id');
    }

    protected function getContact()
    {

        if (wa()->getUser()->isAuth()) {
            $contact = wa()->getUser();
        } else {
            $contact = $this->getSessionData('contact');
        }
        if ($contact) {
            if (!$contact->get('address.shipping') && $addresses = $contact->get('address')) {
                $contact->set('address.shipping', $addresses[0]);
            }
        }
        return $contact ? $contact : new waContact();
    }

    protected function getSessionData($key, $default = null)
    {
        $data = wa()->getStorage()->get('shop/storequickorder');
        return isset($data[$key]) ? $data[$key] : $default;
    }

    protected function setSessionData($key, $value)
    {
        $data = wa()->getStorage()->get('shop/storequickorder', array());
        if ($value === null) {
            if (isset($data[$key])) {
                unset($data[$key]);
            }
        } else {
            $data[$key] = $value;
        }
        wa()->getStorage()->set('shop/storequickorder', $data);
    }
}