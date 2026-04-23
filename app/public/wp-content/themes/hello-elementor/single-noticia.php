<?php
/**
 * Template para exibição de uma notícia individual
 *
 * @package HelloElementor
 */
if ( ! defined( 'ABSPATH' ) ) exit;

get_header();
?>

<div class="ambc-single-not">
<div class="ambc-single-not__inner">

    <?php while ( have_posts() ) : the_post();
        $resumo = get_post_meta( get_the_ID(), 'noticia_resumo', true );
    ?>

    <!-- Voltar -->
    <a href="<?php echo esc_url( home_url( '/noticias' ) ); ?>" class="ambc-single-aviso__back">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
             stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <polyline points="15 18 9 12 15 6"/>
        </svg>
        Voltar para Notícias
    </a>

    <article class="ambc-single-not__card">

        <!-- Imagem de destaque -->
        <?php if ( has_post_thumbnail() ) : ?>
        <div class="ambc-single-not__img">
            <?php the_post_thumbnail( 'large' ); ?>
        </div>
        <?php endif; ?>

        <!-- Header -->
        <div class="ambc-single-not__header">
            <p class="ambc-not-cat-date">
                <?php
                $cats = get_the_category();
                if ( $cats ) echo esc_html( $cats[0]->name ) . ' · ';
                echo get_the_date( 'd \d\e F\, Y' );
                ?>
            </p>
            <h1 class="ambc-single-not__title"><?php the_title(); ?></h1>
            <?php if ( $resumo ) : ?>
            <p class="ambc-single-not__resumo"><?php echo esc_html( $resumo ); ?></p>
            <?php endif; ?>
            <div class="ambc-single-not__meta">
                <span class="ambc-single-aviso__meta-item">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/>
                    </svg>
                    <?php the_author(); ?>
                </span>
                <span class="ambc-single-aviso__meta-item">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="4" width="18" height="18" rx="2"/>
                        <line x1="16" y1="2" x2="16" y2="6"/>
                        <line x1="8" y1="2" x2="8" y2="6"/>
                        <line x1="3" y1="10" x2="21" y2="10"/>
                    </svg>
                    <?php echo get_the_date( 'd/m/Y' ); ?>
                </span>
            </div>
        </div>

        <!-- Conteúdo -->
        <div class="ambc-single-aviso__content">
            <?php the_content(); ?>
        </div>

    </article>

    <?php endwhile; ?>

</div>
</div>

<?php get_footer(); ?>
