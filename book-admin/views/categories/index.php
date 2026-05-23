<?php require VIEWS_PATH . '/layout/header.php'; ?>

<div class="mb-6">
    <h1 class="text-2xl font-semibold text-slate-900">Kategori Yönetimi</h1>
    <p class="text-slate-500 text-sm mt-1">Kitap kategorilerini yönetin</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <div class="lg:col-span-1">
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5 sticky top-20">
            <h2 class="font-semibold text-slate-800 mb-4"><?= $isEditing ? 'Kategoriyi Düzenle' : 'Yeni Kategori' ?></h2>

            <?php if (!empty($errors)): ?>
                <div class="mb-4 rounded-lg border border-rose-300 bg-rose-50 text-rose-800 px-3 py-2 text-sm">
                    <?php foreach ($errors as $err): ?><div><?= e($err) ?></div><?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="post" action="<?= e(url('/categories.php')) ?>" data-validate novalidate>
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="<?= $isEditing ? 'update' : 'create' ?>">
                <?php if ($isEditing): ?>
                    <input type="hidden" name="id" value="<?= (int) $editId ?>">
                <?php endif; ?>

                <label class="block mb-3">
                    <span class="block text-sm font-medium text-slate-700 mb-1">Ad <span class="text-rose-500">*</span></span>
                    <input type="text" name="name" value="<?= e($formName) ?>" required maxlength="150"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/30 outline-none" placeholder="Örn. Roman">
                </label>

                <label class="block mb-4">
                    <span class="block text-sm font-medium text-slate-700 mb-1">Açıklama</span>
                    <textarea name="description" rows="3"
                              class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/30 outline-none" placeholder="İsteğe bağlı kısa açıklama"><?= e($formDesc) ?></textarea>
                </label>

                <div class="flex items-center gap-2">
                    <button type="submit" class="flex-1 bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium rounded-lg px-4 py-2.5 transition"><?= $isEditing ? 'Güncelle' : 'Ekle' ?></button>
                    <?php if ($isEditing): ?>
                        <a href="<?= e(url('/categories.php')) ?>" class="text-sm text-slate-600 hover:text-slate-900 px-3 py-2.5">İptal</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <?php if (empty($categories)): ?>
                <div class="px-5 py-10 text-center text-slate-400">Henüz kategori eklenmemiş.</div>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-slate-50 text-slate-500 text-left">
                            <tr>
                                <th class="px-5 py-3 font-medium">Ad</th>
                                <th class="px-5 py-3 font-medium">Açıklama</th>
                                <th class="px-5 py-3 font-medium text-center">Kitap</th>
                                <th class="px-5 py-3 font-medium text-right">İşlemler</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <?php foreach ($categories as $c): ?>
                                <tr class="hover:bg-slate-50">
                                    <td class="px-5 py-3 font-medium text-slate-800"><?= e($c['name']) ?></td>
                                    <td class="px-5 py-3 text-slate-500 max-w-xs">
                                        <?= $c['description'] ? e($c['description']) : '<span class="text-slate-300 italic">—</span>' ?>
                                    </td>
                                    <td class="px-5 py-3 text-center">
                                        <span class="inline-block bg-slate-100 text-slate-600 text-xs rounded-full px-2.5 py-1"><?= (int) $c['book_count'] ?></span>
                                    </td>
                                    <td class="px-5 py-3">
                                        <div class="flex items-center justify-end gap-1">
                                            <a href="<?= e(url('/categories.php?edit=' . (int) $c['id'])) ?>" title="Düzenle"
                                               class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-slate-500 hover:bg-brand-50 hover:text-brand-600 transition">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg>
                                            </a>
                                            <form method="post" action="<?= e(url('/categories.php')) ?>"
                                                  data-confirm="«<?= e($c['name']) ?>» kategorisini silmek istediğinize emin misiniz?" class="inline">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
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
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require VIEWS_PATH . '/layout/footer.php'; ?>
