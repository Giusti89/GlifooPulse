<?php

namespace App\Support;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Crypt;

/**
 * Cifra y descifra IDs para enlaces públicos SIN deserializar nada.
 * Crypt::decrypt() normal ejecuta unserialize() sobre lo que descifra, y eso es lo que
 * permitía montar la cadena de objetos del ataque si alguien conocía la APP_KEY.
 */
class IdCifrado
{
    public static function cifrar(int|string $id): string
    {
        return Crypt::encryptString((string) $id);
    }

    public static function descifrar(string $valor): int
    {
        // false = no deserializar. Falla con DecryptException si el valor no es válido.
        $plano = Crypt::decrypt($valor, false);

        // Enlaces viejos creados con \App\Support\IdCifrado::cifrar() llegan como "i:5;" o 's:1:"5";'
        if (preg_match('/^i:(\d+);$/', $plano, $m) || preg_match('/^s:\d+:"(\d+)";$/', $plano, $m)) {
            return (int) $m[1];
        }

        if (ctype_digit($plano)) {
            return (int) $plano;
        }

        throw new DecryptException('Identificador no válido.');
    }
}