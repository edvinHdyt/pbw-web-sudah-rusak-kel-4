<?php

namespace App\Enums;

enum EnumStatusOrder:string
{
    case DIBATALKAN = "Dibatalkan";
    case MENUNGGU_KONFIRMASI = "Menunggu Pengecekan";
    case PENGECEKAN = "Pengecekan";
    case PROSES_SERVICE = "Proses Service";
    case SELESAI = "Selesai";
}
 