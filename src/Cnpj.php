<?php

declare(strict_types=1);

namespace MikeMartins\Documentos;

final class Cnpj
{
    private const PESOS_PRIMEIRO = [5, 4, 3, 2, 9, 8, 7, 6, 5, 4, 3, 2];
    private const PESOS_SEGUNDO = [6, 5, 4, 3, 2, 9, 8, 7, 6, 5, 4, 3, 2];

    /** Retorna true se o CNPJ tem 14 dígitos e dígitos verificadores corretos. */
    public static function validar(string $cnpj): bool
    {
        $digitos = Digitos::extrair($cnpj);

        if (strlen($digitos) !== 14 || Digitos::todosIguais($digitos)) {
            return false;
        }

        return substr($digitos, 12, 2) === self::calcularVerificadores(substr($digitos, 0, 12));
    }

    /** Formata como 00.000.000/0000-00. Lança exceção se o CNPJ for inválido. */
    public static function formatar(string $cnpj): string
    {
        if (!self::validar($cnpj)) {
            throw new DocumentoInvalido("CNPJ inválido: {$cnpj}");
        }

        $d = Digitos::extrair($cnpj);

        return sprintf(
            '%s.%s.%s/%s-%s',
            substr($d, 0, 2),
            substr($d, 2, 3),
            substr($d, 5, 3),
            substr($d, 8, 4),
            substr($d, 12, 2)
        );
    }

    /** Gera um CNPJ válido aleatório (matriz, filial 0001), útil para testes. */
    public static function gerar(bool $formatado = false): string
    {
        do {
            $raiz = '';
            for ($i = 0; $i < 8; $i++) {
                $raiz .= (string) random_int(0, 9);
            }
        } while (Digitos::todosIguais($raiz));

        $base = $raiz . '0001';
        $cnpj = $base . self::calcularVerificadores($base);

        return $formatado ? self::formatar($cnpj) : $cnpj;
    }

    private static function calcularVerificadores(string $base): string
    {
        $primeiro = Digitos::modulo11($base, self::PESOS_PRIMEIRO);
        $segundo = Digitos::modulo11($base . $primeiro, self::PESOS_SEGUNDO);

        return $primeiro . $segundo;
    }
}
