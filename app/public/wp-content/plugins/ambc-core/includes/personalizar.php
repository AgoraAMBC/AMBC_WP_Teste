<?php
/**
 * AMBC Personalizar — Campos de conteúdo editável via CMB2
 *
 * Requer o plugin CMB2 instalado e ativo.
 * Se CMB2 não estiver ativo, ambc_opt() retorna o fallback hardcoded.
 */

defined( 'ABSPATH' ) || exit;

// ──────────────────────────────────────────────
// HELPER: lê opção com fallback
// ──────────────────────────────────────────────

if ( ! function_exists( 'ambc_opt' ) ) {
    function ambc_opt( $key, $default = '' ) {
        if ( ! function_exists( 'cmb2_get_option' ) ) {
            return $default;
        }
        $val = cmb2_get_option( 'ambc_conteudo', $key, null );
        return ( $val !== null && $val !== '' ) ? $val : $default;
    }
}

// ──────────────────────────────────────────────
// AVISO: CMB2 não instalado
// ──────────────────────────────────────────────

add_action( 'admin_notices', function () {
    if ( function_exists( 'cmb2_get_option' ) ) return;
    if ( ! current_user_can( 'manage_options' ) ) return;
    echo '<div class="notice notice-warning"><p>';
    echo '<strong>AMBC Personalizar:</strong> instale e ative o plugin ';
    echo '<a href="' . esc_url( admin_url( 'plugin-install.php?s=CMB2&tab=search&type=term' ) ) . '">CMB2</a> ';
    echo 'para habilitar a edição de conteúdo das páginas.';
    echo '</p></div>';
} );

// ──────────────────────────────────────────────
// REGISTRO DAS ABAS DE PERSONALIZAÇÃO
// ──────────────────────────────────────────────

add_action( 'cmb2_admin_init', 'ambc_register_personalizar' );

function ambc_register_personalizar() {

    $opt = 'ambc_conteudo';
    $cap = 'manage_options';
    $grp = 'ambc_personalizar';
    $slug_pai = 'ambc-personalizar';

    // ── ABA 1: PÁGINA INICIAL ──────────────────

    $inicio = new_cmb2_box( [
        'id'           => 'ambc_pers_inicio',
        'title'        => 'Página Inicial',
        'object_types' => [ 'options-page' ],
        'option_key'   => $opt,
        'menu_title'   => 'Personalizar',
        'menu_slug'    => $slug_pai,
        'parent_slug'  => 'options-general.php',
        'tab_group'    => $grp,
        'tab_title'    => 'Início',
        'icon_url'     => 'dashicons-admin-customizer',
        'capability'   => $cap,
        'save_button'  => 'Salvar',
    ] );

    $inicio->add_field( [ 'type' => 'title', 'id' => '_hero_tit', 'name' => '— Hero' ] );
    $inicio->add_field( [ 'name' => 'Label superior',     'id' => 'hero_label',       'type' => 'text',           'default' => 'Associação de Moradores' ] );
    $inicio->add_field( [ 'name' => 'Título (linha 1)',   'id' => 'hero_titulo',      'type' => 'text',           'default' => 'Transparência e união para o nosso' ] );
    $inicio->add_field( [ 'name' => 'Título (destaque)',  'id' => 'hero_titulo_span', 'type' => 'text',           'default' => 'Bairro Califórnia.', 'desc' => 'Texto em azul após o título principal.' ] );
    $inicio->add_field( [ 'name' => 'Descrição',          'id' => 'hero_desc',        'type' => 'textarea_small', 'default' => 'Aqui você acompanha os avisos, notícias e atas da nossa associação. Fique por dentro de tudo que acontece no nosso bairro.' ] );
    $inicio->add_field( [ 'name' => 'Botão 1 — texto',   'id' => 'hero_btn1_texto',  'type' => 'text',           'default' => 'Ver Avisos' ] );
    $inicio->add_field( [ 'name' => 'Botão 2 — texto',   'id' => 'hero_btn2_texto',  'type' => 'text',           'default' => 'Atas e Transparência' ] );
    $inicio->add_field( [ 'name' => 'Card — título',      'id' => 'hero_card_titulo', 'type' => 'text',           'default' => '150 associados ativos' ] );
    $inicio->add_field( [ 'name' => 'Card — descrição',   'id' => 'hero_card_desc',   'type' => 'text',           'default' => 'Unidos pelo Bairro Califórnia' ] );

    $inicio->add_field( [ 'type' => 'title', 'id' => '_dest_tit', 'name' => '— Destaques da Comunidade' ] );
    $inicio->add_field( [ 'name' => 'Título da seção',   'id' => 'destaques_titulo',     'type' => 'text', 'default' => 'Destaques da Comunidade' ] );
    $inicio->add_field( [ 'name' => 'Descrição',         'id' => 'destaques_desc',       'type' => 'text', 'default' => 'Os avisos mais importantes do momento' ] );
    $inicio->add_field( [ 'name' => 'Card assembleia — título', 'id' => 'assembleia_titulo', 'type' => 'text',           'default' => 'Próxima Assembleia' ] );
    $inicio->add_field( [ 'name' => 'Card assembleia — texto',  'id' => 'assembleia_desc',   'type' => 'textarea_small', 'default' => 'Fique atento ao Mural de Avisos para a data e pauta da próxima reunião.' ] );

    $inicio->add_field( [ 'type' => 'title', 'id' => '_atas_tit', 'name' => '— Seção Últimas Atas' ] );
    $inicio->add_field( [ 'name' => 'Título da seção', 'id' => 'atas_secao_titulo', 'type' => 'text', 'default' => 'Últimas Atas' ] );
    $inicio->add_field( [ 'name' => 'Descrição',       'id' => 'atas_secao_desc',  'type' => 'text', 'default' => 'Registros das reuniões da associação' ] );

    $inicio->add_field( [ 'type' => 'title', 'id' => '_soc_tit', 'name' => '— Seção Instagram' ] );
    $inicio->add_field( [ 'name' => 'Título',    'id' => 'social_titulo', 'type' => 'text',           'default' => 'Siga o Bairro Califórnia no Instagram' ] );
    $inicio->add_field( [ 'name' => 'Descrição', 'id' => 'social_desc',   'type' => 'textarea_small', 'default' => 'Acompanhe o dia a dia do bairro, eventos, fotos e novidades direto no nosso perfil.' ] );
    $inicio->add_field( [ 'name' => 'Recurso 1 — título',    'id' => 'social_feat1_titulo', 'type' => 'text', 'default' => 'Comunicação direta' ] );
    $inicio->add_field( [ 'name' => 'Recurso 1 — descrição', 'id' => 'social_feat1_desc',   'type' => 'text', 'default' => 'Avisos e informações em tempo real' ] );
    $inicio->add_field( [ 'name' => 'Recurso 2 — título',    'id' => 'social_feat2_titulo', 'type' => 'text', 'default' => 'Fotos do bairro' ] );
    $inicio->add_field( [ 'name' => 'Recurso 2 — descrição', 'id' => 'social_feat2_desc',   'type' => 'text', 'default' => 'Registros de eventos e melhorias' ] );
    $inicio->add_field( [ 'name' => 'Recurso 3 — título',    'id' => 'social_feat3_titulo', 'type' => 'text', 'default' => 'Comunidade ativa' ] );
    $inicio->add_field( [ 'name' => 'Recurso 3 — descrição', 'id' => 'social_feat3_desc',   'type' => 'text', 'default' => 'Participação de moradores e associados' ] );

    // ── ABA 2: MURAL DE AVISOS ─────────────────

    $mural = new_cmb2_box( [
        'id'           => 'ambc_pers_mural',
        'title'        => 'Mural de Avisos',
        'object_types' => [ 'options-page' ],
        'option_key'   => $opt,
        'parent_slug'  => $slug_pai,
        'tab_group'    => $grp,
        'tab_title'    => 'Mural',
        'capability'   => $cap,
        'save_button'  => 'Salvar',
    ] );

    $mural->add_field( [ 'type' => 'title', 'id' => '_mural_hdr', 'name' => '— Cabeçalho' ] );
    $mural->add_field( [ 'name' => 'Título',    'id' => 'mural_titulo', 'type' => 'text',           'default' => 'Mural de Avisos' ] );
    $mural->add_field( [ 'name' => 'Descrição', 'id' => 'mural_desc',   'type' => 'textarea_small', 'default' => 'Fique por dentro dos comunicados, eventos e informações importantes do Bairro Califórnia.' ] );

    $mural->add_field( [ 'type' => 'title', 'id' => '_emerg_hdr', 'name' => '— Card de Emergência' ] );
    $mural->add_field( [ 'name' => 'Título',    'id' => 'emerg_card_titulo', 'type' => 'text',           'default' => 'Canal de Emergência' ] );
    $mural->add_field( [ 'name' => 'Descrição', 'id' => 'emerg_card_desc',   'type' => 'textarea_small', 'default' => 'Em caso de situação urgente no bairro, entre em contato com a associação.' ] );

    // ── ABA 3: NOTÍCIAS ───────────────────────

    $noticias = new_cmb2_box( [
        'id'           => 'ambc_pers_noticias',
        'title'        => 'Notícias',
        'object_types' => [ 'options-page' ],
        'option_key'   => $opt,
        'parent_slug'  => $slug_pai,
        'tab_group'    => $grp,
        'tab_title'    => 'Notícias',
        'capability'   => $cap,
        'save_button'  => 'Salvar',
    ] );

    $noticias->add_field( [ 'type' => 'title', 'id' => '_not_hdr', 'name' => '— Cabeçalho' ] );
    $noticias->add_field( [ 'name' => 'Label superior',     'id' => 'noticias_label',       'type' => 'text', 'default' => 'Informativo Comunitário' ] );
    $noticias->add_field( [ 'name' => 'Título (linha 1)',   'id' => 'noticias_titulo',      'type' => 'text', 'default' => 'O que acontece no nosso' ] );
    $noticias->add_field( [ 'name' => 'Título (destaque)',  'id' => 'noticias_titulo_span', 'type' => 'text', 'default' => 'Bairro.', 'desc' => 'Palavra em azul após o título.' ] );

    $noticias->add_field( [ 'type' => 'title', 'id' => '_nl_hdr', 'name' => '— Card Newsletter' ] );
    $noticias->add_field( [ 'name' => 'Título',    'id' => 'newsletter_titulo', 'type' => 'text',           'default' => 'Fique por dentro do Bairro' ] );
    $noticias->add_field( [ 'name' => 'Descrição', 'id' => 'newsletter_desc',   'type' => 'textarea_small', 'default' => 'Receba as principais notícias e avisos diretamente no seu e-mail.' ] );

    // ── ABA 4: ATAS ───────────────────────────

    $atas = new_cmb2_box( [
        'id'           => 'ambc_pers_atas',
        'title'        => 'Atas',
        'object_types' => [ 'options-page' ],
        'option_key'   => $opt,
        'parent_slug'  => $slug_pai,
        'tab_group'    => $grp,
        'tab_title'    => 'Atas',
        'capability'   => $cap,
        'save_button'  => 'Salvar',
    ] );

    $atas->add_field( [ 'type' => 'title', 'id' => '_atas_hdr', 'name' => '— Cabeçalho' ] );
    $atas->add_field( [ 'name' => 'Título',    'id' => 'atas_titulo', 'type' => 'text',           'default' => 'Atas e Transparência' ] );
    $atas->add_field( [ 'name' => 'Descrição', 'id' => 'atas_desc',   'type' => 'textarea_small', 'default' => 'Acesse os registros oficiais das reuniões da Associação de Moradores do Bairro Califórnia. Nosso compromisso é com a transparência e participação de todos os associados.' ] );

    $atas->add_field( [ 'type' => 'title', 'id' => '_comp_hdr', 'name' => '— Card Compromisso (lateral)' ] );
    $atas->add_field( [ 'name' => 'Título',    'id' => 'compromisso_titulo', 'type' => 'text',           'default' => 'Compromisso com o Morador' ] );
    $atas->add_field( [ 'name' => 'Descrição', 'id' => 'compromisso_desc',   'type' => 'textarea_small', 'default' => 'A AMBC publica todas as atas de reuniões para garantir total transparência na gestão do Bairro Califórnia. Cada decisão tomada em assembleia está registrada aqui.' ] );
    $atas->add_field( [ 'name' => 'Item 1',   'id' => 'compromisso_feat1',  'type' => 'text',           'default' => 'Atas publicadas em até 15 dias' ] );
    $atas->add_field( [ 'name' => 'Item 2',   'id' => 'compromisso_feat2',  'type' => 'text',           'default' => 'Documentos em formato PDF' ] );
    $atas->add_field( [ 'name' => 'Item 3',   'id' => 'compromisso_feat3',  'type' => 'text',           'default' => 'Histórico completo disponível' ] );

    // ── ABA 5: FOOTER ─────────────────────────

    $footer = new_cmb2_box( [
        'id'           => 'ambc_pers_footer',
        'title'        => 'Rodapé',
        'object_types' => [ 'options-page' ],
        'option_key'   => $opt,
        'parent_slug'  => $slug_pai,
        'tab_group'    => $grp,
        'tab_title'    => 'Rodapé',
        'capability'   => $cap,
        'save_button'  => 'Salvar',
    ] );

    $footer->add_field( [ 'name' => 'Nome da associação', 'id' => 'footer_nome',    'type' => 'text', 'default' => 'Bairro Califórnia' ] );
    $footer->add_field( [ 'name' => 'Descrição',          'id' => 'footer_desc',    'type' => 'textarea_small', 'default' => "Associação de Moradores do\nBairro Califórnia – Nova Santa Rita/RS" ] );
    $footer->add_field( [ 'name' => 'Texto de copyright', 'id' => 'footer_copy',    'type' => 'text', 'default' => 'AMBC – Bairro Califórnia. Todos os direitos reservados.', 'desc' => 'O ano é adicionado automaticamente.' ] );
}
