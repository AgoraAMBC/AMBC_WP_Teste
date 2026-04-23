<?php
/**
 * Template para exibição de um aviso individual
 *
 * @package HelloElementor
 */
if ( ! defined( 'ABSPATH' ) ) exit;

get_header();
?>

<div class="ambc-single-aviso">
<div class="ambc-single-aviso__inner">

    <?php while ( have_posts() ) : the_post();

        $urgente    = get_post_meta( get_the_ID(), 'aviso_urgente', true );
        $expiracao  = get_post_meta( get_the_ID(), 'aviso_data_expiracao', true );
        $termos     = get_the_terms( get_the_ID(), 'categoria-aviso' );
        $term_nome  = ( $termos && ! is_wp_error( $termos ) ) ? $termos[0]->name : '';

        // Mapa de classes de tag por categoria
        $tag_classes = [
            'Manutenção' => 'tag-man',
            'Eventos'    => 'tag-ev',
            'Segurança'  => 'tag-seg',
            'Assembleias'=> 'tag-ass',
        ];
        $tag_class = $tag_classes[ $term_nome ] ?? 'tag-seg';
    ?>

    <!-- Voltar -->
    <a href="<?php echo esc_url( home_url( '/avisos' ) ); ?>" class="ambc-single-aviso__back">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
             stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <polyline points="15 18 9 12 15 6"/>
        </svg>
        Voltar para Avisos
    </a>

    <article class="ambc-single-aviso__card">

        <!-- Header do card -->
        <div class="ambc-single-aviso__header">

            <div class="ambc-single-aviso__tags">
                <?php if ( $term_nome ) : ?>
                <span class="ambc-tag <?php echo esc_attr( $tag_class ); ?>" style="margin-bottom:0;">
                    <?php echo esc_html( $term_nome ); ?>
                </span>
                <?php endif; ?>

                <?php if ( $urgente ) : ?>
                <span class="ambc-tag tag-red" style="margin-bottom:0;">Urgente</span>
                <?php endif; ?>
            </div>

            <h1 class="ambc-single-aviso__title"><?php the_title(); ?></h1>

            <div class="ambc-single-aviso__meta">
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
                        <rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/>
                        <line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
                    </svg>
                    <?php echo get_the_date( 'd/m/Y' ); ?>
                </span>
                <?php if ( $expiracao ) : ?>
                <span class="ambc-single-aviso__meta-item ambc-single-aviso__meta-item--exp">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                    </svg>
                    Válido até <?php echo esc_html( date( 'd/m/Y', strtotime( $expiracao ) ) ); ?>
                </span>
                <?php endif; ?>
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
