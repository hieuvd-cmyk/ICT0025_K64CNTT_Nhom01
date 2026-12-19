<?php
// FILE TẠM THỜI: xóa cache PHP của hosting. Mở một lần rồi XÓA file này.
header('Content-Type: text/plain; charset=utf-8');
echo function_exists('opcache_reset') ? (opcache_reset() ? "Da xoa opcache.\n" : "Khong xoa duoc opcache.\n") : "Hosting khong bat opcache.\n";
echo "Xong. Hay xoa file reset_cache.php, roi tai lai trang web (Ctrl+F5).\n";
