<?php

declare(strict_types=1);

namespace MikeMartins\Documentos;

final class Cpf
{
    /** Retorna true se o CPF tem 11 dígitos e dígitos verificadores corretos. */
    public static function validar(string $cpf): bool
    {
        $digitos = Digitos::extrair($cpf);

        if (strlen($digitos) !== 11 || Digitos::todosIguais($digitos)) {
            return false;
        }

        return substr($digitos, 9, 2) === self::calcularVerificadores(substr($digitos, 0, 9));
    }

    /** Formata como 000.000.000-00. Lança exceção se o CPF for inválido. */
    public static function formatar(string $cpf): string
    {
        if (!self::validar($cpf)) {
            throw new DocumentoInvalido("CPF inválido: {$cpf}");
        }

        $d = Digitos::extrair($cpf);

        return sprintf('%s.%s.%s-%s', substr($d, 0, 3), substr($d, 3, 3), substr($d, 6, 3), substr($d, 9, 2));
    }

    /** Gera um CPF válido aleatório, útil para testes. */
    public static function gerar(bool $formatado = false): string
    {
        do {
            $base = '';
            for ($i = 0; $i < 9; $i++) {
                $base .= (string) random_int(0, 9);
            }
        } while (Digitos::todosIguais($base));

        $cpf = $base . self::calcularVerificadores($base);

        return $formatado ? self::formatar($cpf) : $cpf;
    }

    private static function calcularVerificadores(string $base): string
    {
        $primeiro = Digitos::modulo11($base, range(10, 2));
        $segundo = Digitos::modulo11($base . $primeiro, range(11, 2));

        return $primeiro . $segundo;
    }
}
