<?php

// Oturum başlat
session_start();

// Uygulama kök dizini
define('APPROOT', dirname(__DIR__));

// Base URL - projenin çalıştığı URL
// Eğer localhost'ta çalıştırıyorsanız, aşağıdaki satırı ortamınıza göre güncelleyin
// Örnek: http://localhost:8000 veya http://localhost/todolistphp
define('BASE_URL', 'http://localhost:8000');

// Uygulama adı
define('APP_NAME', 'TodoApp');
