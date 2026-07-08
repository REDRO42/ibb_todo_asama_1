<?php

/**
 * Controller - Base Controller Sınıfı
 * 
 * Tüm controller'ların extend edeceği temel sınıf.
 * View yükleme ve layout entegrasyonu sağlar.
 */
class Controller
{
    /**
     * View dosyasını yükle ve render et
     * 
     * @param string $view   View dosya yolu (örn: 'home/index', 'tasks/yapilacaklar')
     * @param array  $data   View'a aktarılacak veriler
     */
    protected function view($view, $data = [])
    {
        $viewFile = APPROOT . '/views/' . $view . '.php';

        if (file_exists($viewFile)) {
            // $data array'ini extract ederek view içinde değişken olarak kullan
            extract($data);

            // Layout: Header
            require_once APPROOT . '/views/layouts/header.php';

            // Sayfa içeriği
            require $viewFile;

            // Layout: Footer
            require_once APPROOT . '/views/layouts/footer.php';
        } else {
            die('View bulunamadı: ' . $view);
        }
    }

    /**
     * Model yükle
     * 
     * @param string $model Model sınıf adı (örn: 'Task')
     * @return object Model örneği
     */
    protected function model($model)
    {
        $modelFile = APPROOT . '/models/' . $model . '.php';

        if (file_exists($modelFile)) {
            require_once $modelFile;
            return new $model();
        } else {
            die('Model bulunamadı: ' . $model);
        }
    }

    /**
     * Başka bir URL'ye yönlendir
     * 
     * @param string $url Yönlendirilecek URL (örn: 'task/yapilacaklar')
     */
    protected function redirect($url)
    {
        header('Location: ' . BASE_URL . '/?url=' . $url);
        exit;
    }
}
