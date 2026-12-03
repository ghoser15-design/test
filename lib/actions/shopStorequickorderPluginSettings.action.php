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

class shopStorequickorderPluginSettingsAction extends waViewAction
{

	public function execute()
	{

                $types = shopStorequickorderPlugin::getTypes(shopStorequickorderPlugin::getFields());

                $app_settings_model = new waAppSettingsModel();
                $settings = json_decode($app_settings_model->get(array('shop', 'storequickorder'), 'options'), true);           
                if (isset($settings['fields']) && is_array($settings['fields']))
                        foreach ($settings['fields'] as $key => $field) {
                                if (!in_array($field['type'], array_keys($types))) {
                                        unset($settings['fields'][$key]);
                                }
                        }
                        
                $this->view->assign('types', $types);
                $this->view->assign('settings', $settings);

	}
}