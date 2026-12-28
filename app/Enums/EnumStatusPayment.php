<?php

namespace App\Enums;

enum EnumStatusPayment: string
{
    case BELUM_DIBAYAR = "Belum Dibayar";
    case LUNAS = "Lunas";
}
