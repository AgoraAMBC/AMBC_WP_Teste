<?php
/**
 * Plugin Name: AMBC Core
 * Description: Custom Post Types, taxonomias e configurações do Portal AMBC – Bairro Califórnia.
 * Version:     1.0.0
 * Author:      AMBC
 * Text Domain: ambc-core
 */

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/includes/personalizar.php';

// ──────────────────────────────────────────────
// 1. CUSTOM POST TYPES
// ──────────────────────────────────────────────

add_action( 'init', 'ambc_register_post_types' );

function ambc_register_post_types() {

    // ── Aviso ──
    register_post_type( 'aviso', [
        'labels' => [
            'name'               => 'Avisos',
            'singular_name'      => 'Aviso',
            'add_new_item'       => 'Novo Aviso',
            'edit_item'          => 'Editar Aviso',
            'view_item'          => 'Ver Aviso',
            'search_items'       => 'Buscar Avisos',
            'not_found'          => 'Nenhum aviso encontrado.',
            'not_found_in_trash' => 'Nenhum aviso na lixeira.',
        ],
        'public'        => true,
        'has_archive'   => true,
        'rewrite'       => [ 'slug' => 'avisos' ],
        'menu_icon'     => 'dashicons-megaphone',
        'menu_position' => 5,
        'supports'      => [ 'title', 'editor', 'author', 'thumbnail', 'excerpt' ],
        'show_in_rest'  => true,
    ] );

    // ── Notícia ──
    register_post_type( 'noticia', [
        'labels' => [
            'name'               => 'Notícias',
            'singular_name'      => 'Notícia',
            'add_new_item'       => 'Nova Notícia',
            'edit_item'          => 'Editar Notícia',
            'view_item'          => 'Ver Notícia',
            'search_items'       => 'Buscar Notícias',
            'not_found'          => 'Nenhuma notícia encontrada.',
            'not_found_in_trash' => 'Nenhuma notícia na lixeira.',
        ],
        'public'        => true,
        'has_archive'   => true,
        'rewrite'       => [ 'slug' => 'noticias' ],
        'menu_icon'     => 'dashicons-newspaper',
        'menu_position' => 6,
        'supports'      => [ 'title', 'editor', 'author', 'thumbnail', 'excerpt' ],
        'show_in_rest'  => true,
    ] );

    // ── Ata ──
    register_post_type( 'ata', [
        'labels' => [
            'name'               => 'Atas',
            'singular_name'      => 'Ata',
            'add_new_item'       => 'Nova Ata',
            'edit_item'          => 'Editar Ata',
            'view_item'          => 'Ver Ata',
            'search_items'       => 'Buscar Atas',
            'not_found'          => 'Nenhuma ata encontrada.',
            'not_found_in_trash' => 'Nenhuma ata na lixeira.',
        ],
        'public'        => true,
        'has_archive'   => true,
        'rewrite'       => [ 'slug' => 'atas' ],
        'menu_icon'     => 'dashicons-media-document',
        'menu_position' => 7,
        'supports'      => [ 'title', 'editor', 'author' ],
        'show_in_rest'  => true,
    ] );
}

// ──────────────────────────────────────────────
// 2. TAXONOMIA — Categoria de Aviso
// ──────────────────────────────────────────────

add_action( 'init', 'ambc_register_taxonomies' );

function ambc_register_taxonomies() {

    register_taxonomy( 'categoria-aviso', 'aviso', [
        'labels' => [
            'name'          => 'Categorias de Aviso',
            'singular_name' => 'Categoria de Aviso',
            'search_items'  => 'Buscar Categorias',
            'all_items'     => 'Todas as Categorias',
            'edit_item'     => 'Editar Categoria',
            'update_item'   => 'Atualizar Categoria',
            'add_new_item'  => 'Nova Categoria',
            'new_item_name' => 'Nome da Nova Categoria',
            'menu_name'     => 'Categorias',
        ],
        'hierarchical'      => true,
        'show_ui'           => true,
        'show_admin_column' => true,
        'rewrite'           => [ 'slug' => 'categoria-aviso' ],
        'show_in_rest'      => true,
    ] );
}

// Inserir termos padrão na primeira ativação
register_activation_hook( __FILE__, 'ambc_insert_default_terms' );

function ambc_insert_default_terms() {
    $termos = [ 'Manutenção', 'Eventos', 'Segurança', 'Assembleias' ];
    foreach ( $termos as $termo ) {
        if ( ! term_exists( $termo, 'categoria-aviso' ) ) {
            wp_insert_term( $termo, 'categoria-aviso' );
        }
    }
}

// ──────────────────────────────────────────────
// 3. META FIELDS — register_post_meta()
// ──────────────────────────────────────────────

add_action( 'init', 'ambc_register_meta_fields' );

function ambc_register_meta_fields() {

    // ── Aviso ──
    register_post_meta( 'aviso', 'aviso_destaque', [
        'type'         => 'boolean',
        'description'  => 'Exibe o aviso como card em destaque na página inicial.',
        'single'       => true,
        'default'      => false,
        'show_in_rest' => true,
    ] );

    register_post_meta( 'aviso', 'aviso_urgente', [
        'type'         => 'boolean',
        'description'  => 'Exibe badge URGENTE em vermelho no card.',
        'single'       => true,
        'default'      => false,
        'show_in_rest' => true,
    ] );

    register_post_meta( 'aviso', 'aviso_data_expiracao', [
        'type'              => 'string',
        'description'       => 'Data de expiração do aviso (YYYY-MM-DD). Após essa data o aviso não aparece publicamente.',
        'single'            => true,
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
        'show_in_rest'      => true,
    ] );

    // ── Notícia ──
    register_post_meta( 'noticia', 'noticia_resumo', [
        'type'              => 'string',
        'description'       => 'Subtítulo/resumo exibido nos cards de notícia.',
        'single'            => true,
        'default'           => '',
        'sanitize_callback' => 'sanitize_textarea_field',
        'show_in_rest'      => true,
    ] );

    // ── Ata ──
    register_post_meta( 'ata', 'ata_data_reuniao', [
        'type'              => 'string',
        'description'       => 'Data da reunião (YYYY-MM-DD).',
        'single'            => true,
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
        'show_in_rest'      => true,
    ] );

    register_post_meta( 'ata', 'ata_tipo', [
        'type'              => 'string',
        'description'       => 'Tipo da reunião: ordinaria | extraordinaria.',
        'single'            => true,
        'default'           => 'ordinaria',
        'sanitize_callback' => 'sanitize_text_field',
        'show_in_rest'      => true,
    ] );

    register_post_meta( 'ata', 'ata_arquivo', [
        'type'              => 'string',
        'description'       => 'URL do PDF da ata (attachment URL).',
        'single'            => true,
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
        'show_in_rest'      => true,
    ] );

}

// ──────────────────────────────────────────────
// 4. META BOXES — interface no wp-admin
// ──────────────────────────────────────────────

add_action( 'add_meta_boxes', 'ambc_add_meta_boxes' );

function ambc_add_meta_boxes() {
    add_meta_box( 'ambc-aviso-meta', 'Configurações do Aviso', 'ambc_aviso_meta_box', 'aviso', 'side' );
    add_meta_box( 'ambc-noticia-meta', 'Resumo da Notícia', 'ambc_noticia_meta_box', 'noticia', 'normal' );
    add_meta_box( 'ambc-ata-meta', 'Dados da Ata', 'ambc_ata_meta_box', 'ata', 'normal' );
}

function ambc_aviso_meta_box( $post ) {
    wp_nonce_field( 'ambc_aviso_meta', 'ambc_aviso_nonce' );
    $destaque   = get_post_meta( $post->ID, 'aviso_destaque', true );
    $urgente    = get_post_meta( $post->ID, 'aviso_urgente', true );
    $expiracao  = get_post_meta( $post->ID, 'aviso_data_expiracao', true );
    ?>
    <p>
        <label>
            <input type="checkbox" name="aviso_destaque" value="1" <?php checked( $destaque, true ); ?>>
            Destaque na página inicial
        </label>
    </p>
    <p>
        <label>
            <input type="checkbox" name="aviso_urgente" value="1" <?php checked( $urgente, true ); ?>>
            Urgente (badge vermelho)
        </label>
    </p>
    <p>
        <label for="aviso_data_expiracao"><strong>Data de expiração:</strong></label><br>
        <input type="date" id="aviso_data_expiracao" name="aviso_data_expiracao"
               value="<?php echo esc_attr( $expiracao ); ?>" style="width:100%;">
    </p>
    <?php
}

function ambc_noticia_meta_box( $post ) {
    wp_nonce_field( 'ambc_noticia_meta', 'ambc_noticia_nonce' );
    $resumo = get_post_meta( $post->ID, 'noticia_resumo', true );
    ?>
    <p>
        <label for="noticia_resumo"><strong>Resumo (subtítulo do card):</strong></label><br>
        <textarea id="noticia_resumo" name="noticia_resumo" rows="3"
                  style="width:100%;"><?php echo esc_textarea( $resumo ); ?></textarea>
    </p>
    <?php
}

function ambc_ata_meta_box( $post ) {
    wp_nonce_field( 'ambc_ata_meta', 'ambc_ata_nonce' );
    $data_reuniao = get_post_meta( $post->ID, 'ata_data_reuniao', true );
    $tipo         = get_post_meta( $post->ID, 'ata_tipo', true );
    $arquivo      = get_post_meta( $post->ID, 'ata_arquivo', true );
    ?>
    <table style="width:100%;border-collapse:collapse;">
        <tr>
            <td style="padding:8px 0;width:36%;vertical-align:top;">
                <label><strong>Data da reunião:</strong></label>
            </td>
            <td style="padding:8px 0;">
                <input type="date" name="ata_data_reuniao"
                       value="<?php echo esc_attr( $data_reuniao ); ?>" style="width:100%;">
            </td>
        </tr>
        <tr>
            <td style="padding:8px 0;vertical-align:top;">
                <label><strong>Tipo:</strong></label>
            </td>
            <td style="padding:8px 0;">
                <select name="ata_tipo" style="width:100%;">
                    <option value="ordinaria"      <?php selected( $tipo, 'ordinaria' ); ?>>Ordinária</option>
                    <option value="extraordinaria" <?php selected( $tipo, 'extraordinaria' ); ?>>Extraordinária</option>
                </select>
            </td>
        </tr>
        <tr>
            <td style="padding:8px 0;vertical-align:top;">
                <label><strong>PDF da Ata:</strong></label>
            </td>
            <td style="padding:8px 0;">
                <div style="display:flex;gap:8px;align-items:center;">
                    <input type="url" id="ata_arquivo" name="ata_arquivo"
                           value="<?php echo esc_attr( $arquivo ); ?>"
                           style="flex:1;min-width:0;"
                           placeholder="URL do arquivo PDF">
                    <button type="button" id="ambc-upload-pdf"
                            class="button"
                            style="white-space:nowrap;flex-shrink:0;">
                        Selecionar PDF
                    </button>
                </div>
                <?php if ( $arquivo ) : ?>
                <p style="margin:6px 0 0;font-size:12px;">
                    <a href="<?php echo esc_url( $arquivo ); ?>" target="_blank" rel="noopener">
                        Visualizar arquivo atual ↗
                    </a>
                </p>
                <?php endif; ?>
            </td>
        </tr>
    </table>

    <script>
    jQuery(function($){
        $('#ambc-upload-pdf').on('click', function(e){
            e.preventDefault();
            var frame = wp.media({
                title:    'Selecionar PDF da Ata',
                button:   { text: 'Usar este arquivo' },
                library:  { type: 'application/pdf' },
                multiple: false
            });
            frame.on('select', function(){
                var attachment = frame.state().get('selection').first().toJSON();
                $('#ata_arquivo').val(attachment.url).trigger('change');
            });
            frame.open();
        });
    });
    </script>
    <?php
}

// ──────────────────────────────────────────────
// 5. SALVAR META BOXES
// ──────────────────────────────────────────────

add_action( 'save_post_aviso', 'ambc_save_aviso_meta' );

function ambc_save_aviso_meta( $post_id ) {
    if ( ! isset( $_POST['ambc_aviso_nonce'] ) ) return;
    if ( ! wp_verify_nonce( $_POST['ambc_aviso_nonce'], 'ambc_aviso_meta' ) ) return;
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;

    update_post_meta( $post_id, 'aviso_destaque',       isset( $_POST['aviso_destaque'] ) );
    update_post_meta( $post_id, 'aviso_urgente',        isset( $_POST['aviso_urgente'] ) );
    update_post_meta( $post_id, 'aviso_data_expiracao', sanitize_text_field( $_POST['aviso_data_expiracao'] ?? '' ) );
}

add_action( 'save_post_noticia', 'ambc_save_noticia_meta' );

function ambc_save_noticia_meta( $post_id ) {
    if ( ! isset( $_POST['ambc_noticia_nonce'] ) ) return;
    if ( ! wp_verify_nonce( $_POST['ambc_noticia_nonce'], 'ambc_noticia_meta' ) ) return;
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;

    update_post_meta( $post_id, 'noticia_resumo', sanitize_textarea_field( $_POST['noticia_resumo'] ?? '' ) );
}

add_action( 'save_post_ata', 'ambc_save_ata_meta' );

function ambc_save_ata_meta( $post_id ) {
    if ( ! isset( $_POST['ambc_ata_nonce'] ) ) return;
    if ( ! wp_verify_nonce( $_POST['ambc_ata_nonce'], 'ambc_ata_meta' ) ) return;
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;

    update_post_meta( $post_id, 'ata_data_reuniao', sanitize_text_field( $_POST['ata_data_reuniao'] ?? '' ) );
    update_post_meta( $post_id, 'ata_tipo',         sanitize_text_field( $_POST['ata_tipo'] ?? 'ordinaria' ) );
    update_post_meta( $post_id, 'ata_arquivo',      esc_url_raw( $_POST['ata_arquivo'] ?? '' ) );
}

// ──────────────────────────────────────────────
// 6. PÁGINA DE CONFIGURAÇÕES DO PLUGIN
// ──────────────────────────────────────────────

add_action( 'admin_menu', 'ambc_admin_menu' );

function ambc_admin_menu() {
    add_options_page(
        'Configurações AMBC',
        'AMBC',
        'manage_options',
        'ambc-config',
        'ambc_config_page'
    );
}

add_action( 'admin_init', 'ambc_register_settings' );

function ambc_register_settings() {
    register_setting( 'ambc_options', 'ambc_gestao_url',    [ 'sanitize_callback' => 'esc_url_raw' ] );
    register_setting( 'ambc_options', 'ambc_emergencia',    [ 'sanitize_callback' => 'sanitize_text_field' ] );
    register_setting( 'ambc_options', 'ambc_instagram_url', [ 'sanitize_callback' => 'esc_url_raw' ] );
}

function ambc_config_page() {
    ?>
    <div class="wrap">
        <h1>Configurações AMBC</h1>
        <form method="post" action="options.php">
            <?php settings_fields( 'ambc_options' ); ?>
            <table class="form-table">
                <tr>
                    <th scope="row">
                        <label for="ambc_gestao_url">URL — Área de Gestão</label>
                    </th>
                    <td>
                        <input type="url" id="ambc_gestao_url" name="ambc_gestao_url"
                               value="<?php echo esc_attr( get_option( 'ambc_gestao_url' ) ); ?>"
                               class="regular-text" placeholder="https://gestao.exemplo.com.br">
                        <p class="description">Destino do botão "Área de Gestão" no header.</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="ambc_emergencia">Canal de Emergência (link/telefone)</label>
                    </th>
                    <td>
                        <input type="text" id="ambc_emergencia" name="ambc_emergencia"
                               value="<?php echo esc_attr( get_option( 'ambc_emergencia' ) ); ?>"
                               class="regular-text" placeholder="tel:+5551999999999 ou https://...">
                        <p class="description">Link ou número exibido no card de emergência do Mural.</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="ambc_instagram_url">URL do Instagram</label>
                    </th>
                    <td>
                        <input type="url" id="ambc_instagram_url" name="ambc_instagram_url"
                               value="<?php echo esc_attr( get_option( 'ambc_instagram_url' ) ); ?>"
                               class="regular-text" placeholder="https://instagram.com/ambc">
                    </td>
                </tr>
            </table>
            <?php submit_button( 'Salvar Configurações' ); ?>
        </form>
    </div>
    <?php
}

// ──────────────────────────────────────────────
// 7. ADMIN — Carregar media uploader na tela de ata
// ──────────────────────────────────────────────

add_action( 'admin_enqueue_scripts', 'ambc_admin_enqueue' );

function ambc_admin_enqueue( $hook ) {
    $screen = get_current_screen();
    if ( $screen && $screen->post_type === 'ata' ) {
        wp_enqueue_media();
    }
}

// ──────────────────────────────────────────────
// 8. ENQUEUE — Fontes Google + CSS AMBC
// ──────────────────────────────────────────────

add_action( 'wp_enqueue_scripts', 'ambc_enqueue_assets' );

function ambc_enqueue_assets() {
    wp_enqueue_style(
        'ambc-google-fonts',
        'https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700;800&family=Inter:wght@400;500;600&display=swap',
        [],
        null
    );

    wp_enqueue_style(
        'ambc-style',
        get_template_directory_uri() . '/assets/css/ambc.css',
        [ 'ambc-google-fonts' ],
        '1.0.0'
    );
}

// ──────────────────────────────────────────────
// 8. HELPER — Menu fallback quando nenhum menu está atribuído
// ──────────────────────────────────────────────

function ambc_header_fallback_menu() {
    $home = esc_url( home_url( '/' ) );
    echo '<ul class="ambc-navbar__links">';
    echo '<li><a href="' . $home . '">Início</a></li>';
    echo '<li><a href="' . $home . 'avisos">Mural de Avisos</a></li>';
    echo '<li><a href="' . $home . 'noticias">Notícias</a></li>';
    echo '<li><a href="' . $home . 'atas">Atas</a></li>';
    echo '</ul>';
}

// ──────────────────────────────────────────────
// 9. HELPER — reescrever permalinks na ativação
// ──────────────────────────────────────────────

register_activation_hook( __FILE__, 'ambc_flush_rewrite' );

function ambc_flush_rewrite() {
    ambc_register_post_types();
    ambc_register_taxonomies();
    ambc_insert_default_terms();
    flush_rewrite_rules();
}

// Flush único na próxima requisição (caso plugin já estivesse ativo)
if ( ! get_option( 'ambc_rewrites_v3' ) ) {
    add_action( 'init', function () {
        flush_rewrite_rules();
        update_option( 'ambc_rewrites_v3', 1 );
    }, 999 );
}
