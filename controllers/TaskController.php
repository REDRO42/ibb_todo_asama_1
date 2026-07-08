<?php

/**
 * TaskController - Görev Controller'ı
 * 
 * Görev listeleme, ekleme ve durum güncelleme işlemlerini yönetir.
 */
class TaskController extends Controller
{
    private $taskModel;

    /**
     * Durum anahtar eşleştirmesi
     * URL'lerde Türkçe karakter sorunu yaşanmaması için ASCII anahtarlar kullanılır
     */
    private $statusMap = [
        'yapilacak'  => 'Yapılacak',
        'yapilmis'   => 'Yapılmış',
        'ertelenmis' => 'Ertelenmiş',
        'taslak'     => 'Taslak'
    ];

    public function __construct()
    {
        $this->taskModel = $this->model('Task');
    }

    /**
     * Varsayılan action — yapılacaklar sayfasına yönlendir
     */
    public function index()
    {
        $this->yapilacaklar();
    }

    /**
     * Yapılacak görevleri listele
     */
    public function yapilacaklar()
    {
        $tasks = $this->taskModel->getByStatus('Yapılacak');
        $count = count($tasks);

        $this->view('tasks/yapilacaklar', [
            'tasks' => $tasks,
            'count' => $count
        ]);
    }

    /**
     * Yapılmış görevleri listele
     */
    public function yapilmislar()
    {
        $tasks = $this->taskModel->getByStatus('Yapılmış');
        $count = count($tasks);

        $this->view('tasks/yapilmislar', [
            'tasks' => $tasks,
            'count' => $count
        ]);
    }

    /**
     * Ertelenen görevleri listele
     */
    public function ertelenenler()
    {
        $tasks = $this->taskModel->getByStatus('Ertelenmiş');
        $count = count($tasks);

        $this->view('tasks/ertelenenler', [
            'tasks' => $tasks,
            'count' => $count
        ]);
    }

    /**
     * Taslak görevleri listele
     */
    public function taslaklar()
    {
        $tasks = $this->taskModel->getByStatus('Taslak');
        $count = count($tasks);

        $this->view('tasks/taslaklar', [
            'tasks' => $tasks,
            'count' => $count
        ]);
    }

    /**
     * Yeni görev ekleme formu
     */
    public function ekle()
    {
        $this->view('tasks/ekle');
    }

    /**
     * POST: Yeni görev kaydet
     */
    public function kaydet()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('task/ekle');
            return;
        }

        // Form verilerini al ve temizle
        $baslik = trim(htmlspecialchars($_POST['baslik'] ?? ''));
        $aciklama = trim(htmlspecialchars($_POST['aciklama'] ?? ''));
        $tarih = trim($_POST['tarih'] ?? '');
        $durum = $_POST['durum'] ?? 'yapilacak';

        // Validasyon
        if (empty($baslik) || empty($tarih)) {
            $this->view('tasks/ekle', [
                'error' => 'Başlık ve tarih alanları zorunludur.',
                'baslik' => $baslik,
                'aciklama' => $aciklama,
                'tarih' => $tarih,
                'durum' => $durum
            ]);
            return;
        }

        // Durum anahtarını gerçek durum adına çevir
        $durumAdi = isset($this->statusMap[$durum]) ? $this->statusMap[$durum] : 'Yapılacak';

        // Görevi ekle
        $this->taskModel->add([
            'baslik' => $baslik,
            'aciklama' => $aciklama,
            'tarih' => $tarih,
            'durum' => $durumAdi
        ]);

        // Duruma göre ilgili listeye yönlendir
        $redirectMap = [
            'yapilacak'  => 'task/yapilacaklar',
            'yapilmis'   => 'task/yapilmislar',
            'ertelenmis' => 'task/ertelenenler',
            'taslak'     => 'task/taslaklar'
        ];

        $redirectUrl = isset($redirectMap[$durum]) ? $redirectMap[$durum] : 'task/yapilacaklar';
        $this->redirect($redirectUrl);
    }

    /**
     * Görev durumunu güncelle
     * URL: ?url=task/durumGuncelle/{id}/{statusKey}
     * 
     * @param int    $id        Görev ID
     * @param string $statusKey Durum anahtarı (yapilacak, yapilmis, ertelenmis, taslak)
     */
    public function durumGuncelle($id = null, $statusKey = null)
    {
        if ($id === null || $statusKey === null) {
            $this->redirect('home');
            return;
        }

        // Durum anahtarını gerçek durum adına çevir
        if (!isset($this->statusMap[$statusKey])) {
            $this->redirect('home');
            return;
        }

        $newStatus = $this->statusMap[$statusKey];
        $this->taskModel->updateStatus($id, $newStatus);

        // Güncellenen durumun listesine yönlendir
        $redirectMap = [
            'yapilacak'  => 'task/yapilacaklar',
            'yapilmis'   => 'task/yapilmislar',
            'ertelenmis' => 'task/ertelenenler',
            'taslak'     => 'task/taslaklar'
        ];

        $this->redirect($redirectMap[$statusKey]);
    }
}
