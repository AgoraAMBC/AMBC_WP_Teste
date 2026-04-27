<?php
/**
 * Template Name: AMBC — Mural de Avisos
 *
 * @package HelloElementor
 */
if ( ! defined( 'ABSPATH' ) ) exit;

get_header();

$home_url   = esc_url( home_url( '/' ) );
$today      = date( 'Y-m-d' );

// Categoria ativa via URL (?categoria=slug)
$cat_ativa  = isset( $_GET['categoria'] ) ? sanitize_title( $_GET['categoria'] ) : '';
$paged      = max( 1, get_query_var( 'paged' ) ?: ( $_GET['pag'] ?? 1 ) );

// Taxonomia: buscar todas as categorias com contagem
$categorias = get_terms( [
    'taxonomy'   => 'categoria-aviso',
    'hide_empty' => false,
] );

// ── Query principal ──────────────────────────────────────────
$meta_expiracao = [
    'relation' => 'OR',
    [ 'key' => 'aviso_data_expiracao', 'value' => $today, 'compare' => '>=', 'type' => 'DATE' ],
    [ 'key' => 'aviso_data_expiracao', 'compare' => 'NOT EXISTS' ],
    [ 'key' => 'aviso_data_expiracao', 'value' => '' ],
];

$args = [
    'post_type'      => 'aviso',
    'posts_per_page' => 7,
    'paged'          => $paged,
    'post_status'    => 'publish',
    'meta_query'     => [ $meta_expiracao ],
];

if ( $cat_ativa ) {
    $args['tax_query'] = [ [
        'taxonomy' => 'categoria-aviso',
        'field'    => 'slug',
        'terms'    => $cat_ativa,
    ] ];
}

$query = new WP_Query( $args );

// Aviso em destaque (separado, sempre o 1º com destaque=1)
$destaque_query = new WP_Query( [
    'post_type'      => 'aviso',
    'posts_per_page' => 1,
    'post_status'    => 'publish',
    'no_found_rows'  => true,
    'meta_query'     => [
        'relation' => 'AND',
        [ 'key' => 'aviso_destaque', 'value' => '1' ],
        $meta_expiracao,
    ],
    'tax_query' => $cat_ativa ? [ [ 'taxonomy' => 'categoria-aviso', 'field' => 'slug', 'terms' => $cat_ativa ] ] : [],
] );

$destaque_id = 0;
if ( $destaque_query->have_posts() ) {
    $destaque_query->the_post();
    $destaque_id = get_the_ID();
    wp_reset_postdata();
}

// Helper: classe da tag por slug do termo
function ambc_tag_class( $post_id ) {
    $map = [
        'manutencao'  => 'tag-man',
        'manutenção'  => 'tag-man',
        'eventos'     => 'tag-ev',
        'seguranca'   => 'tag-seg',
        'segurança'   => 'tag-seg',
        'assembleias' => 'tag-ass',
    ];
    $termos = get_the_terms( $post_id, 'categoria-aviso' );
    if ( ! $termos || is_wp_error( $termos ) ) return 'tag-blue';
    $slug = sanitize_title( $termos[0]->name );
    return $map[ $slug ] ?? 'tag-blue';
}
?>

<!-- Cabeçalho da página -->
<div class="ambc-mural-header">
    <div class="ambc-mural-header__inner">
        <h1><?php echo esc_html( ambc_opt( 'mural_titulo', 'Mural de Avisos' ) ); ?></h1>
        <p><?php echo esc_html( ambc_opt( 'mural_desc', 'Fique por dentro dos comunicados, eventos e informações importantes do Bairro Califórnia.' ) ); ?></p>
    </div>
</div>

<!-- Corpo: sidebar + grid -->
<div class="ambc-mural-body">
    <div class="ambc-mural-body__inner">

        <!-- ── SIDEBAR ── -->
        <aside class="ambc-mural-sidebar">

            <p class="ambc-sidebar__label">Categorias</p>

            <ul class="ambc-sidebar__cats">
                <li>
                    <a href="<?php echo $home_url; ?>avisos"
                       class="ambc-cat-item <?php echo $cat_ativa === '' ? 'is-active' : ''; ?>">
                        <span>Todos</span>
                        <span class="ambc-cat-count"><?php echo wp_count_posts( 'aviso' )->publish; ?></span>
                    </a>
                </li>
                <?php if ( $categorias && ! is_wp_error( $categorias ) ) :
                    foreach ( $categorias as $cat ) :
                        $is_active = $cat_ativa === $cat->slug;
                ?>
                <li>
                    <a href="<?php echo esc_url( add_query_arg( 'categoria', $cat->slug, $home_url . 'avisos' ) ); ?>"
                       class="ambc-cat-item <?php echo $is_active ? 'is-active' : ''; ?>">
                        <span><?php echo esc_html( $cat->name ); ?></span>
                        <span class="ambc-cat-count"><?php echo $cat->count; ?></span>
                    </a>
                </li>
                <?php endforeach; endif; ?>
            </ul>

            <!-- Card emergência -->
            <?php $emergencia = get_option( 'ambc_emergencia', '' ); ?>
            <div class="ambc-emerg-card">
                <div class="ambc-emerg-card__icon">📢</div>
                <h4><?php echo esc_html( ambc_opt( 'emerg_card_titulo', 'Canal de Emergência' ) ); ?></h4>
                <p><?php echo esc_html( ambc_opt( 'emerg_card_desc', 'Em caso de situação urgente no bairro, entre em contato com a associação.' ) ); ?></p>
                <?php if ( $emergencia ) : ?>
                <a href="<?php echo esc_attr( $emergencia ); ?>" class="ambc-emerg-link">
                    Entrar em contato
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2.5"
                         stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polyline points="9 18 15 12 9 6"/>
                    </svg>
                </a>
                <?php endif; ?>
            </div>

        </aside>

        <!-- ── ÁREA PRINCIPAL ── -->
        <main class="ambc-mural-main">

            <?php if ( ! $query->have_posts() ) : ?>
                <p class="ambc-empty">Nenhum aviso encontrado<?php echo $cat_ativa ? ' nesta categoria' : ''; ?>.</p>

            <?php else : ?>

                <!-- Card destaque -->
                <?php if ( $destaque_id && $paged === 1 ) :
                    $urgente_d  = get_post_meta( $destaque_id, 'aviso_urgente', true );
                    $termos_d   = get_the_terms( $destaque_id, 'categoria-aviso' );
                    $termo_d    = $termos_d && ! is_wp_error( $termos_d ) ? $termos_d[0] : null;
                    $tag_class_d = ambc_tag_class( $destaque_id );
                ?>
                <article class="ambc-aviso-featured">
                    <div class="ambc-aviso-featured__img">
                        <?php if ( has_post_thumbnail( $destaque_id ) ) : ?>
                            <?php echo get_the_post_thumbnail( $destaque_id, 'large' ); ?>
                        <?php else : ?>
                            <svg width="64" height="64" viewBox="0 0 24 24" fill="none"
                                 stroke="#fff" stroke-width="1" opacity=".3" aria-hidden="true">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                <polyline points="14 2 14 8 20 8"/>
                            </svg>
                        <?php endif; ?>
                    </div>
                    <div class="ambc-aviso-featured__body">
                        <div class="ambc-aviso-featured__meta">
                            <?php if ( $urgente_d ) : ?>
                                <span class="ambc-tag tag-red">Urgente</span>
                            <?php elseif ( $termo_d ) : ?>
                                <span class="ambc-tag <?php echo esc_attr( $tag_class_d ); ?>">
                                    <?php echo esc_html( $termo_d->name ); ?>
                                </span>
                            <?php endif; ?>
                            <span class="ambc-aviso-date">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none"
                                     stroke="currentColor" stroke-width="2"
                                     stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                                    <line x1="16" y1="2" x2="16" y2="6"/>
                                    <line x1="8"  y1="2" x2="8"  y2="6"/>
                                    <line x1="3"  y1="10" x2="21" y2="10"/>
                                </svg>
                                <?php echo get_the_date( 'd/m/Y', $destaque_id ); ?>
                            </span>
                        </div>
                        <h2><?php echo get_the_title( $destaque_id ); ?></h2>
                        <p><?php echo wp_trim_words( get_the_excerpt( $destaque_id ) ?: get_post_field( 'post_content', $destaque_id ), 28, '…' ); ?></p>
                        <div class="ambc-aviso-featured__footer">
                            <div class="ambc-author-row">
                                <?php echo get_avatar( get_post_field( 'post_author', $destaque_id ), 32, '', '', [ 'class' => 'ambc-author-avatar__img' ] ); ?>
                                <div>
                                    <div class="ambc-author-name"><?php echo get_the_author_meta( 'display_name', get_post_field( 'post_author', $destaque_id ) ); ?></div>
                                    <div class="ambc-author-time"><?php echo human_time_diff( get_post_time( 'U', false, $destaque_id ), current_time( 'timestamp' ) ) . ' atrás'; ?></div>
                                </div>
                            </div>
                            <a href="<?php echo get_permalink( $destaque_id ); ?>" class="ambc-ler-link">
                                Ler aviso
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                     stroke="currentColor" stroke-width="2.5"
                                     stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <polyline points="9 18 15 12 9 6"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </article>
                <?php endif; ?>

                <!-- Grid de avisos normais -->
                <div class="ambc-avisos-grid">
                    <?php while ( $query->have_posts() ) : $query->the_post();
                        if ( get_the_ID() === $destaque_id && $paged === 1 ) continue;
                        $urgente   = get_post_meta( get_the_ID(), 'aviso_urgente', true );
                        $termos    = get_the_terms( get_the_ID(), 'categoria-aviso' );
                        $termo     = $termos && ! is_wp_error( $termos ) ? $termos[0] : null;
                        $tag_class = ambc_tag_class( get_the_ID() );
                    ?>
                    <article class="ambc-aviso-card">
                        <?php if ( $urgente ) : ?>
                            <span class="ambc-tag tag-red">Urgente</span>
                        <?php elseif ( $termo ) : ?>
                            <span class="ambc-tag <?php echo esc_attr( $tag_class ); ?>">
                                <?php echo esc_html( $termo->name ); ?>
                            </span>
                        <?php endif; ?>

                        <h3><?php the_title(); ?></h3>
                        <p><?php echo wp_trim_words( get_the_excerpt() ?: get_the_content(), 18, '…' ); ?></p>

                        <div class="ambc-aviso-card__footer">
                            <span class="ambc-posted-by"><?php echo get_the_date( 'd/m/Y' ); ?></span>
                            <a href="<?php the_permalink(); ?>" class="ambc-ler-link">
                                Ler
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none"
                                     stroke="currentColor" stroke-width="2.5"
                                     stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <polyline points="9 18 15 12 9 6"/>
                                </svg>
                            </a>
                        </div>
                    </article>
                    <?php endwhile; wp_reset_postdata(); ?>
                </div>

                <!-- Paginação -->
                <?php if ( $query->max_num_pages > 1 ) : ?>
                <nav class="ambc-paginacao" aria-label="Navegação entre páginas">
                    <?php
                    $current = $paged;
                    $total   = $query->max_num_pages;
                    for ( $i = 1; $i <= $total; $i++ ) :
                        $url = add_query_arg( array_filter( [ 'categoria' => $cat_ativa, 'pag' => $i > 1 ? $i : null ] ), $home_url . 'avisos' );
                    ?>
                    <a href="<?php echo esc_url( $url ); ?>"
                       class="ambc-pg-btn <?php echo $i === (int) $current ? 'is-active' : ''; ?>"
                       <?php echo $i === (int) $current ? 'aria-current="page"' : ''; ?>>
                        <?php echo $i; ?>
                    </a>
                    <?php endfor; ?>
                </nav>
                <?php endif; ?>

            <?php endif; ?>

        </main>

    </div>
</div>

<?php get_footer(); ?>
