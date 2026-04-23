<?php
/**
 * Template de arquivo do CPT: ata
 *
 * @package HelloElementor
 */
if ( ! defined( 'ABSPATH' ) ) exit;

get_header();

$paged      = max( 1, get_query_var( 'paged' ) );
$filtro_ano = isset( $_GET['ano'] )  ? (int) $_GET['ano']            : '';
$filtro_tipo = isset( $_GET['tipo'] ) ? sanitize_text_field( $_GET['tipo'] ) : '';

$args = [
    'post_type'      => 'ata',
    'posts_per_page' => 20,
    'paged'          => $paged,
    'post_status'    => 'publish',
    'meta_key'       => 'ata_data_reuniao',
    'orderby'        => 'meta_value',
    'order'          => 'DESC',
];

if ( $filtro_tipo ) {
    $args['meta_query'] = [ [ 'key' => 'ata_tipo', 'value' => $filtro_tipo ] ];
}

$query = new WP_Query( $args );

// Anos disponíveis para o filtro
global $wpdb;
$anos_raw = $wpdb->get_col(
    "SELECT DISTINCT YEAR(meta_value) FROM {$wpdb->postmeta}
     INNER JOIN {$wpdb->posts} ON {$wpdb->posts}.ID = {$wpdb->postmeta}.post_id
     WHERE meta_key = 'ata_data_reuniao'
     AND post_status = 'publish'
     AND post_type = 'ata'
     ORDER BY YEAR(meta_value) DESC"
);
?>

<!-- ── CABEÇALHO ── -->
<div class="ambc-atas-header">
    <div class="ambc-atas-header__inner">
        <h1>Atas e Transparência</h1>
        <p>Acesse os registros oficiais das reuniões da Associação de Moradores do Bairro Califórnia.<br>
           Nosso compromisso é com a transparência e participação de todos os associados.</p>
    </div>
</div>

<!-- ── CORPO ── -->
<div class="ambc-atas-body">
    <div class="ambc-atas-layout">

        <!-- TABELA DE ATAS -->
        <main class="ambc-atas-main">

            <!-- Filtros -->
            <div class="ambc-atas-filters">
                <form method="get" class="ambc-atas-filters__form">
                    <!-- Busca -->
                    <div class="ambc-atas-search">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="8"/>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                        </svg>
                        <input type="search" name="s"
                               placeholder="Buscar ata…"
                               value="<?php echo esc_attr( get_search_query() ); ?>">
                    </div>

                    <!-- Filtro tipo -->
                    <select name="tipo" class="ambc-filter-sel" onchange="this.form.submit()">
                        <option value="">Todos os tipos</option>
                        <option value="ordinaria"      <?php selected( $filtro_tipo, 'ordinaria' ); ?>>Ordinária</option>
                        <option value="extraordinaria" <?php selected( $filtro_tipo, 'extraordinaria' ); ?>>Extraordinária</option>
                    </select>

                    <!-- Filtro ano -->
                    <?php if ( $anos_raw ) : ?>
                    <select name="ano" class="ambc-filter-sel" onchange="this.form.submit()">
                        <option value="">Todos os anos</option>
                        <?php foreach ( $anos_raw as $ano ) : ?>
                        <option value="<?php echo $ano; ?>" <?php selected( $filtro_ano, $ano ); ?>>
                            <?php echo $ano; ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                    <?php endif; ?>
                </form>
            </div>

            <!-- Tabela -->
            <div class="ambc-atas-table">
                <div class="ambc-atas-thead">
                    <span>Documento</span>
                    <span>Data</span>
                    <span>Tipo</span>
                    <span>Ações</span>
                </div>

                <?php if ( ! $query->have_posts() ) : ?>
                    <p class="ambc-empty" style="padding:28px 24px;">Nenhuma ata encontrada.</p>
                <?php else :
                    while ( $query->have_posts() ) : $query->the_post();
                        $data_reuniao = get_post_meta( get_the_ID(), 'ata_data_reuniao', true );
                        $tipo         = get_post_meta( get_the_ID(), 'ata_tipo', true );
                        $arquivo      = get_post_meta( get_the_ID(), 'ata_arquivo', true );
                        $tipo_label   = $tipo === 'extraordinaria' ? 'Extraordinária' : 'Ordinária';
                        $tipo_class   = $tipo === 'extraordinaria' ? 'tipo-ext' : 'tipo-ord';
                        $data_fmt     = $data_reuniao ? date_i18n( 'd/m/Y', strtotime( $data_reuniao ) ) : '—';
                ?>
                <div class="ambc-ata-row">
                    <a class="ambc-ata-row__link" href="<?php the_permalink(); ?>" aria-label="<?php the_title_attribute(); ?>"></a>
                    <div class="ambc-ata-doc">
                        <div class="ambc-ata-doc-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                                 stroke="var(--accent)" stroke-width="1.75"
                                 stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                <polyline points="14 2 14 8 20 8"/>
                                <line x1="16" y1="13" x2="8" y2="13"/>
                                <line x1="16" y1="17" x2="8" y2="17"/>
                                <polyline points="10 9 9 9 8 9"/>
                            </svg>
                        </div>
                        <div>
                            <div class="ambc-ata-doc-title"><?php the_title(); ?></div>
                            <div class="ambc-ata-doc-desc">Reunião de <?php echo $data_fmt; ?></div>
                        </div>
                    </div>

                    <div class="ambc-ata-date"><?php echo $data_fmt; ?></div>

                    <div>
                        <span class="ambc-ata-tipo <?php echo esc_attr( $tipo_class ); ?>">
                            <?php echo $tipo_label; ?>
                        </span>
                    </div>

                    <div class="ambc-ata-actions">
                        <?php if ( $arquivo ) : ?>
                            <a href="<?php echo esc_url( $arquivo ); ?>"
                               class="ambc-pdf-btn"
                               target="_blank" rel="noopener">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                     stroke="currentColor" stroke-width="2"
                                     stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                    <polyline points="14 2 14 8 20 8"/>
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                    <polyline points="7 10 12 15 17 10"/>
                                    <line x1="12" y1="15" x2="12" y2="3"/>
                                </svg>
                                PDF
                            </a>
                        <?php else : ?>
                            <span class="ambc-pdf-btn ambc-pdf-btn--empty">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                     stroke="currentColor" stroke-width="2"
                                     stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                    <polyline points="14 2 14 8 20 8"/>
                                </svg>
                                Sem PDF
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endwhile; wp_reset_postdata(); endif; ?>
            </div>

            <!-- Paginação -->
            <?php if ( $query->max_num_pages > 1 ) : ?>
            <nav class="ambc-paginacao" aria-label="Páginas" style="margin-top:28px;">
                <?php for ( $i = 1; $i <= $query->max_num_pages; $i++ ) : ?>
                <a href="<?php echo esc_url( get_pagenum_link( $i ) ); ?>"
                   class="ambc-pg-btn <?php echo $i === $paged ? 'is-active' : ''; ?>"
                   <?php echo $i === $paged ? 'aria-current="page"' : ''; ?>>
                    <?php echo $i; ?>
                </a>
                <?php endfor; ?>
            </nav>
            <?php endif; ?>

        </main>

        <!-- CARD LATERAL -->
        <aside class="ambc-atas-sidebar">
            <div class="ambc-compromisso">
                <h3>Compromisso com o Morador</h3>
                <p>A AMBC publica todas as atas de reuniões para garantir total transparência na gestão do Bairro Califórnia. Cada decisão tomada em assembleia está registrada aqui.</p>
                <div class="ambc-compromisso__feature">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                         stroke="var(--accent)" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polyline points="20 6 9 17 4 12"/>
                    </svg>
                    <span>Atas publicadas em até 15 dias</span>
                </div>
                <div class="ambc-compromisso__feature">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                         stroke="var(--accent)" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polyline points="20 6 9 17 4 12"/>
                    </svg>
                    <span>Documentos em formato PDF</span>
                </div>
                <div class="ambc-compromisso__feature">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                         stroke="var(--accent)" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polyline points="20 6 9 17 4 12"/>
                    </svg>
                    <span>Histórico completo disponível</span>
                </div>

            </div>
        </aside>

    </div>
</div>

<?php get_footer(); ?>
