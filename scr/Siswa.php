<?php

declare(strict_types=1);

namespace App;

use App\Exceptions\NilaiTidakValidException;

class Siswa
{
    private int $nilai = 0;

    public function __construct(
        private string $nama = '',
        int $nilai = 0,
    ) {
        $this->setNilai($nilai);
    }

    public function getNama(): string
    {
        return $this->nama;
    }

    public function setNilai(int $nilai): void
    {
        if ($nilai < 0 || $nilai > 100) {
            throw new NilaiTidakValidException(
                "Nilai {$nilai} tidak valid. Nilai harus berada di rentang 0 sampai 100."
            );
        }

        $this->nilai = $nilai;
    }

    public function getNilai(): int
    {
        return $this->nilai;
    }
}
