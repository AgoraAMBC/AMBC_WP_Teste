<?php
/**
 * AMBC — Header global
 *
 * @package HelloElementor
 */
if ( ! defined( 'ABSPATH' ) ) exit;

if ( ! hello_get_header_display() ) return;

$gestao_url = get_option( 'ambc_gestao_url', '#' );
$home_url   = esc_url( home_url( '/' ) );
?>
<header class="ambc-navbar" id="ambc-header">
<div class="ambc-navbar__inner">

    <a href="<?php echo $home_url; ?>" class="ambc-navbar__brand">
        Bairro Califórnia
    </a>

    <nav aria-label="Menu principal">
        <?php
        wp_nav_menu( [
            'theme_location' => 'menu-1',
            'container'      => false,
            'menu_class'     => 'ambc-navbar__links',
            'fallback_cb'    => 'ambc_header_fallback_menu',
        ] );
        ?>
    </nav>

    <div style="display:flex;align-items:center;gap:12px;flex-shrink:0;">
        <a href="<?php echo esc_url( $gestao_url ); ?>"
           class="ambc-navbar__btn-gestao"
           target="_blank" rel="noopener">
            Área de Gestão
        </a>

        <!-- Hamburger mobile -->
        <button class="ambc-navbar__toggle" aria-label="Abrir menu" aria-expanded="false" aria-controls="ambc-drawer">
            <span></span>
            <span></span>
            <span></span>
        </button>
    </div>

</div>
</header>

<!-- Mobile drawer -->
<div class="ambc-navbar__drawer" id="ambc-drawer" aria-hidden="true">
    <?php
    wp_nav_menu( [
        'theme_location' => 'menu-1',
        'container'      => false,
        'menu_class'     => '',
        'fallback_cb'    => 'ambc_header_fallback_menu',
    ] );
    ?>
    <a href="<?php echo esc_url( $gestao_url ); ?>"
       class="ambc-navbar__btn-gestao"
       target="_blank" rel="noopener">
        Área de Gestão
    </a>
</div>

<script>
(function () {
    var btn    = document.querySelector('.ambc-navbar__toggle');
    var drawer = document.getElementById('ambc-drawer');
    if (!btn || !drawer) return;

    function closeDrawer() {
        drawer.classList.remove('is-open');
        btn.setAttribute('aria-expanded', 'false');
        drawer.setAttribute('aria-hidden', 'true');
    }

    btn.addEventListener('click', function () {
        var open = drawer.classList.toggle('is-open');
        btn.setAttribute('aria-expanded', open);
        drawer.setAttribute('aria-hidden', !open);
    });

    // Fecha ao clicar fora
    document.addEventListener('click', function (e) {
        if (!drawer.contains(e.target) && !btn.contains(e.target)) {
            closeDrawer();
        }
    });

    // Fecha ao pressionar Esc
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeDrawer();
    });
})();
</script>
<?php
