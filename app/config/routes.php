<?php
/** @var Router $router */

// ---------- Front office ----------
$router->get('/',                 'HomeController@index');
$router->get('/shop',             'ShopController@index');
$router->get('/product/{id}',     'ShopController@show');
$router->get('/cart',             'CartController@index');

$router->get('/login',            'AuthController@loginForm');
$router->post('/login',           'AuthController@login');
$router->get('/register',         'AuthController@registerForm');
$router->post('/register',        'AuthController@register');
$router->post('/logout',          'AuthController@logout');

$router->get('/checkout',         'OrderController@checkout');
$router->post('/checkout',        'OrderController@place');
$router->get('/orders',           'OrderController@mine');
$router->get('/orders/{id}',      'OrderController@show');

// ---------- API REST (JSON) ----------
$router->get('/api/products',         'ApiController@products');
$router->get('/api/products/{id}',    'ApiController@product');
$router->get('/api/cart',             'ApiController@cart');
$router->post('/api/cart/items',      'ApiController@cartAdd');
$router->put('/api/cart/items/{id}',  'ApiController@cartUpdate');
$router->delete('/api/cart/items/{id}', 'ApiController@cartRemove');

// ---------- Back office ----------
$router->get('/admin',                    'AdminDashboardController@index');
$router->get('/admin/login',              'AdminAuthController@form');
$router->post('/admin/login',             'AdminAuthController@login');
$router->post('/admin/logout',            'AdminAuthController@logout');

$router->get('/admin/products',                'AdminProductController@index');
$router->get('/admin/products/new',            'AdminProductController@create');
$router->post('/admin/products',               'AdminProductController@store');
$router->get('/admin/products/{id}/edit',      'AdminProductController@edit');
$router->post('/admin/products/{id}',          'AdminProductController@update');
$router->post('/admin/products/{id}/delete',   'AdminProductController@destroy');

$router->get('/admin/categories',              'AdminCategoryController@index');
$router->get('/admin/categories/new',          'AdminCategoryController@create');
$router->post('/admin/categories',             'AdminCategoryController@store');
$router->get('/admin/categories/{id}/edit',    'AdminCategoryController@edit');
$router->post('/admin/categories/{id}',        'AdminCategoryController@update');
$router->post('/admin/categories/{id}/delete', 'AdminCategoryController@destroy');

$router->get('/admin/orders',                  'AdminOrderController@index');
$router->get('/admin/orders/{id}',             'AdminOrderController@show');
$router->post('/admin/orders/{id}/validate',   'AdminOrderController@validate');
$router->post('/admin/orders/{id}/deliver',    'AdminOrderController@deliver');
$router->post('/admin/orders/{id}/cancel',     'AdminOrderController@cancel');
