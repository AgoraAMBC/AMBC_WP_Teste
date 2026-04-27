<?php
/**
 * AMBC — Footer global (claro por padrão, escuro na página Notícias)
 *
 * @package HelloElementor
 */
if ( ! defined( 'ABSPATH' ) ) exit;

$instagram_url = get_option( 'ambc_instagram_url', '' );
$home_url      = esc_url( home_url( '/' ) );
$year          = date( 'Y' );

$use_dark     = is_singular( 'noticia' ) || is_post_type_archive( 'noticia' );
$footer_class = $use_dark ? 'ambc-footer ambc-footer--dark' : 'ambc-footer ambc-footer--light';
?>
<footer class="<?php echo esc_attr( $footer_class ); ?>" id="ambc-footer">

    <div class="ambc-footer__inner">

        <!-- Topo: brand + nav -->
        <div class="ambc-footer__top">

            <div class="ambc-footer__brand">
                <span class="ambc-footer__brand-label">AMBC</span>
                <h3 class="ambc-footer__brand-name"><?php echo esc_html( ambc_opt( 'footer_nome', 'Bairro Califórnia' ) ); ?></h3>
                <p class="ambc-footer__brand-desc">
                    <?php echo nl2br( esc_html( ambc_opt( 'footer_desc', "Associação de Moradores do\nBairro Califórnia – Nova Santa Rita/RS" ) ) ); ?>
                </p>
            </div>

            <nav class="ambc-footer__nav" aria-label="Links do rodapé">
                <a href="<?php echo $home_url; ?>">Início</a>
                <a href="<?php echo $home_url; ?>avisos">Mural de Avisos</a>
                <a href="<?php echo $home_url; ?>noticias">Notícias</a>
                <a href="<?php echo $home_url; ?>atas">Atas</a>
                <?php if ( $instagram_url ) : ?>
                <a href="<?php echo esc_url( $instagram_url ); ?>" target="_blank" rel="noopener">Instagram</a>
                <?php endif; ?>
            </nav>

        </div>

        <!-- Divisor -->
        <div class="ambc-footer__divider"></div>

        <!-- Rodapé: copyright + ícone social -->
        <div class="ambc-footer__bottom">
            <p>© <?php echo $year; ?> <?php echo esc_html( ambc_opt( 'footer_copy', 'AMBC – Bairro Califórnia. Todos os direitos reservados.' ) ); ?></p>

            <?php if ( $instagram_url ) : ?>
            <a href="<?php echo esc_url( $instagram_url ); ?>"
               class="ambc-footer__social"
               target="_blank" rel="noopener"
               aria-label="Instagram">
                <!-- Instagram icon -->
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.75"
                     stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="2" y="2" width="20" height="20" rx="5" ry="5"/>
                    <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/>
                    <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>
                </svg>
            </a>
            <?php endif; ?>
        </div>

    </div>

</footer>
<?php
