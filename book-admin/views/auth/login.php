<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giriş · <?= e(APP_NAME) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { theme: { extend: { colors: { brand: {
            500:'#6366f1',600:'#4f46e5',700:'#4338ca'
        } } } } };
    </script>
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-900 via-slate-800 to-brand-700 flex items-center justify-center px-4">

    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-white/10 backdrop-blur text-3xl mb-3">📚</div>
            <h1 class="text-2xl font-semibold text-white"><?= e(APP_NAME) ?></h1>
            <p class="text-slate-300 text-sm mt-1">Yönetim paneline giriş yapın</p>
        </div>

        <div class="bg-white rounded-2xl shadow-xl p-8">

            <?php if (!empty($errors)): ?>
                <div class="mb-5 rounded-lg border border-rose-300 bg-rose-50 text-rose-800 px-4 py-3 text-sm">
                    <?php foreach ($errors as $err): ?>
                        <div><?= e($err) ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="post" action="<?= e(url('/login.php')) ?>" data-validate novalidate>
                <?= csrf_field() ?>

                <label class="block mb-4">
                    <span class="block text-sm font-medium text-slate-700 mb-1">Kullanıcı adı</span>
                    <input type="text" name="username" value="<?= e($username) ?>" required autofocus
                           class="w-full rounded-lg border border-slate-300 px-3 py-2.5 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/30 outline-none"
                           placeholder="admin">
                </label>

                <label class="block mb-6">
                    <span class="block text-sm font-medium text-slate-700 mb-1">Parola</span>
                    <input type="password" name="password" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-2.5 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/30 outline-none"
                           placeholder="••••••••">
                </label>

                <button type="submit"
                        class="w-full bg-brand-600 hover:bg-brand-700 text-white font-medium rounded-lg px-4 py-2.5 transition">
                    Giriş Yap
                </button>
            </form>
        </div>

        <p class="text-center text-slate-400 text-xs mt-6">
            <?= e(APP_NAME) ?> &middot; <?= date('Y') ?>
        </p>
    </div>

    <script src="<?= e(url('/assets/app.js')) ?>"></script>
</body>
</html>
