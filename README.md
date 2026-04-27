# Portal AMBC — Bairro Califórnia

Site oficial da Associação de Moradores do Bairro Califórnia (Nova Santa Rita/RS), desenvolvido em WordPress com tema Hello Elementor customizado.

---

## Índice

1. [Para a Diretoria — Como usar o portal](#para-a-diretoria)
   - [Publicar um Aviso](#publicar-um-aviso)
   - [Publicar uma Notícia](#publicar-uma-notícia)
   - [Publicar uma Ata](#publicar-uma-ata)
   - [Configurações gerais](#configurações-gerais)
2. [Para Desenvolvedores — Estrutura técnica](#para-desenvolvedores)
   - [Ambiente](#ambiente)
   - [Arquitetura](#arquitetura)
   - [Arquivos principais](#arquivos-principais)
   - [Custom Post Types](#custom-post-types)
   - [Como rodar localmente](#como-rodar-localmente)

---

## Para a Diretoria

### Publicar um Aviso

Avisos aparecem no **Mural de Avisos** do site.

1. No painel do WordPress, clique em **Avisos → Adicionar Novo**
2. Preencha o **título** do aviso
3. No editor, escreva o **conteúdo** completo
4. No painel lateral **"Configurações do Aviso"**:
   - ☑ **Destaque na página inicial** — exibe o aviso como card em evidência no mural
   - ☑ **Urgente (badge vermelho)** — adiciona um selo vermelho "URGENTE" no card
   - **Data de expiração** — após essa data o aviso some automaticamente do site
5. Em **Categoria** (painel lateral), selecione uma das categorias:
   - Manutenção, Eventos, Segurança ou Assembleias
6. Clique em **Publicar**

> **Dica:** Apenas um aviso deve estar marcado como "Destaque" por vez. Se marcar mais de um, o mais recente aparece em destaque.

---

### Publicar uma Notícia

Notícias aparecem na página **Notícias** do site.

1. No painel do WordPress, clique em **Notícias → Adicionar Nova**
2. Preencha o **título** da notícia
3. No editor, escreva o **conteúdo** completo
4. No painel lateral, adicione uma **Imagem destacada** (recomendado: 1200×700px)
5. No painel **"Resumo da Notícia"** (abaixo do editor):
   - Escreva um resumo curto (1–2 frases) que aparecerá nos cards da listagem
6. Clique em **Publicar**

> **Dica:** A notícia mais recente aparece automaticamente como card de destaque no topo da página.

---

### Publicar uma Ata

Atas aparecem na página **Atas e Transparência** do site.

1. No painel do WordPress, clique em **Atas → Adicionar Nova**
2. Preencha o **título** (ex.: *Ata de Reunião Ordinária — Março 2025*)
3. No painel **"Dados da Ata"** (abaixo do título):
   - **Data da reunião** — selecione a data no calendário
   - **Tipo** — escolha entre *Ordinária* ou *Extraordinária*
   - **PDF da Ata** — clique em **Selecionar PDF**, faça upload do arquivo e clique em "Usar este arquivo"
4. Clique em **Publicar**

> **Atenção:** Todas as atas publicadas aqui são **públicas**. Documentos restritos devem ser gerenciados pelo sistema de gestão interno.

---

### Configurações Gerais

Em **Configurações → AMBC** no painel do WordPress:

| Campo | O que faz |
|-------|-----------|
| URL — Área de Gestão | Destino do botão "Área de Gestão" no cabeçalho do site |
| Canal de Emergência | Link ou telefone exibido no Mural e na página de Notícias |
| URL do Instagram | Link para o perfil do Instagram da AMBC |

---

## Para Desenvolvedores

### Ambiente

| Item | Valor |
|------|-------|
| Plataforma | Local by Flywheel |
| PHP | 8.x |
| Banco de dados | MySQL — usuário `root`, banco `local` |
| `WP_ENVIRONMENT_TYPE` | `local` |
| Debug | Desativado por padrão (`WP_DEBUG = false`) |

Para ativar debug temporariamente, edite `app/public/wp-config.php`:

```php
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true ); // gera app/public/wp-content/debug.log
```

### Arquitetura

- **Page builder:** Elementor + Elementor Pro
- **Tema ativo:** `hello-elementor` (v3.4.7) — editado diretamente (sem child theme)
- **Plugin principal:** `ambc-core` — registra CPTs, taxonomias, meta boxes e configurações

### Arquivos Principais

```
app/public/
  wp-config.php

  wp-content/
    plugins/
      ambc-core/
        ambc-core.php                ← plugin principal (CPTs, meta boxes, settings)

    themes/
      hello-elementor/
        assets/css/ambc.css          ← todos os estilos do portal
        template-parts/
          dynamic-header.php         ← navbar com hamburguer mobile
          dynamic-footer.php         ← footer (light/dark condicional)
        page-templates/
          page-home.php              ← template: Página Inicial
          page-mural.php             ← template: Mural de Avisos
          page-noticias.php          ← template: Notícias
          page-atas.php              ← template: Atas e Transparência
        single-aviso.php             ← página individual de aviso
        single-noticia.php           ← página individual de notícia
        single-ata.php               ← página individual de ata

  sql/
    local.sql                        ← dump atual do banco
```

### Custom Post Types

Registrados pelo plugin `ambc-core`:

#### `aviso`
| Meta | Tipo | Descrição |
|------|------|-----------|
| `aviso_destaque` | boolean | Card em destaque no mural |
| `aviso_urgente` | boolean | Badge vermelho "URGENTE" |
| `aviso_data_expiracao` | string (YYYY-MM-DD) | Expiração automática |

**Taxonomia:** `categoria-aviso` — Manutenção, Eventos, Segurança, Assembleias

#### `noticia`
| Meta | Tipo | Descrição |
|------|------|-----------|
| `noticia_resumo` | string | Subtítulo nos cards |

#### `ata`
| Meta | Tipo | Descrição |
|------|------|-----------|
| `ata_data_reuniao` | string (YYYY-MM-DD) | Data da reunião |
| `ata_tipo` | string | `ordinaria` ou `extraordinaria` |
| `ata_arquivo` | string (URL) | URL do PDF na biblioteca de mídia |

### Como Rodar Localmente

1. Instale o [Local by Flywheel](https://localwp.com/)
2. Clone o repositório na pasta de sites do Local
3. Importe o banco via WP-CLI:
   ```bash
   wp db import app/sql/local.sql
   ```
4. Acesse `http://ambc-cloude.local` no navegador
5. Painel admin: `http://ambc-cloude.local/wp-admin`

### Backup do Banco

```bash
wp db export app/sql/local.sql
```

### Paleta de Cores

| Variável CSS | Valor | Uso |
|---|---|---|
| `--navy` | `#0d2137` | Cor principal, textos, botões |
| `--blue` | `#1a4a6e` | Hover de botões |
| `--accent` | `#1e6fa8` | Links, destaques, ícones |
| `--light-blue` | `#e8f0f7` | Fundos de cards |
| `--bg` | `#f0f4f8` | Fundo geral das páginas |
| `--muted` | `#5a7a94` | Textos secundários |
| `--pink` | `#e91e8c` | Botão Instagram |

### Tipografia

- **Títulos:** Sora (Google Fonts) — pesos 300–800
- **Corpo/UI:** Inter (Google Fonts) — pesos 400, 500, 600
