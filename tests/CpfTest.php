<?php

declare(strict_types=1);

namespace MikeMartins\Documentos\Tests;

use MikeMartins\Documentos\Cpf;
use MikeMartins\Documentos\DocumentoInvalido;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class CpfTest extends TestCase
{
    public static function validos(): array
    {
        return [['529.982.247-25'], ['52998224725'], ['111.444.777-35'], [' 111 444 777 35 ']];
    }

    public static function invalidos(): array
    {
        return [['529.982.247-26'], ['111.111.111-11'], ['000.000.000-00'], ['1234567890'], ['123456789012'], [''], ['abc']];
    }

    #[DataProvider('validos')]
    public function testAceitaCpfValido(string $cpf): void
    {
        $this->assertTrue(Cpf::validar($cpf));
    }

    #[DataProvider('invalidos')]
    public function testRejeitaCpfInvalido(string $cpf): void
    {
        $this->assertFalse(Cpf::validar($cpf));
    }

    public function testFormata(): void
    {
        $this->assertSame('529.982.247-25', Cpf::formatar('52998224725'));
    }

    public function testFormatarCpfInvalidoLancaExcecao(): void
    {
        $this->expectException(DocumentoInvalido::class);
        Cpf::formatar('12345678900');
    }

    public function testGeraCpfsValidos(): void
    {
        for ($i = 0; $i < 200; $i++) {
            $this->assertTrue(Cpf::validar(Cpf::gerar()));
        }
        $this->assertMatchesRegularExpression('/^\d{3}\.\d{3}\.\d{3}-\d{2}$/', Cpf::gerar(true));
    }
}
