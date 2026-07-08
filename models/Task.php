<?php

/**
 * Task - Görev Modeli
 * 
 * Görev verilerini yönetir.
 * Veriler session'da tutulur. İlk yüklemede varsayılan veriler session'a yazılır.
 * İleride veritabanına geçiş için bu sınıfın metodları güncellenir,
 * controller ve view'lar değişmez (MVC'nin gücü).
 */
class Task extends Model
{
    /**
     * Varsayılan görev verileri
     * Session boşsa bu veriler yüklenir
     */
    private $defaultTasks = [
        [
            'id' => 1,
            'baslik' => 'Proje sunumu hazırla',
            'tarih' => '2026-07-10',
            'durum' => 'Yapılacak'
        ],
        [
            'id' => 2,
            'baslik' => 'Müşteri toplantısı',
            'tarih' => '2026-07-12',
            'durum' => 'Yapılacak'
        ],
        [
            'id' => 3,
            'baslik' => 'Bootstrap öğren',
            'tarih' => '2026-07-15',
            'durum' => 'Yapılacak'
        ],
        [
            'id' => 4,
            'baslik' => 'Raporu tamamla',
            'tarih' => '2026-07-05',
            'durum' => 'Yapılmış'
        ],
        [
            'id' => 5,
            'baslik' => 'Sunum yap',
            'tarih' => '2026-07-06',
            'durum' => 'Yapılmış'
        ],
        [
            'id' => 6,
            'baslik' => 'Web sitesi güncellemesi',
            'tarih' => '2026-07-20',
            'durum' => 'Ertelenmiş'
        ],
        [
            'id' => 7,
            'baslik' => 'Yeni blog yazısı',
            'tarih' => '2026-07-25',
            'durum' => 'Taslak'
        ],
        [
            'id' => 8,
            'baslik' => 'API dokümantasyonu',
            'tarih' => '2026-07-28',
            'durum' => 'Taslak'
        ]
    ];

    public function __construct()
    {
        // Session'da görev yoksa varsayılan verileri yükle
        if (!isset($_SESSION['tasks'])) {
            $_SESSION['tasks'] = $this->defaultTasks;
        }
    }

    /**
     * Tüm görevleri getir
     * @return array
     */
    public function getAll()
    {
        return $_SESSION['tasks'];
    }

    /**
     * Duruma göre görevleri filtrele
     * @param string $status Durum adı (Yapılacak, Yapılmış, Ertelenmiş, Taslak)
     * @return array
     */
    public function getByStatus($status)
    {
        return array_filter($_SESSION['tasks'], function ($task) use ($status) {
            return $task['durum'] === $status;
        });
    }

    /**
     * Her durumun görev sayısını döner
     * @return array ['Yapılacak' => 3, 'Yapılmış' => 2, ...]
     */
    public function getStatusCounts()
    {
        $counts = [
            'Yapılacak' => 0,
            'Yapılmış' => 0,
            'Ertelenmiş' => 0,
            'Taslak' => 0
        ];

        foreach ($_SESSION['tasks'] as $task) {
            if (isset($counts[$task['durum']])) {
                $counts[$task['durum']]++;
            }
        }

        return $counts;
    }

    /**
     * ID ile tek bir görev getir
     * @param int $id
     * @return array|null
     */
    public function getById($id)
    {
        foreach ($_SESSION['tasks'] as $task) {
            if ($task['id'] == $id) {
                return $task;
            }
        }
        return null;
    }

    /**
     * Yeni görev ekle
     * @param array $data ['baslik' => '...', 'tarih' => '...', 'durum' => '...']
     * @return bool
     */
    public function add($data)
    {
        // Yeni ID: mevcut en yüksek ID + 1
        $maxId = 0;
        foreach ($_SESSION['tasks'] as $task) {
            if ($task['id'] > $maxId) {
                $maxId = $task['id'];
            }
        }

        $newTask = [
            'id' => $maxId + 1,
            'baslik' => $data['baslik'],
            'aciklama' => isset($data['aciklama']) ? $data['aciklama'] : '',
            'tarih' => $data['tarih'],
            'durum' => $data['durum']
        ];

        $_SESSION['tasks'][] = $newTask;
        return true;
    }

    /**
     * Görev durumunu güncelle
     * @param int $id Görev ID
     * @param string $newStatus Yeni durum
     * @return bool
     */
    public function updateStatus($id, $newStatus)
    {
        foreach ($_SESSION['tasks'] as &$task) {
            if ($task['id'] == $id) {
                $task['durum'] = $newStatus;
                return true;
            }
        }
        return false;
    }

    /**
     * Görev sil
     * @param int $id
     * @return bool
     */
    public function delete($id)
    {
        foreach ($_SESSION['tasks'] as $key => $task) {
            if ($task['id'] == $id) {
                unset($_SESSION['tasks'][$key]);
                $_SESSION['tasks'] = array_values($_SESSION['tasks']); // Reindex
                return true;
            }
        }
        return false;
    }
}
