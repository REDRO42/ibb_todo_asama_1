<?php

/**
 * App - Router Sınıfı
 * 
 * URL'yi parse ederek ilgili Controller ve Action'ı çağırır.
 * URL formatı: ?url=controller/action/param1/param2
 * 
 * Varsayılan: HomeController::index()
 */
class App
{
    protected $controller = 'HomeController';
    protected $method = 'index';
    protected $params = [];

    public function __construct()
    {
        $url = $this->parseUrl();

        // 1. Controller belirleme
        if (isset($url[0]) && !empty($url[0])) {
            $controllerName = ucfirst(strtolower($url[0])) . 'Controller';
            $controllerFile = APPROOT . '/controllers/' . $controllerName . '.php';

            if (file_exists($controllerFile)) {
                $this->controller = $controllerName;
                unset($url[0]);
            }
        }

        // Controller dosyasını yükle ve örneğini oluştur
        require_once APPROOT . '/controllers/' . $this->controller . '.php';
        $this->controller = new $this->controller;

        // 2. Action (metod) belirleme
        if (isset($url[1]) && !empty($url[1])) {
            if (method_exists($this->controller, $url[1])) {
                $this->method = $url[1];
                unset($url[1]);
            }
        }

        // 3. Kalan URL parçaları parametre olarak
        $this->params = $url ? array_values($url) : [];

        // Controller'ın action metodunu çağır
        call_user_func_array([$this->controller, $this->method], $this->params);
    }

    /**
     * URL'yi parse et
     * ?url=controller/action/param şeklindeki URL'yi array'e çevirir
     */
    protected function parseUrl()
    {
        if (isset($_GET['url'])) {
            return explode('/', filter_var(rtrim($_GET['url'], '/'), FILTER_SANITIZE_URL));
        }

        return [];
    }
}
