<?php

declare(strict_types=1);

namespace MikeMartins\Documentos;

/** Identifica e valida um documento sem saber de antemão se é CPF ou CNPJ. */
final class Documento
{
    public const CPF = 'CPF';
    public const CNPJ = 'CNPJ';

    /** Retorna "CPF", "CNPJ" ou null se o valor não for nenhum dos dois válidos. */
    public static function tipo(string $valor): ?string
    {
        return match (true) {
            Cpf::validar($valor) => self::CPF,
            Cnpj::validar($valor) => self::CNPJ,
            default => null,
        };
    }

    public static function validar(string $valor): bool
    {
        return self::tipo($valor) !== null;
    }

    public static function formatar(string $valor): string
    {
        return match (self::tipo($valor)) {
            self::CPF => Cpf::formatar($valor),
            self::CNPJ => Cnpj::formatar($valor),
            default => throw new DocumentoInvalido("Documento inválido: {$valor}"),
        };
    }
}
