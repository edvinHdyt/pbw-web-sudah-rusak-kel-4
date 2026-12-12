<?php

namespace App\Enums;

enum EnumStatusConfirm:string
{
    case MENUNGGU_KONFIRMASI = 'Menunggu Konfirmasi';
    case DILANJUTKAN = 'Dilanjutkan';
    case DIBATALKAN = 'Dibatakalkan';
}
