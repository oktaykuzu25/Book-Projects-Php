(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {

        var sidebar = document.getElementById('sidebar');
        var toggle = document.getElementById('sidebarToggle');
        var overlay = document.getElementById('sidebarOverlay');

        function openSidebar() {
            if (!sidebar) return;
            sidebar.classList.remove('-translate-x-full');
            if (overlay) overlay.classList.remove('hidden');
        }
        function closeSidebar() {
            if (!sidebar) return;
            sidebar.classList.add('-translate-x-full');
            if (overlay) overlay.classList.add('hidden');
        }
        if (toggle) toggle.addEventListener('click', openSidebar);
        if (overlay) overlay.addEventListener('click', closeSidebar);

        var userBtn = document.getElementById('userMenuButton');
        var userMenu = document.getElementById('userMenu');
        if (userBtn && userMenu) {
            userBtn.addEventListener('click', function (ev) {
                ev.stopPropagation();
                userMenu.classList.toggle('hidden');
            });
            document.addEventListener('click', function () {
                userMenu.classList.add('hidden');
            });
        }

        document.querySelectorAll('.flash-close').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var box = btn.closest('.flash-msg');
                if (box) box.remove();
            });
        });
        document.querySelectorAll('.flash-msg').forEach(function (box) {
            setTimeout(function () {
                box.style.transition = 'opacity .4s';
                box.style.opacity = '0';
                setTimeout(function () { box.remove(); }, 400);
            }, 5000);
        });

        var confirmModal = document.createElement('div');
        confirmModal.id = 'confirmModal';
        confirmModal.className = 'fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-sm px-4';
        confirmModal.innerHTML =
            '<div id="confirmBox" class="bg-white rounded-2xl shadow-2xl w-full max-w-sm p-6 transform transition duration-200 opacity-0 scale-95">' +
                '<div class="mx-auto w-14 h-14 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center mb-4">' +
                    '<svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>' +
                '</div>' +
                '<h3 class="text-lg font-semibold text-slate-900 text-center mb-2">Emin misiniz?</h3>' +
                '<p id="confirmModalMsg" class="text-sm text-slate-500 text-center mb-6"></p>' +
                '<div class="flex gap-3">' +
                    '<button type="button" id="confirmCancel" class="flex-1 rounded-lg border border-slate-300 text-slate-700 font-medium px-4 py-2.5 hover:bg-slate-50 transition">İptal</button>' +
                    '<button type="button" id="confirmOk" class="flex-1 rounded-lg bg-rose-600 hover:bg-rose-700 text-white font-medium px-4 py-2.5 transition">Sil</button>' +
                '</div>' +
            '</div>';
        document.body.appendChild(confirmModal);

        var confirmBox = confirmModal.querySelector('#confirmBox');
        var confirmMsg = confirmModal.querySelector('#confirmModalMsg');
        var confirmOk = confirmModal.querySelector('#confirmOk');
        var confirmCancel = confirmModal.querySelector('#confirmCancel');
        var pendingForm = null;

        function openConfirm(form) {
            pendingForm = form;
            confirmMsg.textContent = form.getAttribute('data-confirm') || 'Bu işlemi onaylıyor musunuz?';
            confirmModal.classList.remove('hidden');
            confirmModal.classList.add('flex');
            requestAnimationFrame(function () {
                confirmBox.classList.remove('opacity-0', 'scale-95');
                confirmBox.classList.add('opacity-100', 'scale-100');
            });
        }
        function closeConfirm() {
            confirmBox.classList.add('opacity-0', 'scale-95');
            confirmBox.classList.remove('opacity-100', 'scale-100');
            pendingForm = null;
            setTimeout(function () {
                confirmModal.classList.add('hidden');
                confirmModal.classList.remove('flex');
            }, 180);
        }

        confirmOk.addEventListener('click', function () {
            var form = pendingForm;
            pendingForm = null;
            if (form) form.submit();
            closeConfirm();
        });
        confirmCancel.addEventListener('click', closeConfirm);
        confirmModal.addEventListener('click', function (ev) {
            if (ev.target === confirmModal) closeConfirm();
        });
        document.addEventListener('keydown', function (ev) {
            if (ev.key === 'Escape' && confirmModal.classList.contains('flex')) closeConfirm();
        });

        document.querySelectorAll('form[data-confirm]').forEach(function (form) {
            form.addEventListener('submit', function (ev) {
                ev.preventDefault();
                openConfirm(form);
            });
        });

        document.querySelectorAll('form[data-validate]').forEach(function (form) {
            form.addEventListener('submit', function (ev) {
                var firstInvalid = null;
                form.querySelectorAll('[required]').forEach(function (field) {
                    if ((field.value || '').trim() === '') {
                        field.classList.add('ring-2', 'ring-rose-400', 'border-rose-400');
                        if (!firstInvalid) firstInvalid = field;
                    } else {
                        field.classList.remove('ring-2', 'ring-rose-400', 'border-rose-400');
                    }
                });
                if (firstInvalid) {
                    ev.preventDefault();
                    firstInvalid.focus();
                }
            });
        });

        var coverInput = document.getElementById('cover_image');
        var coverPreview = document.getElementById('coverPreview');
        if (coverInput && coverPreview) {
            coverInput.addEventListener('change', function () {
                var file = coverInput.files && coverInput.files[0];
                if (!file) return;
                if (file.size > 2 * 1024 * 1024) {
                    alert('Seçilen görsel 2 MB sınırını aşıyor. Lütfen daha küçük bir dosya seçin.');
                    coverInput.value = '';
                    return;
                }
                var reader = new FileReader();
                reader.onload = function (ev) {
                    coverPreview.src = ev.target.result;
                    coverPreview.classList.remove('hidden');
                };
                reader.readAsDataURL(file);
            });
        }
    });
})();
