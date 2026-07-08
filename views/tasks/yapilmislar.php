<!-- Sayfa Üst Bilgi -->
<div class="text-muted small mb-3">
    <i class="bi bi-check2"></i> SAYFA 4: YAPILMIŞLAR LİSTESİ (DURUM: YAPILMIŞ)
</div>

<!-- Başlık -->
<h4 class="mb-3"><i class="bi bi-check2"></i> Tamamlanan Görevler (<?php echo $count; ?>)</h4>

<!-- Tablo -->
<div class="welcome-card p-0">
    <table class="table table-hover mb-0">
        <thead class="table-light">
            <tr>
                <th>#</th>
                <th>Başlık</th>
                <th>Tarih</th>
                <th>Durum</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($tasks)): ?>
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">Tamamlanan görev bulunmuyor.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($tasks as $task): ?>
                <tr>
                    <td><?php echo $task['id']; ?></td>
                    <td>
                        <strong><?php echo htmlspecialchars($task['baslik']); ?></strong>
                        <?php if (!empty($task['aciklama'])): ?>
                            <div class="small text-muted mt-1"><?php echo nl2br(htmlspecialchars($task['aciklama'])); ?></div>
                        <?php endif; ?>
                    </td>
                    <td><?php echo $task['tarih']; ?></td>
                    <td><span class="badge-yapilmis">Yapılmış</span></td>
                    <td>
                        <a href="<?php echo BASE_URL; ?>/?url=task/durumGuncelle/<?php echo $task['id']; ?>/yapilacak" class="btn-action btn-action-yapilacak"><i class="bi bi-exclamation-diamond"></i> Yapılacak</a>
                        <a href="<?php echo BASE_URL; ?>/?url=task/durumGuncelle/<?php echo $task['id']; ?>/ertelenmis" class="btn-action btn-action-ertelenmis"><i class="bi bi-skip-forward-fill"></i> Ertelenmiş</a>
                        <a href="<?php echo BASE_URL; ?>/?url=task/durumGuncelle/<?php echo $task['id']; ?>/taslak" class="btn-action btn-action-taslak"><i class="bi bi-file-earmark"></i> Taslak</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Durum Etiketi -->
<div class="text-end mt-3">
    <span class="page-status-badge page-status-badge-yapilmis">Durum: Yapılmış</span>
</div>
