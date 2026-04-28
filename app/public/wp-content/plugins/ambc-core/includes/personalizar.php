<?php
/**
 * AMBC Personalizar — Customizer nativo do WordPress
 * Aparece em: Aparência → Personalizar → AMBC — Conteúdo do Site
 */
defined( 'ABSPATH' ) || exit;

// ──────────────────────────────────────────────
// HELPER: lê valor do Customizer com fallback
// ──────────────────────────────────────────────

if ( ! function_exists( 'ambc_opt' ) ) {
    function ambc_opt( $key, $default = '' ) {
        return get_theme_mod( 'ambc_' . $key, $default );
    }
}

// ──────────────────────────────────────────────
// REGISTRO DAS SEÇÕES NO CUSTOMIZER
// ──────────────────────────────────────────────

add_action( 'customize_register', 'ambc_customize_register' );

function ambc_customize_register( $wp_customize ) {

    // ── PAINEL PRINCIPAL ───────────────────────

    $wp_customize->add_panel( 'ambc_panel', [
        'title'    => 'AMBC — Conteúdo do Site',
        'priority' => 30,
    ] );

    // ─────────────────────────────────────────
    // SEÇÃO 1: PÁGINA INICIAL — HERO
    // ─────────────────────────────────────────

    $wp_customize->add_section( 'ambc_hero', [
        'title' => 'Página Inicial — Hero',
        'panel' => 'ambc_panel',
    ] );

    ambc_add_field( $wp_customize, 'hero_label',       'Label superior',    'ambc_hero', 'Associação de Moradores' );
    ambc_add_field( $wp_customize, 'hero_titulo',      'Título (linha 1)',   'ambc_hero', 'Transparência e união para o nosso' );
    ambc_add_field( $wp_customize, 'hero_titulo_span', 'Título (destaque)',  'ambc_hero', 'Bairro Califórnia.', 'Texto em azul após o título.' );
    ambc_add_field( $wp_customize, 'hero_desc',        'Descrição',         'ambc_hero', 'Aqui você acompanha os avisos, notícias e atas da nossa associação.', '', 'textarea' );
    ambc_add_field( $wp_customize, 'hero_btn1_texto',  'Botão 1 — texto',   'ambc_hero', 'Ver Avisos' );
    ambc_add_field( $wp_customize, 'hero_btn2_texto',  'Botão 2 — texto',   'ambc_hero', 'Atas e Transparência' );
    ambc_add_field( $wp_customize, 'hero_card_titulo', 'Card — número/título', 'ambc_hero', '150 associados ativos' );
    ambc_add_field( $wp_customize, 'hero_card_desc',   'Card — descrição',  'ambc_hero', 'Unidos pelo Bairro Califórnia' );

    // Imagem do hero
    $wp_customize->add_setting( 'ambc_hero_imagem', [
        'default'           => '',
        'transport'         => 'refresh',
        'sanitize_callback' => 'esc_url_raw',
    ] );
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'ambc_hero_imagem', [
        'label'   => 'Imagem do Hero',
        'section' => 'ambc_hero',
    ] ) );

    // ─────────────────────────────────────────
    // SEÇÃO 2: PÁGINA INICIAL — DESTAQUES
    // ─────────────────────────────────────────

    $wp_customize->add_section( 'ambc_destaques', [
        'title' => 'Página Inicial — Destaques',
        'panel' => 'ambc_panel',
    ] );

    ambc_add_field( $wp_customize, 'destaques_titulo',   'Título da seção',         'ambc_destaques', 'Destaques da Comunidade' );
    ambc_add_field( $wp_customize, 'destaques_desc',     'Descrição da seção',      'ambc_destaques', 'Os avisos mais importantes do momento' );
    ambc_add_field( $wp_customize, 'assembleia_titulo',  'Card assembleia — título', 'ambc_destaques', 'Próxima Assembleia' );
    ambc_add_field( $wp_customize, 'assembleia_desc',    'Card assembleia — texto', 'ambc_destaques', 'Fique atento ao Mural de Avisos para a data e pauta da próxima reunião.', '', 'textarea' );

    // ─────────────────────────────────────────
    // SEÇÃO 3: PÁGINA INICIAL — ATAS
    // ─────────────────────────────────────────

    $wp_customize->add_section( 'ambc_atas_home', [
        'title' => 'Página Inicial — Últimas Atas',
        'panel' => 'ambc_panel',
    ] );

    ambc_add_field( $wp_customize, 'atas_secao_titulo', 'Título da seção', 'ambc_atas_home', 'Últimas Atas' );
    ambc_add_field( $wp_customize, 'atas_secao_desc',   'Descrição',       'ambc_atas_home', 'Registros das reuniões da associação' );

    // ─────────────────────────────────────────
    // SEÇÃO 4: PÁGINA INICIAL — INSTAGRAM
    // ─────────────────────────────────────────

    $wp_customize->add_section( 'ambc_social', [
        'title' => 'Página Inicial — Instagram',
        'panel' => 'ambc_panel',
    ] );

    ambc_add_field( $wp_customize, 'social_titulo',      'Título da seção', 'ambc_social', 'Siga o Bairro Califórnia no Instagram' );
    ambc_add_field( $wp_customize, 'social_desc',        'Descrição',       'ambc_social', 'Acompanhe o dia a dia do bairro, eventos, fotos e novidades.', '', 'textarea' );
    ambc_add_field( $wp_customize, 'social_feat1_titulo','Recurso 1 — título',    'ambc_social', 'Comunicação direta' );
    ambc_add_field( $wp_customize, 'social_feat1_desc',  'Recurso 1 — descrição', 'ambc_social', 'Avisos e informações em tempo real' );
    ambc_add_field( $wp_customize, 'social_feat2_titulo','Recurso 2 — título',    'ambc_social', 'Fotos do bairro' );
    ambc_add_field( $wp_customize, 'social_feat2_desc',  'Recurso 2 — descrição', 'ambc_social', 'Registros de eventos e melhorias' );
    ambc_add_field( $wp_customize, 'social_feat3_titulo','Recurso 3 — título',    'ambc_social', 'Comunidade ativa' );
    ambc_add_field( $wp_customize, 'social_feat3_desc',  'Recurso 3 — descrição', 'ambc_social', 'Participação de moradores e associados' );

    // Shortcode do Instagram (Smash Balloon ou similar)
    ambc_add_field( $wp_customize, 'social_shortcode', 'Shortcode do Instagram', 'ambc_social', '',
        'Cole aqui o shortcode gerado pelo plugin (ex: [instagram-feed]). Se preenchido, exibe o feed real.', 'text' );

    // Galeria manual (fallback)
    for ( $i = 1; $i <= 6; $i++ ) {
        $wp_customize->add_setting( "ambc_social_foto_{$i}", [
            'default'           => '',
            'transport'         => 'refresh',
            'sanitize_callback' => 'esc_url_raw',
        ] );
        $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, "ambc_social_foto_{$i}", [
            'label'       => "Foto {$i} (galeria manual)",
            'description' => $i === 1 ? 'Usado quando não há shortcode configurado.' : '',
            'section'     => 'ambc_social',
        ] ) );
    }

    // ─────────────────────────────────────────
    // SEÇÃO 5: MURAL DE AVISOS
    // ─────────────────────────────────────────

    $wp_customize->add_section( 'ambc_mural', [
        'title' => 'Mural de Avisos',
        'panel' => 'ambc_panel',
    ] );

    ambc_add_field( $wp_customize, 'mural_titulo',      'Título da página', 'ambc_mural', 'Mural de Avisos' );
    ambc_add_field( $wp_customize, 'mural_desc',        'Descrição',        'ambc_mural', 'Fique por dentro dos comunicados, eventos e informações importantes do Bairro Califórnia.', '', 'textarea' );
    ambc_add_field( $wp_customize, 'emerg_card_titulo', 'Card emergência — título', 'ambc_mural', 'Canal de Emergência' );
    ambc_add_field( $wp_customize, 'emerg_card_desc',   'Card emergência — texto',  'ambc_mural', 'Em caso de situação urgente no bairro, entre em contato com a associação.', '', 'textarea' );

    // ─────────────────────────────────────────
    // SEÇÃO 6: NOTÍCIAS
    // ─────────────────────────────────────────

    $wp_customize->add_section( 'ambc_noticias', [
        'title' => 'Notícias',
        'panel' => 'ambc_panel',
    ] );

    ambc_add_field( $wp_customize, 'noticias_label',       'Label superior',   'ambc_noticias', 'Informativo Comunitário' );
    ambc_add_field( $wp_customize, 'noticias_titulo',      'Título (linha 1)', 'ambc_noticias', 'O que acontece no nosso' );
    ambc_add_field( $wp_customize, 'noticias_titulo_span', 'Título (destaque)','ambc_noticias', 'Bairro.', 'Palavra em azul após o título.' );
    ambc_add_field( $wp_customize, 'newsletter_titulo',    'Newsletter — título',   'ambc_noticias', 'Fique por dentro do Bairro' );
    ambc_add_field( $wp_customize, 'newsletter_desc',      'Newsletter — descrição','ambc_noticias', 'Receba as principais notícias e avisos diretamente no seu e-mail.', '', 'textarea' );

    // ─────────────────────────────────────────
    // SEÇÃO 7: ATAS
    // ─────────────────────────────────────────

    $wp_customize->add_section( 'ambc_atas', [
        'title' => 'Atas e Transparência',
        'panel' => 'ambc_panel',
    ] );

    ambc_add_field( $wp_customize, 'atas_titulo', 'Título da página', 'ambc_atas', 'Atas e Transparência' );
    ambc_add_field( $wp_customize, 'atas_desc',   'Descrição',        'ambc_atas', 'Acesse os registros oficiais das reuniões da Associação de Moradores do Bairro Califórnia.', '', 'textarea' );
    ambc_add_field( $wp_customize, 'compromisso_titulo', 'Card lateral — título',    'ambc_atas', 'Compromisso com o Morador' );
    ambc_add_field( $wp_customize, 'compromisso_desc',   'Card lateral — descrição', 'ambc_atas', 'A AMBC publica todas as atas de reuniões para garantir total transparência na gestão do Bairro Califórnia.', '', 'textarea' );
    ambc_add_field( $wp_customize, 'compromisso_feat1',  'Item 1', 'ambc_atas', 'Atas publicadas em até 15 dias' );
    ambc_add_field( $wp_customize, 'compromisso_feat2',  'Item 2', 'ambc_atas', 'Documentos em formato PDF' );
    ambc_add_field( $wp_customize, 'compromisso_feat3',  'Item 3', 'ambc_atas', 'Histórico completo disponível' );

    // ─────────────────────────────────────────
    // SEÇÃO 8: RODAPÉ
    // ─────────────────────────────────────────

    $wp_customize->add_section( 'ambc_footer', [
        'title' => 'Rodapé',
        'panel' => 'ambc_panel',
    ] );

    ambc_add_field( $wp_customize, 'footer_nome', 'Nome da associação', 'ambc_footer', 'Bairro Califórnia' );
    ambc_add_field( $wp_customize, 'footer_desc', 'Descrição',          'ambc_footer', "Associação de Moradores do\nBairro Califórnia – Nova Santa Rita/RS", '', 'textarea' );
    ambc_add_field( $wp_customize, 'footer_copy', 'Texto de copyright', 'ambc_footer', 'AMBC – Bairro Califórnia. Todos os direitos reservados.' );
}

// ──────────────────────────────────────────────
// HELPER INTERNO: registra setting + control
// ──────────────────────────────────────────────

function ambc_add_field( $wp_customize, $key, $label, $section, $default = '', $desc = '', $type = 'text' ) {
    $id = 'ambc_' . $key;

    $wp_customize->add_setting( $id, [
        'default'           => $default,
        'transport'         => 'postMessage',
        'sanitize_callback' => $type === 'textarea' ? 'sanitize_textarea_field' : 'sanitize_text_field',
    ] );

    $wp_customize->add_control( $id, [
        'label'       => $label,
        'description' => $desc,
        'section'     => $section,
        'type'        => $type,
    ] );
}
