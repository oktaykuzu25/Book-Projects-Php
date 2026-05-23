<?php require VIEWS_PATH . '/layout/header.php'; ?>

<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-semibold text-slate-900">Dashboard</h1>
        <p class="text-slate-500 text-sm mt-1">Genel bakış ve özet bilgiler</p>
    </div>
    <a href="<?= e(url('/book_form.php')) ?>"
       class="hidden sm:inline-flex items-center gap-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium rounded-lg px-4 py-2.5 transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
        Yeni Kitap
    </a>
</div>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5 flex items-center gap-4">
        <div class="w-12 h-12 rounded-lg bg-brand-100 text-brand-700 flex items-center justify-center text-2xl">📖</div>
        <div>
            <div class="text-3xl font-bold text-slate-900"><?= $totalBooks ?></div>
            <div class="text-sm text-slate-500">Toplam Kitap</div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5 flex items-center gap-4">
        <div class="w-12 h-12 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center text-2xl">🏷️</div>
        <div>
            <div class="text-3xl font-bold text-slate-900"><?= $totalCategories ?></div>
            <div class="text-sm text-slate-500">Toplam Kategori</div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5 flex items-center gap-4">
        <div class="w-12 h-12 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center text-2xl">📦</div>
        <div>
            <div class="text-3xl font-bold text-slate-900"><?= number_format($totalStock, 0, ',', '.') ?></div>
            <div class="text-sm text-slate-500">Toplam Stok</div>
        </div>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="flex items-center justify-between px-5 py-4 border-b border-slate-200">
        <h2 class="font-semibold text-slate-800">Son Eklenen Kitaplar</h2>
        <a href="<?= e(url('/books.php')) ?>" class="text-sm text-brand-600 hover:text-brand-700 font-medium">Tümünü gör →</a>
    </div>

    <?php if (empty($recentBooks)): ?>
        <div class="px-5 py-10 text-center text-slate-400">
            Henüz kitap eklenmemiş.
            <a href="<?= e(url('/book_form.php')) ?>" class="text-brand-600 hover:underline">İlk kitabı ekleyin.</a>
        </div>
    <?php else: ?>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-slate-500 text-left">
                    <tr>
                        <th class="px-5 py-3 font-medium">Başlık</th>
                        <th class="px-5 py-3 font-medium">Yazar</th>
                        <th class="px-5 py-3 font-medium">Kategori</th>
                        <th class="px-5 py-3 font-medium">Eklenme</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php foreach ($recentBooks as $b): ?>
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-3 font-medium text-slate-800">
                                <a href="<?= e(url('/book_form.php?id=' . (int) $b['id'])) ?>" class="hover:text-brand-600"><?= e($b['title']) ?></a>
                            </td>
                            <td class="px-5 py-3 text-slate-600"><?= e($b['author']) ?></td>
                            <td class="px-5 py-3">
                                <?php if ($b['category_name']): ?>
                                    <span class="inline-block bg-slate-100 text-slate-600 text-xs rounded-full px-2.5 py-1"><?= e($b['category_name']) ?></span>
                                <?php else: ?>
                                    <span class="text-slate-400 text-xs italic">Kategorisiz</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-5 py-3 text-slate-500"><?= e(date('d.m.Y', strtotime($b['created_at']))) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require VIEWS_PATH . '/layout/footer.php'; ?>
