<?php

declare(strict_types=1);

namespace MikeMartins\Documentos\Tests;

use MikeMartins\Documentos\Documento;
use MikeMartins\Documentos\DocumentoInvalido;
use PHPUnit\Framework\TestCase;

final class DocumentoTest extends TestCase
{
    public function testIdentificaTipo(): void
    {
        $this->assertSame(Documento::CPF, Documento::tipo('529.982.247-25'));
        $this->assertSame(Documento::CNPJ, Documento::tipo('11.222.333/0001-81'));
        $this->assertNull(Documento::tipo('123'));
    }

    public function testFormataQualquerUm(): void
    {
        $this->assertSame('529.982.247-25', Documento::formatar('52998224725'));
        $this->assertSame('11.222.333/0001-81', Documento::formatar('11222333000181'));
    }

    public function testFormatarInvalidoLancaExcecao(): void
    {
        $this->expectException(DocumentoInvalido::class);
        Documento::formatar('123');
    }
}
