<?php

/**
 * HomeController - Ana Sayfa Controller'ı
 * 
 * Ana sayfayı render eder.
 * Task modelinden durum sayılarını çekerek view'a aktarır.
 */
class HomeController extends Controller
{
    private $taskModel;

    public function __construct()
    {
        $this->taskModel = $this->model('Task');
    }

    /**
     * Ana sayfa
     * Durum sayılarını Task modelinden çekip view'a gönderir
     */
    public function index()
    {
        $counts = $this->taskModel->getStatusCounts();

        $this->view('home/index', [
            'counts' => $counts
        ]);
    }
}
