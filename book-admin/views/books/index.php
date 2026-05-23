<?php require VIEWS_PATH . '/layout/header.php'; ?>

<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
    <div>
        <h1 class="text-2xl font-semibold text-slate-900">Kitap Yönetimi</h1>
        <p class="text-slate-500 text-sm mt-1"><?= (int) $totalRows ?> kitap bulundu</p>
    </div>
    <a href="<?= e(url('/book_form.php')) ?>"
       class="inline-flex items-center gap-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium rounded-lg px-4 py-2.5 transition self-start">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
        Yeni Kitap
    </a>
</div>

<form method="get" action="<?= e(url('/books.php')) ?>"
      class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 mb-6 flex flex-col sm:flex-row gap-3">
    <div class="flex-1 relative">
        <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/></svg>
        <input type="text" name="q" value="<?= e($q) ?>" placeholder="Başlık veya yazara göre ara…"
               class="w-full rounded-lg border border-slate-300 pl-9 pr-3 py-2 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/30 outline-none">
    </div>
    <div class="sm:w-56">
        <select name="category_id"
                class="w-full rounded-lg border border-slate-300 px-3 py-2 bg-white focus:border-brand-500 focus:ring-2 focus:ring-brand-500/30 outline-none">
            <option value="">Tüm kategoriler</option>
            <?php foreach ($allCategories as $c): ?>
                <option value="<?= (int) $c['id'] ?>" <?= $categoryId === (int) $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="flex gap-2">
        <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white text-sm font-medium rounded-lg px-4 py-2 transition">Ara</button>
        <?php if ($q !== '' || $categoryId > 0): ?>
            <a href="<?= e(url('/books.php')) ?>" class="text-sm text-slate-600 hover:text-slate-900 px-3 py-2">Temizle</a>
        <?php endif; ?>
    </div>
</form>

<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
    <?php if (empty($books)): ?>
        <div class="px-5 py-12 text-center text-slate-400">
            <?php if ($q !== '' || $categoryId > 0): ?>
                Aramanıza uygun kitap bulunamadı.
            <?php else: ?>
                Henüz kitap eklenmemiş. <a href="<?= e(url('/book_form.php')) ?>" class="text-brand-600 hover:underline">İlk kitabı ekleyin.</a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-slate-500 text-left">
                    <tr>
                        <th class="px-4 py-3 font-medium w-16">Kapak</th>
                        <th class="px-4 py-3 font-medium"><?= sort_link('title', 'Kitap', $sort, $dir) ?></th>
                        <th class="px-4 py-3 font-medium">Kategori</th>
                        <th class="px-4 py-3 font-medium text-right"><?= sort_link('price', 'Fiyat', $sort, $dir) ?></th>
                        <th class="px-4 py-3 font-medium text-center"><?= sort_link('stock', 'Stok', $sort, $dir) ?></th>
                        <th class="px-4 py-3 font-medium text-right">İşlemler</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php foreach ($books as $b): ?>
                        <?php $cover = $b['cover_image'] ? url('/uploads/' . rawurlencode($b['cover_image'])) : url('/assets/placeholder.svg'); ?>
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3">
                                <img src="<?= e($cover) ?>" alt="Kapak" class="w-10 h-14 object-cover rounded border border-slate-200 bg-slate-100">
                            </td>
                            <td class="px-4 py-3">
                                <a href="<?= e(url('/book_form.php?id=' . (int) $b['id'])) ?>" class="font-medium text-slate-800 hover:text-brand-600"><?= e($b['title']) ?></a>
                                <div class="text-xs text-slate-400 mt-0.5">
                                    <?= e($b['author']) ?><?php if ($b['isbn']): ?> · ISBN: <?= e($b['isbn']) ?><?php endif; ?>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <?php if ($b['category_name']): ?>
                                    <span class="inline-block bg-slate-100 text-slate-600 text-xs rounded-full px-2.5 py-1"><?= e($b['category_name']) ?></span>
                                <?php else: ?>
                                    <span class="text-slate-400 text-xs italic">Kategorisiz</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-3 text-right text-slate-700 whitespace-nowrap"><?= number_format((float) $b['price'], 2, ',', '.') ?> ₺</td>
                            <td class="px-4 py-3 text-center">
                                <?php $stock = (int) $b['stock']; ?>
                                <span class="inline-block text-xs rounded-full px-2.5 py-1 <?= $stock > 0 ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' ?>"><?= $stock ?></span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="<?= e(url('/book_form.php?id=' . (int) $b['id'])) ?>"
                                       title="Düzenle"
                                       class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-slate-500 hover:bg-brand-50 hover:text-brand-600 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg>
                                    </a>
                                    <form method="post" action="<?= e(url('/book_delete.php')) ?>"
                                          data-confirm="«<?= e($b['title']) ?>» kitabını silmek istediğinize emin misiniz?" class="inline">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="id" value="<?= (int) $b['id'] ?>">
                                        <button type="submit" title="Sil"
                                                class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-slate-500 hover:bg-rose-50 hover:text-rose-600 transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php if ($totalPages > 1): ?>
            <div class="flex items-center justify-between px-5 py-4 border-t border-slate-200 text-sm">
                <span class="text-slate-500">Sayfa <?= $page ?> / <?= $totalPages ?></span>
                <div class="flex items-center gap-1">
                    <?php $prevDisabled = $page <= 1; $nextDisabled = $page >= $totalPages; ?>
                    <a href="<?= e(url('/books.php?' . query_string(['page' => max(1, $page - 1)]))) ?>"
                       class="px-3 py-1.5 rounded-md border <?= $prevDisabled ? 'border-slate-200 text-slate-300 pointer-events-none' : 'border-slate-300 text-slate-700 hover:bg-slate-100' ?>">← Önceki</a>
                    <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                        <a href="<?= e(url('/books.php?' . query_string(['page' => $p]))) ?>"
                           class="px-3 py-1.5 rounded-md border <?= $p === $page ? 'bg-brand-600 border-brand-600 text-white' : 'border-slate-300 text-slate-700 hover:bg-slate-100' ?>"><?= $p ?></a>
                    <?php endfor; ?>
                    <a href="<?= e(url('/books.php?' . query_string(['page' => min($totalPages, $page + 1)]))) ?>"
                       class="px-3 py-1.5 rounded-md border <?= $nextDisabled ? 'border-slate-200 text-slate-300 pointer-events-none' : 'border-slate-300 text-slate-700 hover:bg-slate-100' ?>">Sonraki →</a>
                </div>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php require VIEWS_PATH . '/layout/footer.php'; ?>
