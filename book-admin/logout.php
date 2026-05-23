<?php

require_once __DIR__ . '/bootstrap.php';

logout_user();

start_session();
set_flash('success', 'Başarıyla çıkış yaptınız.');
redirect(url('/login.php'));
