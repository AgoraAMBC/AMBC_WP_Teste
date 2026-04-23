# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Sobre o Projeto

Site WordPress de teste para a AMBC ("AMBC wordpress provisorio para criação de testes"), rodando localmente via **Local by Flywheel**.

- **Ambiente**: Local by Flywheel (localhost)
- **Banco de dados**: MySQL, usuário `root`, banco `local`
- **WP_ENVIRONMENT_TYPE**: `local`
- **Debug**: desativado por padrão (`WP_DEBUG = false`)

## Comandos Comuns

Como o ambiente é gerenciado pelo Local by Flywheel, não há comandos de build via terminal. As operações principais são feitas pela interface do Local ou via WP-CLI dentro do ambiente:

```bash
# Acessar WP-CLI no ambiente Local (rodar dentro do shell do Local)
wp plugin list
wp theme list
wp db export app/sql/backup.sql
```

Para ativar debug temporariamente, editar `app/public/wp-config.php`:
```php
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true );  // logs em app/public/wp-content/debug.log
```

## Arquitetura

### Stack Principal
- **Page builder**: Elementor + Elementor Pro
- **Tema ativo**: `hello-elementor` (v3.4.7) — tema minimalista oficial do Elementor, customizado

### Estrutura relevante

```
app/
  public/
    wp-config.php              ← configurações do ambiente
    wp-content/
      themes/
        hello-elementor/       ← tema ativo (customizado)
          functions.php
          theme.php
          theme.json
          includes/            ← lógica PHP do tema
          modules/             ← módulos de funcionalidade
          template-parts/      ← partials de template
          assets/              ← CSS/JS do tema
      plugins/
        elementor/             ← Elementor core
        elementor-pro/         ← Elementor Pro
  sql/                         ← dumps do banco de dados
logs/
  nginx/error.log
  php/error.log
```

### Customizações do Tema

O tema `hello-elementor` foi estendido com:
- `includes/` — funcionalidades PHP adicionais carregadas via `functions.php`
- `modules/` — módulos de feature separados por responsabilidade
- `template-parts/` — partials reutilizáveis de templates

Ao modificar o tema, preferir editar dentro de `hello-elementor/` em vez de criar child theme, pois este é um ambiente de testes.

## Banco de Dados

Backups SQL ficam em `app/sql/`. O arquivo `local-backup-addon-database-dump.sql` é gerado automaticamente pelo addon de backup do Local.
