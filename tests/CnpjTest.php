<?php

declare(strict_types=1);

namespace MikeMartins\Documentos\Tests;

use MikeMartins\Documentos\Cnpj;
use MikeMartins\Documentos\DocumentoInvalido;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class CnpjTest extends TestCase
{
    public static function validos(): array
    {
        return [['11.222.333/0001-81'], ['11222333000181'], ['11.444.777/0001-61']];
    }

    public static function invalidos(): array
    {
        return [['11.222.333/0001-80'], ['00.000.000/0000-00'], ['11222333000'], ['112223330001811'], ['']];
    }

    #[DataProvider('validos')]
    public function testAceitaCnpjValido(string $cnpj): void
    {
        $this->assertTrue(Cnpj::validar($cnpj));
    }

    #[DataProvider('invalidos')]
    public function testRejeitaCnpjInvalido(string $cnpj): void
    {
        $this->assertFalse(Cnpj::validar($cnpj));
    }

    public function testFormata(): void
    {
        $this->assertSame('11.222.333/0001-81', Cnpj::formatar('11222333000181'));
    }

    public function testFormatarCnpjInvalidoLancaExcecao(): void
    {
        $this->expectException(DocumentoInvalido::class);
        Cnpj::formatar('11222333000180');
    }

    public function testGeraCnpjsValidos(): void
    {
        for ($i = 0; $i < 200; $i++) {
            $this->assertTrue(Cnpj::validar(Cnpj::gerar()));
        }
        $this->assertMatchesRegularExpression('/^\d{2}\.\d{3}\.\d{3}\/0001-\d{2}$/', Cnpj::gerar(true));
    }
}
