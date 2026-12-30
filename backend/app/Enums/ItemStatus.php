<?php

namespace App\Enums;

enum ItemStatus: string
{
    case Tersedia = 'TERSEDIA';
    case Dipinjam = 'DIPINJAM';
    case Rusak = 'RUSAK';
    case Hilang = 'HILANG';
}
