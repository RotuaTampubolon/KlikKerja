<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

// Karakter apa pun sebelum "<?php" (BOM, baris kosong) ikut terkirim ke browser dan dapat merusak
// header, login, serta gambar. Editor di Windows kadang menambahkannya tanpa terlihat.
class PhpFileStartTest extends TestCase
{
    public function test_semua_file_php_dimulai_tepat_dengan_tag_pembuka(): void
    {
        $salah = [];

        foreach (['app', 'bootstrap/app.php', 'config', 'database', 'routes'] as $lokasi) {
            $path = dirname(__DIR__, 2).'/'.$lokasi;
            $files = is_file($path) ? [$path] : new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($path, RecursiveDirectoryIterator::SKIP_DOTS)
            );

            foreach ($files as $file) {
                if (str_ends_with((string) $file, '.php') && ! str_starts_with(file_get_contents((string) $file), '<?php')) {
                    $salah[] = (string) $file;
                }
            }
        }

        $this->assertSame([], $salah);
    }
}
