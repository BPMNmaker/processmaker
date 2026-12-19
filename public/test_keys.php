<?php
$path = "/var/www/html/storage/oauth-public.key";
echo "file_exists: " . (file_exists($path) ? "1" : "0") . "\n";
echo "is_file: " . (is_file($path) ? "1" : "0") . "\n";
echo "is_readable: " . (is_readable($path) ? "1" : "0") . "\n";
echo "file:// is_file: " . (is_file("file://$path") ? "1" : "0") . "\n";
echo "file:// is_readable: " . (is_readable("file://$path") ? "1" : "0") . "\n";
echo "user: " . posix_getpwuid(posix_geteuid())["name"] . "\n";
