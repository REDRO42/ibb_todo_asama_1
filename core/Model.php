<?php

/**
 * Model - Base Model Sınıfı
 * 
 * Tüm modellerin extend edeceği temel sınıf.
 * Şu an veritabanı bağlantısı yok, ileride buraya PDO bağlantısı eklenebilir.
 */
class Model
{
    // İleride veritabanı bağlantısı için:
    // protected $db;
    //
    // public function __construct()
    // {
    //     $this->db = new PDO('mysql:host=localhost;dbname=todoapp', 'root', '');
    // }
}
