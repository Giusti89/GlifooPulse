<?php

namespace App\Support;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Crypt;

class IdCifrado
{
    public static function cifrar(int|string $id): string
    {
        return Crypt::encryptString((string) $id);
    }

    public static function descifrar(string $valor): int
    {
        // false = no deserializar. Lanza DecryptException si el valor no es válido.
        $plano = Crypt::decrypt($valor, false);

        // Enlaces creados con Crypt::encrypt() llegan como "i:5;" o 's:1:"5";'
        if (preg_match('/^i:(\d+);$/', $plano, $m) || preg_match('/^s:\d+:"(\d+)";$/', $plano, $m)) {
            return (int) $m[1];
        }

        if (ctype_digit($plano)) {
            return (int) $plano;
        }

        throw new DecryptException('Identificador no válido.');
    }
}