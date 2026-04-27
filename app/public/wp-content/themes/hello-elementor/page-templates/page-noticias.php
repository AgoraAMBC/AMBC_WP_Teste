<?php
/**
 * Template Name: AMBC — Notícias
 *
 * @package HelloElementor
 */
if ( ! defined( 'ABSPATH' ) ) exit;

get_header();

$home_url = esc_url( home_url( '/' ) );
$paged    = max( 1, get_query_var( 'paged' ) ?: ( isset( $_GET['pag'] ) ? (int) $_GET['pag'] : 1 ) );

$query = new WP_Query( [
    'post_type'      => 'noticia',
    'posts_per_page' => 7,
    'paged'          => $paged,
    'post_status'    => 'publish',
] );

$recentes = new WP_Query( [
    'post_type'      => 'noticia',
    'posts_per_page' => 5,
    'post_status'    => 'publish',
    'no_found_rows'  => true,
] );

$gradients = [
    'linear-gradient(180deg,#1a3a5a,#2a5a8a)',
    'linear-gradient(135deg,#5a9a6a,#3a7a4a)',
    'linear-gradient(135deg,#b87a4a,#9a5a3a)',
    'linear-gradient(135deg,#5a7ab8,#3a5a9a)',
    'linear-gradient(135deg,#9a5a7a,#7a3a5a)',
    'linear-gradient(135deg,#7a9a5a,#5a7a3a)',
];
$gi = 0;
?>

<!-- ── CABEÇALHO ── -->
<div class="ambc-not-header">
    <div class="ambc-not-header__inner">
        <p class="ambc-not-label"><?php echo esc_html( ambc_opt( 'noticias_label', 'Informativo Comunitário' ) ); ?></p>
        <h1 class="ambc-not-h1"><?php echo esc_html( ambc_opt( 'noticias_titulo', 'O que acontece no nosso' ) ); ?> <span><?php echo esc_html( ambc_opt( 'noticias_titulo_span', 'Bairro.' ) ); ?></span></h1>
    </div>
</div>

<!-- ── CORPO ── -->
<div class="ambc-not-body">
    <div class="ambc-not-layout">

        <!-- COLUNA PRINCIPAL -->
        <main class="ambc-not-main">

            <?php if ( ! $query->have_posts() ) : ?>
                <p class="ambc-empty">Nenhuma notícia publicada ainda.</p>

            <?php else :
                $is_first = true;
                $cards    = [];

                // Separar destaque dos cards normais
                while ( $query->have_posts() ) : $query->the_post();
                    $id      = get_the_ID();
                    $resumo  = get_post_meta( $id, 'noticia_resumo', true )
                               ?: wp_trim_words( get_the_excerpt() ?: get_the_content(), 22, '…' );
                    $has_img = has_post_thumbnail();
                    $grad    = $gradients[ $gi % count( $gradients ) ]; $gi++;

                    if ( $is_first && $paged === 1 ) :
                        $is_first = false;
                ?>

                <!-- Card Destaque -->
                <article class="ambc-not-featured">
                    <div class="ambc-not-feat-img zoom-wrap" style="background:<?php echo $grad; ?>">
                        <?php if ( $has_img ) : ?>
                            <?php the_post_thumbnail( 'large' ); ?>
                        <?php else : ?>
                            <svg width="64" height="64" viewBox="0 0 24 24" fill="none"
                                 stroke="#fff" stroke-width="1" opacity=".25" aria-hidden="true">
                                <rect x="3" y="3" width="18" height="18" rx="2"/>
                                <circle cx="8.5" cy="8.5" r="1.5"/>
                                <polyline points="21 15 16 10 5 21"/>
                            </svg>
                        <?php endif; ?>
                        <span class="ambc-destaque-tag">Destaque</span>
                    </div>
                    <div class="ambc-not-feat-body">
                        <p class="ambc-not-cat-date"><?php the_date( 'd \d\e F, Y' ); ?></p>
                        <h2><?php the_title(); ?></h2>
                        <p><?php echo esc_html( $resumo ); ?></p>
                        <a href="<?php the_permalink(); ?>" class="ambc-ler-btn">
                            Ler notícia completa
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="2.5"
                                 stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polyline points="9 18 15 12 9 6"/>
                            </svg>
                        </a>
                    </div>
                </article>

                <!-- Abre grid de cards normais -->
                <div class="ambc-not-small-grid">

                    <?php else : // cards normais ?>

                    <article class="ambc-not-card">
                        <div class="ambc-not-card-img" style="background:<?php echo $grad; ?>">
                            <?php if ( $has_img ) : ?>
                                <div class="zoom-wrap"><?php the_post_thumbnail( 'medium' ); ?></div>
                            <?php else : ?>
                                <svg width="36" height="36" viewBox="0 0 24 24" fill="none"
                                     stroke="#fff" stroke-width="1" opacity=".3" aria-hidden="true">
                                    <rect x="3" y="3" width="18" height="18" rx="2"/>
                                    <circle cx="8.5" cy="8.5" r="1.5"/>
                                    <polyline points="21 15 16 10 5 21"/>
                                </svg>
                            <?php endif; ?>
                        </div>
                        <div class="ambc-not-card-body">
                            <p class="ambc-not-cat-sm">Notícia</p>
                            <h4><?php the_title(); ?></h4>
                            <p><?php echo esc_html( wp_trim_words( $resumo, 14, '…' ) ); ?></p>
                        </div>
                        <a href="<?php the_permalink(); ?>" class="ambc-not-card-link" aria-label="Ler: <?php the_title_attribute(); ?>"></a>
                    </article>

                    <?php endif; endwhile; wp_reset_postdata(); ?>

                </div><!-- /.ambc-not-small-grid -->

                <!-- Paginação -->
                <?php if ( $query->max_num_pages > 1 ) : ?>
                <nav class="ambc-paginacao" aria-label="Páginas">
                    <?php for ( $i = 1; $i <= $query->max_num_pages; $i++ ) :
                        $url = add_query_arg( [ 'pag' => $i > 1 ? $i : false ], get_permalink() );
                    ?>
                    <a href="<?php echo esc_url( $url ); ?>"
                       class="ambc-pg-btn <?php echo $i === $paged ? 'is-active' : ''; ?>"
                       <?php echo $i === $paged ? 'aria-current="page"' : ''; ?>>
                        <?php echo $i; ?>
                    </a>
                    <?php endfor; ?>
                </nav>
                <?php endif; ?>

            <?php endif; ?>

        </main>

        <!-- SIDEBAR -->
        <aside class="ambc-not-sidebar">

            <!-- Busca -->
            <div class="ambc-search-box">
                <p class="ambc-search-label">Buscar</p>
                <form class="ambc-search-input" role="search" method="get"
                      action="<?php echo esc_url( home_url( '/' ) ); ?>">
                    <input type="hidden" name="post_type" value="noticia">
                    <input type="search" name="s"
                           placeholder="Buscar notícias…"
                           value="<?php echo esc_attr( get_search_query() ); ?>"
                           aria-label="Buscar notícias">
                    <button type="submit" aria-label="Buscar">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="8"/>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                        </svg>
                    </button>
                </form>
            </div>

            <!-- Newsletter navy -->
            <div class="ambc-newsletter-card">
                <h3><?php echo esc_html( ambc_opt( 'newsletter_titulo', 'Fique por dentro do Bairro' ) ); ?></h3>
                <p><?php echo esc_html( ambc_opt( 'newsletter_desc', 'Receba as principais notícias e avisos diretamente no seu e-mail.' ) ); ?></p>
                <input type="email" class="ambc-nl-input" placeholder="Seu melhor e-mail">
                <button class="ambc-nl-btn">Inscrever-se agora</button>
            </div>

            <!-- Notícias recentes -->
            <?php if ( $recentes->have_posts() ) : ?>
            <div class="ambc-cats-box">
                <h4>Notícias Recentes</h4>
                <?php while ( $recentes->have_posts() ) : $recentes->the_post(); ?>
                <a href="<?php the_permalink(); ?>" class="ambc-cat-row-link">
                    <span><?php the_title(); ?></span>
                    <span class="ambc-cat-num"><?php the_date( 'd/m' ); ?></span>
                </a>
                <?php endwhile; wp_reset_postdata(); ?>
            </div>
            <?php endif; ?>

            <!-- Emergência -->
            <?php $emergencia = get_option( 'ambc_emergencia', '' ); ?>
            <?php if ( $emergencia ) : ?>
            <div class="ambc-emerg-box">
                <h4>Contatos Úteis</h4>
                <div class="ambc-emerg-item">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                         stroke="var(--accent)" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 13 19.79 19.79 0 0 1 3.07 4.18 2 2 0 0 1 5 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L9.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 23 17z"/>
                    </svg>
                    <div class="ambc-emerg-item__text">
                        <h5>Canal de Emergência</h5>
                        <a href="<?php echo esc_attr( $emergencia ); ?>">Entrar em contato</a>
                    </div>
                </div>
            </div>
            <?php endif; ?>

        </aside>

    </div><!-- /.ambc-not-layout -->
</div><!-- /.ambc-not-body -->

<?php get_footer(); ?>
