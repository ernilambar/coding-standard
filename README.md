# Nilambar Coding Standard

PHP_CodeSniffer standard for PHP projects.

[![Latest release](https://img.shields.io/packagist/v/ernilambar/coding-standard?style=flat&logo=packagist&label=release&color=007ec6)](https://packagist.org/packages/ernilambar/coding-standard)
[![Code Linting](https://img.shields.io/github/actions/workflow/status/ernilambar/coding-standard/php-lint.yml?branch=main&style=flat&logo=github&label=lint)](https://github.com/ernilambar/coding-standard/actions/workflows/php-lint.yml)
[![Unit Testing](https://img.shields.io/github/actions/workflow/status/ernilambar/coding-standard/php-test.yml?branch=main&style=flat&logo=github&label=tests)](https://github.com/ernilambar/coding-standard/actions/workflows/php-test.yml)
[![PHP 7.4+](https://img.shields.io/badge/PHP-7.4%2B-007ec6?style=flat&logo=php)](composer.json)
[![License](https://img.shields.io/github/license/ernilambar/coding-standard?style=flat&label=License&color=007ec6)](#license)

## Requirements

- PHP 7.4+

## Installation

```bash
composer require --dev ernilambar/coding-standard
```

## Usage

Reference the standard in your `phpcs.xml`:

```xml
<ruleset>
    <rule ref="NilambarCodingStandard" />
</ruleset>
```

Or run directly:

```bash
./vendor/bin/phpcs --standard=NilambarCodingStandard src/
```

## Sniffs

| Sniff | Description |
|---|---|
| `Commenting.AllCapsComment` | Flags inline comments written in ALL CAPS |
| `Commenting.SinceTag` | Enforces `@since` tag presence and format in PHPDoc |

## License

[MIT](LICENSE) © [Nilambar Sharma](https://www.nilambar.net)
