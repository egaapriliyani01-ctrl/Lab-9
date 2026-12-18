<?php

declare(strict_types=1);

namespace Tests;

use App\Exceptions\SaldoTidakCukupException;
use App\Rekening;
use PHPUnit\Framework\TestCase;

class RekeningTest extends TestCase
{
    public function testTarikSaldoValidMengurangiSaldo(): void
    {
        $rekening = new Rekening(100000);
        $rekening->tarik(40000);

        $this->assertSame(60000.0, $rekening->getSaldo());
    }

    public function testTarikSaldoCekNilaiEkspektasiSalah(): void
    {
        $rekening = new Rekening(100000);
        $rekening->tarik(40000);

        // Skenario gagal (contoh untuk uji gagal / sesuaikan sebelum finalisasi)
        $this->assertSame(99999.0, $rekening->getSaldo());
    }

    public function testTarikMelebihiSaldoMelemparException(): void
    {
        $rekening = new Rekening(50000);

        $this->expectException(SaldoTidakCukupException::class);
        $rekening->tarik(75000);
    }
}
