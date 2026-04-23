# Estado do Projeto Ágora — Portal AMBC

> Leia este arquivo no início de uma nova sessão para retomar de onde parou.

---

## O que está funcionando

| Página | Template | Status |
|--------|----------|--------|
| Início | `page-templates/page-home.php` | Criado — verificar se está como página inicial estática |
| Mural de Avisos | `page-templates/page-mural.php` | ✅ Funcionando |
| Notícias | `page-templates/page-noticias.php` | ✅ Funcionando |
| Atas | `page-templates/page-atas.php` | Criado — **usuário ainda não criou a página no WP-Admin** |

- **Plugin** `ambc-core` — ativo, registra CPTs (aviso, noticia, ata), meta boxes, flush de permalinks
- **Header** — navbar AMBC com logo, links e botão Área de Gestão
- **Footer** — versão light (padrão) e dark (em páginas de notícia individual)
- **CSS** — `assets/css/ambc.css` com todas as variáveis e estilos

---

## Próximo passo imediato

**Criar a página de Atas no WP-Admin:**
1. Páginas → Adicionar Nova
2. Título: `Atas`
3. Modelo: **"AMBC — Atas"**
4. Publicar
5. Criar uma ata de teste em Atas → Adicionar Nova (preencher data, tipo e fazer upload de PDF)

---

## Pendente

- [ ] Confirmar que a página Início está configurada como página inicial estática (Configurações → Leitura)
- [ ] Revisar `single-aviso.php` e `single-noticia.php` (existem mas não foram revisados)
- [ ] Tarefa 9 — Revisão completa de responsividade mobile
- [ ] Tarefa 10 — README do projeto

---

## Decisões tomadas

- Todas as atas são **públicas** — atas restritas ficam no sistema de gestão separado
- Usar **page-templates** (não archive templates) para evitar conflito de URL com páginas WordPress
- Não usar child theme — editar `hello-elementor` diretamente (ambiente de testes)
- URL da área de gestão ainda não definida — configurar em WP-Admin → Configurações → AMBC

---

## Arquivos principais

```
app/public/wp-content/
  plugins/ambc-core/ambc-core.php          ← plugin principal
  themes/hello-elementor/
    assets/css/ambc.css                    ← todos os estilos
    template-parts/dynamic-header.php     ← navbar
    template-parts/dynamic-footer.php     ← footer
    page-templates/
      page-home.php                        ← template página inicial
      page-mural.php                       ← template mural de avisos
      page-noticias.php                    ← template notícias
      page-atas.php                        ← template atas (novo)
    single-aviso.php                       ← página individual de aviso
    single-noticia.php                     ← página individual de notícia
```
