<?php
/**
 * Template para exibição de uma ata individual
 *
 * @package HelloElementor
 */
if ( ! defined( 'ABSPATH' ) ) exit;

get_header();
?>

<div class="ambc-single-aviso ambc-single-ata">
<div class="ambc-single-aviso__inner">

    <?php while ( have_posts() ) : the_post();

        $data_reuniao = get_post_meta( get_the_ID(), 'ata_data_reuniao', true );
        $tipo         = get_post_meta( get_the_ID(), 'ata_tipo', true );
        $arquivo      = get_post_meta( get_the_ID(), 'ata_arquivo', true );
        $tipo_label   = $tipo === 'extraordinaria' ? 'Extraordinária' : 'Ordinária';
        $tipo_class   = $tipo === 'extraordinaria' ? 'tipo-ext' : 'tipo-ord';
        $data_fmt     = $data_reuniao ? date_i18n( 'd/m/Y', strtotime( $data_reuniao ) ) : '';
    ?>

    <!-- Voltar -->
    <a href="<?php echo esc_url( home_url( '/atas' ) ); ?>" class="ambc-single-aviso__back">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
             stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <polyline points="15 18 9 12 15 6"/>
        </svg>
        Voltar para Atas
    </a>

    <article class="ambc-single-aviso__card">

        <!-- Header -->
        <div class="ambc-single-aviso__header">

            <div class="ambc-single-aviso__tags">
                <span class="ambc-ata-tipo <?php echo esc_attr( $tipo_class ); ?>">
                    <?php echo $tipo_label; ?>
                </span>
            </div>

            <h1 class="ambc-single-aviso__title"><?php the_title(); ?></h1>

            <div class="ambc-single-aviso__meta">
                <?php if ( $data_fmt ) : ?>
                <span class="ambc-single-aviso__meta-item">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="4" width="18" height="18" rx="2"/>
                        <line x1="16" y1="2" x2="16" y2="6"/>
                        <line x1="8"  y1="2" x2="8"  y2="6"/>
                        <line x1="3"  y1="10" x2="21" y2="10"/>
                    </svg>
                    Reunião em <?php echo $data_fmt; ?>
                </span>
                <?php endif; ?>
                <span class="ambc-single-aviso__meta-item">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <polyline points="14 2 14 8 20 8"/>
                    </svg>
                    Publicado em <?php echo get_the_date( 'd/m/Y' ); ?>
                </span>
            </div>

        </div>

        <!-- Área de download -->
        <?php if ( $arquivo ) : ?>
        <div class="ambc-single-ata__pdf">
            <div class="ambc-single-ata__pdf-info">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none"
                     stroke="var(--accent)" stroke-width="1.5"
                     stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                    <line x1="16" y1="13" x2="8" y2="13"/>
                    <line x1="16" y1="17" x2="8" y2="17"/>
                    <polyline points="10 9 9 9 8 9"/>
                </svg>
                <div>
                    <p class="ambc-single-ata__pdf-label">Documento oficial da ata</p>
                    <p class="ambc-single-ata__pdf-sub">Formato PDF</p>
                </div>
            </div>
            <a href="<?php echo esc_url( $arquivo ); ?>"
               class="ambc-single-ata__pdf-btn"
               target="_blank" rel="noopener">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                    <polyline points="7 10 12 15 17 10"/>
                    <line x1="12" y1="15" x2="12" y2="3"/>
                </svg>
                Baixar PDF
            </a>
        </div>
        <?php endif; ?>

        <!-- Conteúdo (observações opcionais) -->
        <?php if ( get_the_content() ) : ?>
        <div class="ambc-single-aviso__content">
            <?php the_content(); ?>
        </div>
        <?php endif; ?>

    </article>

    <?php endwhile; ?>

</div>
</div>

<?php get_footer(); ?>
