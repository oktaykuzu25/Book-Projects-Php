<?php
$user      = current_user();
$flashes   = get_flashes();
$pageTitle = $pageTitle ?? APP_NAME;
$initial   = mb_strtoupper(mb_substr($user['name'] ?? 'A', 0, 1));

$navLinks = [
    ['index.php', 'Dashboard',
        '<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25A2.25 2.25 0 018.25 10.5H6A2.25 2.25 0 013.75 8.25V6zM13.5 6A2.25 2.25 0 0115.75 3.75H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25A2.25 2.25 0 0113.5 8.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 018.25 20.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/></svg>'],
    ['books.php', 'Kitap Yönetimi',
        '<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/></svg>'],
    ['categories.php', 'Kategori Yönetimi',
        '<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z"/><path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z"/></svg>'],
];
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> · <?= e(APP_NAME) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { theme: { extend: { colors: { brand: {
            50:'#eef2ff',100:'#e0e7ff',200:'#c7d2fe',300:'#a5b4fc',400:'#818cf8',
            500:'#6366f1',600:'#4f46e5',700:'#4338ca',800:'#3730a3',900:'#312e81'
        } } } } };
    </script>
</head>
<body class="bg-slate-100 min-h-screen text-slate-800 antialiased">

<div class="flex min-h-screen">

    <aside id="sidebar"
           class="fixed inset-y-0 left-0 z-30 w-64 bg-white border-r border-slate-200 flex flex-col
                  transform -translate-x-full md:translate-x-0 transition-transform duration-200">
        <div class="h-16 flex items-center gap-2.5 px-5 border-b border-slate-200">
            <span class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-brand-600 text-white text-lg">📚</span>
            <span class="font-semibold text-slate-900 leading-tight"><?= e(APP_NAME) ?></span>
        </div>

        <nav class="flex-1 overflow-y-auto px-3 py-4">
            <p class="px-3 mb-2 text-xs font-semibold uppercase tracking-wider text-slate-400">Ana Menü</p>
            <?php foreach ($navLinks as [$file, $label, $icon]): ?>
                <a href="<?= e(url('/' . $file)) ?>"
                   class="flex items-center gap-3 px-3 py-2.5 mb-1 rounded-lg text-sm font-medium transition
                          <?= is_active($file)
                                ? 'bg-brand-50 text-brand-700'
                                : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' ?>">
                    <?= $icon ?>
                    <span><?= e($label) ?></span>
                </a>
            <?php endforeach; ?>
        </nav>
    </aside>

    <div id="sidebarOverlay" class="fixed inset-0 bg-slate-900/40 z-20 hidden md:hidden"></div>

    <div class="flex-1 flex flex-col min-w-0 md:ml-64">

        <header class="sticky top-0 z-10 h-16 bg-white/90 backdrop-blur border-b border-slate-200">
            <div class="h-full flex items-center justify-between px-4 sm:px-6">
                <button id="sidebarToggle" class="md:hidden p-2 -ml-2 rounded-md text-slate-500 hover:bg-slate-100" aria-label="Menü">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <div class="md:flex-1"></div>

                <div class="relative">
                    <button id="userMenuButton" class="flex items-center gap-2.5 py-1.5 px-2 rounded-lg hover:bg-slate-100 transition">
                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-brand-600 text-white text-sm font-semibold"><?= e($initial) ?></span>
                        <span class="hidden sm:inline text-sm font-medium text-slate-700"><?= e($user['name'] ?? '') ?></span>
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div id="userMenu" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-slate-200 py-1 z-20">
                        <div class="px-4 py-2 text-xs text-slate-400 border-b border-slate-100">Oturum</div>
                        <a href="<?= e(url('/logout.php')) ?>" class="flex items-center gap-2 px-4 py-2 text-sm text-rose-600 hover:bg-rose-50">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75"/></svg>
                            Çıkış Yap
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <main class="flex-1 w-full max-w-6xl mx-auto px-4 sm:px-6 py-6 sm:py-8">

            <?php if (!empty($flashes)): ?>
                <div class="space-y-3 mb-6">
                    <?php foreach ($flashes as $flash): ?>
                        <?php
                            $styles = [
                                'success' => 'bg-emerald-50 border-emerald-300 text-emerald-800',
                                'error'   => 'bg-rose-50 border-rose-300 text-rose-800',
                                'info'    => 'bg-sky-50 border-sky-300 text-sky-800',
                            ];
                            $cls = $styles[$flash['type']] ?? $styles['info'];
                        ?>
                        <div class="flash-msg flex items-start justify-between gap-3 border <?= $cls ?> rounded-lg px-4 py-3 shadow-sm">
                            <span><?= e($flash['message']) ?></span>
                            <button type="button" class="flash-close text-current opacity-60 hover:opacity-100" aria-label="Kapat">&times;</button>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
