<?php

declare(strict_types=1);

namespace MikeMartins\Documentos;

/** @internal Funções comuns ao CPF e ao CNPJ. */
final class Digitos
{
    public static function extrair(string $valor): string
    {
        return preg_replace('/\D/', '', $valor) ?? '';
    }

    public static function todosIguais(string $digitos): bool
    {
        return $digitos !== '' && str_repeat($digitos[0], strlen($digitos)) === $digitos;
    }

    /** @param int[] $pesos */
    public static function modulo11(string $digitos, array $pesos): int
    {
        $soma = 0;
        foreach ($pesos as $i => $peso) {
            $soma += (int) $digitos[$i] * $peso;
        }
        $resto = $soma % 11;

        return $resto < 2 ? 0 : 11 - $resto;
    }
}
