# Validador de CPF e CNPJ em PHP

Biblioteca PHP 8 para validar, formatar e gerar CPF e CNPJ. Sem dependências externas, com testes em PHPUnit.

![CI](https://github.com/mikedmartins/validador-cpf-cnpj-php/actions/workflows/ci.yml/badge.svg)
![PHP](https://img.shields.io/badge/php-8.1%2B-777bb4)
![Licença](https://img.shields.io/badge/licen%C3%A7a-MIT-green)

## Funcionalidades

- Valida CPF e CNPJ pelos dígitos verificadores (com ou sem pontuação)
- Rejeita sequências repetidas, como `111.111.111-11`
- Formata no padrão `000.000.000-00` e `00.000.000/0000-00`
- Identifica sozinho se um número é CPF ou CNPJ
- Gera números válidos aleatórios para usar em testes

## Instalação

```bash
git clone https://github.com/mikedmartins/validador-cpf-cnpj-php.git
cd validador-cpf-cnpj-php
composer install
```

## Uso

```php
<?php

require 'vendor/autoload.php';

use MikeMartins\Documentos\Cnpj;
use MikeMartins\Documentos\Cpf;
use MikeMartins\Documentos\Documento;

Cpf::validar('529.982.247-25');      // true
Cpf::formatar('52998224725');        // "529.982.247-25"
Cpf::gerar(formatado: true);         // CPF válido aleatório

Cnpj::validar('11.222.333/0001-81'); // true
Cnpj::formatar('11222333000181');    // "11.222.333/0001-81"

Documento::tipo('11222333000181');   // "CNPJ"
Documento::validar('123');           // false
```

`formatar()` lança `DocumentoInvalido` quando o número não é válido.

## Como funciona a validação

Os dois últimos dígitos do CPF e do CNPJ são calculados a partir dos anteriores pelo módulo 11. A biblioteca refaz esse cálculo e compara com os dígitos informados. A conta comum aos dois documentos fica em `src/Digitos.php`.

## Testes

```bash
composer test
```

## Estrutura

```
src/
├── Cpf.php
├── Cnpj.php
├── Documento.php          # identifica CPF ou CNPJ
├── Digitos.php            # cálculo do módulo 11
└── DocumentoInvalido.php
tests/
```

## Licença

Distribuído sob a licença MIT. Veja [LICENSE](LICENSE).

---

Feito por Mike Martins · Fortaleza, CE
