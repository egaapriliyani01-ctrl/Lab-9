<?php

declare(strict_types=1);

namespace Tests;

use App\Exceptions\NilaiTidakValidException;
use App\Siswa;
use PHPUnit\Framework\TestCase;

class SiswaTest extends TestCase
{
    public function testSetNilaiValidBerhasil(): void
    {
        $siswa = new Siswa('Ega Apriliani');
        $siswa->setNilai(88);

        $this->assertSame(88, $siswa->getNilai());
    }

    public function testSetNilaiLebihDari100MelemparException(): void
    {
        $siswa = new Siswa('Ega Apriliani');

        $this->expectException(NilaiTidakValidException::class);
        $siswa->setNilai(150);
    }

    public function testSetNilaiKurangDari0MelemparException(): void
    {
        $siswa = new Siswa('Ega Apriliani');

        $this->expectException(NilaiTidakValidException::class);
        $siswa->setNilai(-10);
    }
}
