<?php

namespace Tests\Support;

use Illuminate\Http\UploadedFile;

trait CreatesFakeImages
{
    /**
     * Create a real 1x1 PNG upload without depending on the GD extension.
     */
    protected function fakeImage(string $name = 'gambar.png'): UploadedFile
    {
        $png = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAusB9Wl2nWQAAAAASUVORK5CYII='
        );

        return UploadedFile::fake()->createWithContent($name, $png);
    }
}
