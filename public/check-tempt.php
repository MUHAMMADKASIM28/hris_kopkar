<?php
header('Content-Type: text/plain');

echo "PHP version: " . PHP_VERSION . "\n";
echo "php.ini: " . php_ini_loaded_file() . "\n";
echo "SAPI: " . php_sapi_name() . "\n\n";

echo "upload_tmp_dir: " . (ini_get('upload_tmp_dir') ?: '(kosong)') . "\n";
echo "sys_temp_dir: " . (ini_get('sys_temp_dir') ?: '(kosong)') . "\n";
echo "upload_max_filesize: " . ini_get('upload_max_filesize') . "\n";
echo "post_max_size: " . ini_get('post_max_size') . "\n\n";

$dir = ini_get('upload_tmp_dir') ?: sys_get_temp_dir();
echo "Dir dipakai: $dir\n";
echo "Exists: " . (is_dir($dir) ? 'YES' : 'NO') . "\n";
echo "Writable: " . (is_writable($dir) ? 'YES' : 'NO') . "\n";

$tmp = @tempnam($dir, 'test_');
if ($tmp) {
    echo "Test write: OK\n";
    @unlink($tmp);
} else {
    echo "Test write: FAILED\n";
    echo "Last error: " . (error_get_last()['message'] ?? 'unknown') . "\n";
}