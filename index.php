<?php

/**
 * Front Controller - Tek Giriş Noktası
 * 
 * Tüm istekler bu dosya üzerinden yönlendirilir.
 * Config yüklenir, core sınıflar dahil edilir ve App (Router) başlatılır.
 */

// Config yükle
require_once 'config/config.php';

// Core sınıfları yükle
require_once 'core/Model.php';
require_once 'core/Controller.php';
require_once 'core/App.php';

// Uygulamayı başlat (Router devreye girer)
$app = new App();
