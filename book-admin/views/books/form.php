<?php require VIEWS_PATH . '/layout/header.php'; ?>

<div class="flex items-center gap-3 mb-6">
    <a href="<?= e(url('/books.php')) ?>" class="text-slate-400 hover:text-slate-700">←</a>
    <div>
        <h1 class="text-2xl font-semibold text-slate-900"><?= e($pageTitle) ?></h1>
        <p class="text-slate-500 text-sm mt-1"><?= $isEdit ? 'Kitap bilgilerini güncelleyin' : 'Yeni bir kitap kaydı oluşturun' ?></p>
    </div>
</div>

<?php if (!empty($errors)): ?>
    <div class="mb-5 rounded-lg border border-rose-300 bg-rose-50 text-rose-800 px-4 py-3 text-sm">
        <?php foreach ($errors as $err): ?><div><?= e($err) ?></div><?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="post" action="<?= e(url('/book_form.php' . ($isEdit ? '?id=' . $bookId : ''))) ?>"
      enctype="multipart/form-data" data-validate novalidate
      class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
    <?= csrf_field() ?>
    <?php if ($isEdit): ?>
        <input type="hidden" name="id" value="<?= (int) $bookId ?>">
    <?php endif; ?>
    <input type="hidden" name="current_cover" value="<?= e((string) $currentCover) ?>">

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <div class="md:col-span-1">
            <span class="block text-sm font-medium text-slate-700 mb-2">Kapak Görseli</span>
            <img id="coverPreview" src="<?= e($coverUrl) ?>" alt="Kapak önizleme"
                 class="w-full max-w-[200px] aspect-[3/4] object-cover rounded-lg border border-slate-200 bg-slate-100 mb-3">
            <input type="file" id="cover_image" name="cover_image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                   class="block w-full text-sm text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-brand-50 file:text-brand-700 hover:file:bg-brand-100">
            <p class="text-xs text-slate-400 mt-2">JPG, PNG veya WEBP · En fazla 2 MB</p>

            <?php if ($isEdit && $currentCover): ?>
                <label class="inline-flex items-center gap-2 mt-3 text-sm text-slate-600">
                    <input type="checkbox" name="remove_cover" value="1" class="rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                    Mevcut görseli kaldır
                </label>
            <?php endif; ?>
        </div>

        <div class="md:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-4">

            <label class="block sm:col-span-2">
                <span class="block text-sm font-medium text-slate-700 mb-1">Başlık <span class="text-rose-500">*</span></span>
                <input type="text" name="title" value="<?= e($form['title']) ?>" required maxlength="255"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/30 outline-none">
            </label>

            <label class="block">
                <span class="block text-sm font-medium text-slate-700 mb-1">Yazar <span class="text-rose-500">*</span></span>
                <input type="text" name="author" value="<?= e($form['author']) ?>" required maxlength="255"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/30 outline-none">
            </label>

            <label class="block">
                <span class="block text-sm font-medium text-slate-700 mb-1">Kategori <span class="text-rose-500">*</span></span>
                <select name="category_id" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 bg-white focus:border-brand-500 focus:ring-2 focus:ring-brand-500/30 outline-none">
                    <option value="">— Kategori seçin —</option>
                    <?php foreach ($allCategories as $c): ?>
                        <option value="<?= (int) $c['id'] ?>" <?= (string) $c['id'] === $form['category_id'] ? 'selected' : '' ?>>
                            <?= e($c['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (empty($allCategories)): ?>
                    <p class="text-xs text-amber-600 mt-1">Önce bir <a href="<?= e(url('/categories.php')) ?>" class="underline">kategori ekleyin</a>.</p>
                <?php endif; ?>
            </label>

            <label class="block">
                <span class="block text-sm font-medium text-slate-700 mb-1">ISBN</span>
                <input type="text" name="isbn" value="<?= e($form['isbn']) ?>" maxlength="20" placeholder="978..."
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/30 outline-none">
            </label>

            <label class="block">
                <span class="block text-sm font-medium text-slate-700 mb-1">Fiyat (₺)</span>
                <input type="number" name="price" value="<?= e($form['price']) ?>" min="0" step="0.01"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/30 outline-none">
            </label>

            <label class="block">
                <span class="block text-sm font-medium text-slate-700 mb-1">Stok</span>
                <input type="number" name="stock" value="<?= e($form['stock']) ?>" min="0" step="1"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/30 outline-none">
            </label>

            <label class="block sm:col-span-2">
                <span class="block text-sm font-medium text-slate-700 mb-1">Açıklama</span>
                <textarea name="description" rows="4"
                          class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/30 outline-none"
                          placeholder="Kitap hakkında kısa bir açıklama"><?= e($form['description']) ?></textarea>
            </label>
        </div>
    </div>

    <div class="flex items-center gap-3 mt-6 pt-5 border-t border-slate-200">
        <button type="submit"
                class="bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium rounded-lg px-5 py-2.5 transition">
            <?= $isEdit ? 'Değişiklikleri Kaydet' : 'Kitabı Ekle' ?>
        </button>
        <a href="<?= e(url('/books.php')) ?>" class="text-sm text-slate-600 hover:text-slate-900 px-3 py-2.5">İptal</a>
    </div>
</form>

<?php require VIEWS_PATH . '/layout/footer.php'; ?>
