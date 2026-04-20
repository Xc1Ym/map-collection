<?php

require_once __DIR__ . '/../app/core/Config.php';
require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../app/core/Auth.php';
require_once __DIR__ . '/../app/core/Router.php';
require_once __DIR__ . '/../app/core/AmapService.php';

// 加载配置
Config::load();

// 启动会话
session_start();

// 初始化路由
$router = new Router();

// 定义路由
$router->addRoute('GET', '/', function() {
    require_once __DIR__ . '/../app/controllers/MapController.php';
    $controller = new MapController();
    $controller->index();
});

$router->addRoute('GET', '/login', function() {
    require_once __DIR__ . '/../app/controllers/AuthController.php';
    $controller = new AuthController();
    $controller->showLogin();
});

$router->addRoute('POST', '/login', function() {
    require_once __DIR__ . '/../app/controllers/AuthController.php';
    $controller = new AuthController();
    $controller->login();
});

$router->addRoute('GET', '/logout', function() {
    require_once __DIR__ . '/../app/controllers/AuthController.php';
    $controller = new AuthController();
    $controller->logout();
});

$router->addRoute('GET', '/admin', function() {
    require_once __DIR__ . '/../app/controllers/AdminController.php';
    $controller = new AdminController();
    $controller->index();
});

$router->addRoute('POST', '/admin/add', function() {
    require_once __DIR__ . '/../app/controllers/AdminController.php';
    $controller = new AdminController();
    $controller->addBusiness();
});

$router->addRoute('POST', '/admin/delete', function() {
    require_once __DIR__ . '/../app/controllers/AdminController.php';
    $controller = new AdminController();
    $controller->deleteBusiness();
});

$router->addRoute('GET', '/admin/search', function() {
    require_once __DIR__ . '/../app/controllers/AdminController.php';
    $controller = new AdminController();
    $controller->searchPlace();
});

$router->addRoute('POST', '/admin/tag/add', function() {
    require_once __DIR__ . '/../app/controllers/AdminController.php';
    $controller = new AdminController();
    $controller->addTag();
});

$router->addRoute('POST', '/admin/tag/delete', function() {
    require_once __DIR__ . '/../app/controllers/AdminController.php';
    $controller = new AdminController();
    $controller->deleteTag();
});

$router->addRoute('GET', '/admin/business', function() {
    require_once __DIR__ . '/../app/controllers/AdminController.php';
    $controller = new AdminController();
    $controller->getBusiness();
});

$router->addRoute('POST', '/admin/update', function() {
    require_once __DIR__ . '/../app/controllers/AdminController.php';
    $controller = new AdminController();
    $controller->updateBusiness();
});

// API 路由
$router->addRoute('GET', '/api/businesses', function() {
    require_once __DIR__ . '/../app/controllers/ApiController.php';
    $controller = new ApiController();
    $controller->getBusinesses();
});

$router->addRoute('GET', '/api/map/config', function() {
    require_once __DIR__ . '/../app/controllers/ApiController.php';
    $controller = new ApiController();
    $controller->getMapConfig();
});

$router->addRoute('GET', '/api/static-map', function() {
    require_once __DIR__ . '/../app/controllers/ApiController.php';
    $controller = new ApiController();
    $controller->getStaticMap();
});

$router->addRoute('GET', '/api/geocode', function() {
    require_once __DIR__ . '/../app/controllers/ApiController.php';
    $controller = new ApiController();
    $controller->geocode();
});

// 分发请求
$router->dispatch();