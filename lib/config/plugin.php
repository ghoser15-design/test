<?php

return array(
	'name' => _wp('Buy one click'),
	'description' => _wp('Increases sales conversion online store'),
	'vendor' => '851416',
	'version'=>'1.6.4.1',
    'img'=>'img/icon.png',
	'shop_settings' => true,
	'frontend' => true,
	'handlers' => array(
        'frontend_head' => 'frontendHead',
        'frontend_product' => 'frontendProduct',
		'frontend_cart' => 'frontendCart',
        'backend_order' => 'backendOrder',
        'backend_product' => 'backendProduct', // TODO 1.7
        'product_save' => 'productSave' // TODO 1.7
	)
);