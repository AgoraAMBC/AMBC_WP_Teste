<?php
/**
 * Template Name: AMBC — Página Inicial
 *
 * @package HelloElementor
 */
if ( ! defined( 'ABSPATH' ) ) exit;

get_header();

$instagram_url = get_option( 'ambc_instagram_url', '' );
$home_url      = esc_url( home_url( '/' ) );
?>

<!-- ══════════════════════════════════════
     HERO
══════════════════════════════════════ -->
<section class="ambc-hero">
    <div class="ambc-hero__inner">

        <!-- Coluna texto -->
        <div class="ambc-hero__content">
            <span class="ambc-hero__label"><?php echo esc_html( ambc_opt( 'hero_label', 'Associação de Moradores' ) ); ?></span>
            <h1 class="ambc-hero__title">
                <?php echo esc_html( ambc_opt( 'hero_titulo', 'Transparência e união para o nosso' ) ); ?>
                <span><?php echo esc_html( ambc_opt( 'hero_titulo_span', 'Bairro Califórnia.' ) ); ?></span>
            </h1>
            <p class="ambc-hero__desc">
                <?php echo esc_html( ambc_opt( 'hero_desc', 'Aqui você acompanha os avisos, notícias e atas da nossa associação. Fique por dentro de tudo que acontece no nosso bairro.' ) ); ?>
            </p>
            <div class="ambc-hero__btns">
                <a href="<?php echo $home_url; ?>avisos" class="ambc-btn ambc-btn--solid"><?php echo esc_html( ambc_opt( 'hero_btn1_texto', 'Ver Avisos' ) ); ?></a>
                <a href="<?php echo $home_url; ?>atas"   class="ambc-btn ambc-btn--outline"><?php echo esc_html( ambc_opt( 'hero_btn2_texto', 'Atas e Transparência' ) ); ?></a>
            </div>
        </div>

        <!-- Coluna imagem -->
        <?php $hero_img = get_theme_mod( 'ambc_hero_imagem', '' ); ?>
        <div class="ambc-hero__img-wrap">
            <div class="ambc-hero__img ambc-hero__img--tilt" <?php if ( $hero_img ) echo 'style="background:none;padding:0;overflow:hidden;"'; ?>>
                <?php if ( $hero_img ) : ?>
                    <img src="<?php echo esc_url( $hero_img ); ?>"
                         alt="Foto do Bairro Califórnia"
                         style="width:100%;height:100%;object-fit:cover;display:block;">
                <?php else : ?>
                <svg width="80" height="80" viewBox="0 0 24 24" fill="none"
                     stroke="#fff" stroke-width="1" opacity=".3" aria-hidden="true">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                    <polyline points="9 22 9 12 15 12 15 22"/>
                </svg>
                <?php endif; ?>
            </div>

            <!-- Card flutuante -->
            <div class="ambc-hero__card">
                <div class="ambc-hero__card-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                         stroke="var(--accent)" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                </div>
                <div>
                    <h4><?php echo esc_html( ambc_opt( 'hero_card_titulo', '150 associados ativos' ) ); ?></h4>
                    <p><?php echo esc_html( ambc_opt( 'hero_card_desc', 'Unidos pelo Bairro Califórnia' ) ); ?></p>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- ══════════════════════════════════════
     DESTAQUES DA COMUNIDADE
══════════════════════════════════════ -->
<section class="ambc-destaques">
    <div class="ambc-section__inner">

        <div class="ambc-section__header">
            <div>
                <h2><?php echo esc_html( ambc_opt( 'destaques_titulo', 'Destaques da Comunidade' ) ); ?></h2>
                <p><?php echo esc_html( ambc_opt( 'destaques_desc', 'Os avisos mais importantes do momento' ) ); ?></p>
            </div>
            <a href="<?php echo $home_url; ?>avisos" class="ambc-ver-todas">
                Ver todos
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2.5"
                     stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <polyline points="9 18 15 12 9 6"/>
                </svg>
            </a>
        </div>

        <?php
        $today = date( 'Y-m-d' );

        $avisos = new WP_Query( [
            'post_type'      => 'aviso',
            'posts_per_page' => 2,
            'post_status'    => 'publish',
            'no_found_rows'  => true,
            'meta_query'     => [
                'relation' => 'AND',
                [
                    'key'   => 'aviso_destaque',
                    'value' => '1',
                ],
                [
                    'relation' => 'OR',
                    [
                        'key'     => 'aviso_data_expiracao',
                        'value'   => $today,
                        'compare' => '>=',
                        'type'    => 'DATE',
                    ],
                    [
                        'key'     => 'aviso_data_expiracao',
                        'compare' => 'NOT EXISTS',
                    ],
                    [
                        'key'   => 'aviso_data_expiracao',
                        'value' => '',
                    ],
                ],
            ],
        ] );
        ?>

        <div class="ambc-destaques__grid">

            <?php if ( $avisos->have_posts() ) : ?>

                <?php while ( $avisos->have_posts() ) : $avisos->the_post();
                    $urgente  = get_post_meta( get_the_ID(), 'aviso_urgente', true );
                    $termos   = get_the_terms( get_the_ID(), 'categoria-aviso' );
                    $termo    = $termos && ! is_wp_error( $termos ) ? $termos[0] : null;
                    $tag_map  = [
                        'manutenção'  => 'tag-man',
                        'manutencao'  => 'tag-man',
                        'eventos'     => 'tag-ev',
                        'segurança'   => 'tag-seg',
                        'seguranca'   => 'tag-seg',
                        'assembleias' => 'tag-ass',
                    ];
                    $slug_termo = $termo ? sanitize_title( $termo->name ) : '';
                    $tag_class  = $tag_map[ $slug_termo ] ?? 'tag-blue';
                ?>
                <article class="ambc-destaque-card">
                    <?php if ( $urgente ) : ?>
                        <span class="ambc-tag tag-red">Urgente</span>
                    <?php elseif ( $termo ) : ?>
                        <span class="ambc-tag <?php echo esc_attr( $tag_class ); ?>">
                            <?php echo esc_html( $termo->name ); ?>
                        </span>
                    <?php endif; ?>

                    <h3><?php the_title(); ?></h3>
                    <p><?php echo wp_trim_words( get_the_excerpt() ?: get_the_content(), 22, '…' ); ?></p>

                    <div class="ambc-card-footer">
                        <div class="ambc-author-avatar" aria-hidden="true">
                            <?php echo get_avatar( get_the_author_meta( 'ID' ), 32 ); ?>
                        </div>
                        <div>
                            <div class="ambc-author-name"><?php the_author(); ?></div>
                            <div class="ambc-author-time"><?php echo human_time_diff( get_the_time( 'U' ), current_time( 'timestamp' ) ) . ' atrás'; ?></div>
                        </div>
                        <a href="<?php the_permalink(); ?>" class="ambc-ler-link" style="margin-left:auto;">
                            Ler
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="2.5"
                                 stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polyline points="9 18 15 12 9 6"/>
                            </svg>
                        </a>
                    </div>
                </article>
                <?php endwhile; wp_reset_postdata(); ?>

            <?php else : ?>
                <div class="ambc-destaque-card ambc-destaque-card--empty">
                    <p>Nenhum aviso em destaque no momento.</p>
                </div>
            <?php endif; ?>

            <!-- Card Calendário -->
            <div class="ambc-cal-card">
                <div class="ambc-cal-icon">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none"
                         stroke="#fff" stroke-width="1.5"
                         stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                        <line x1="16" y1="2" x2="16" y2="6"/>
                        <line x1="8"  y1="2" x2="8"  y2="6"/>
                        <line x1="3"  y1="10" x2="21" y2="10"/>
                    </svg>
                </div>
                <h3><?php echo esc_html( ambc_opt( 'assembleia_titulo', 'Próxima Assembleia' ) ); ?></h3>
                <p><?php echo esc_html( ambc_opt( 'assembleia_desc', 'Fique atento ao Mural de Avisos para a data e pauta da próxima reunião.' ) ); ?></p>
                <a href="<?php echo $home_url; ?>avisos?categoria=assembleias" class="ambc-btn ambc-btn--white">
                    Ver Avisos
                </a>
            </div>

        </div>
    </div>
</section>

<!-- ══════════════════════════════════════
     ÚLTIMAS ATAS
══════════════════════════════════════ -->
<section class="ambc-atas-home">
    <div class="ambc-section__inner">

        <div class="ambc-section__header">
            <div>
                <h2><?php echo esc_html( ambc_opt( 'atas_secao_titulo', 'Últimas Atas' ) ); ?></h2>
                <p><?php echo esc_html( ambc_opt( 'atas_secao_desc', 'Registros das reuniões da associação' ) ); ?></p>
            </div>
            <a href="<?php echo $home_url; ?>atas" class="ambc-ver-todas">
                Ver todas
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2.5"
                     stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <polyline points="9 18 15 12 9 6"/>
                </svg>
            </a>
        </div>

        <?php
        $atas = new WP_Query( [
            'post_type'      => 'ata',
            'posts_per_page' => 3,
            'post_status'    => 'publish',
            'no_found_rows'  => true,
            'meta_key'       => 'ata_data_reuniao',
            'orderby'        => 'meta_value',
            'order'          => 'DESC',
        ] );
        ?>

        <div class="ambc-atas-home__list">
            <?php if ( $atas->have_posts() ) : ?>
                <?php while ( $atas->have_posts() ) : $atas->the_post();
                    $data_reuniao = get_post_meta( get_the_ID(), 'ata_data_reuniao', true );
                    $tipo         = get_post_meta( get_the_ID(), 'ata_tipo', true );
                    $arquivo      = get_post_meta( get_the_ID(), 'ata_arquivo', true );
                    $restrita     = get_post_meta( get_the_ID(), 'ata_restrita', true );
                    $tipo_label   = $tipo === 'extraordinaria' ? 'Extraordinária' : 'Ordinária';
                    $tipo_class   = $tipo === 'extraordinaria' ? 'tipo-ext' : 'tipo-ord';
                    $data_fmt     = $data_reuniao ? date_i18n( 'd/m/Y', strtotime( $data_reuniao ) ) : '—';
                ?>
                <div class="ambc-ata-item">
                    <div class="ambc-ata-item__icon" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                             stroke="var(--accent)" stroke-width="1.75"
                             stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                            <polyline points="14 2 14 8 20 8"/>
                        </svg>
                    </div>
                    <div class="ambc-ata-item__body">
                        <div class="ambc-ata-item__meta">
                            <span class="ambc-ata-tipo <?php echo esc_attr( $tipo_class ); ?>"><?php echo $tipo_label; ?></span>
                            <span class="ambc-ata-item__date"><?php echo $data_fmt; ?></span>
                        </div>
                        <h4><?php the_title(); ?></h4>
                    </div>
                    <div class="ambc-ata-item__action">
                        <a href="<?php the_permalink(); ?>"
                           class="ambc-btn ambc-btn--outline ambc-btn--sm">
                            Ver Ata
                        </a>
                        <?php if ( $arquivo ) : ?>
                            <a href="<?php echo esc_url( $arquivo ); ?>"
                               class="ambc-btn ambc-btn--solid ambc-btn--sm"
                               target="_blank" rel="noopener">
                                Download PDF
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endwhile; wp_reset_postdata(); ?>
            <?php else : ?>
                <p class="ambc-empty">Nenhuma ata publicada ainda.</p>
            <?php endif; ?>
        </div>

    </div>
</section>

<!-- ══════════════════════════════════════
     REDES SOCIAIS
══════════════════════════════════════ -->
<?php if ( $instagram_url ) : ?>
<section class="ambc-social">
    <div class="ambc-social__inner">

        <!-- Texto -->
        <div class="ambc-social__content">
            <span class="ambc-hero__label">Redes Sociais</span>
            <h2><?php echo esc_html( ambc_opt( 'social_titulo', 'Siga o Bairro Califórnia no Instagram' ) ); ?></h2>
            <p><?php echo esc_html( ambc_opt( 'social_desc', 'Acompanhe o dia a dia do bairro, eventos, fotos e novidades direto no nosso perfil.' ) ); ?></p>

            <div class="ambc-social__features">
                <div class="ambc-social__feature">
                    <div class="ambc-social__feature-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                             stroke="var(--accent)" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 13"/>
                            <path d="M22 16.92a19.79 19.79 0 0 0-3.07-8.63A19.5 19.5 0 0 0 13 4.69"/>
                            <path d="M2 2l20 20"/>
                        </svg>
                    </div>
                    <div>
                        <h4><?php echo esc_html( ambc_opt( 'social_feat1_titulo', 'Comunicação direta' ) ); ?></h4>
                        <p><?php echo esc_html( ambc_opt( 'social_feat1_desc', 'Avisos e informações em tempo real' ) ); ?></p>
                    </div>
                </div>
                <div class="ambc-social__feature">
                    <div class="ambc-social__feature-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                             stroke="var(--accent)" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="3" width="18" height="18" rx="2"/>
                            <circle cx="8.5" cy="8.5" r="1.5"/>
                            <polyline points="21 15 16 10 5 21"/>
                        </svg>
                    </div>
                    <div>
                        <h4><?php echo esc_html( ambc_opt( 'social_feat2_titulo', 'Fotos do bairro' ) ); ?></h4>
                        <p><?php echo esc_html( ambc_opt( 'social_feat2_desc', 'Registros de eventos e melhorias' ) ); ?></p>
                    </div>
                </div>
                <div class="ambc-social__feature">
                    <div class="ambc-social__feature-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                             stroke="var(--accent)" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                    </div>
                    <div>
                        <h4><?php echo esc_html( ambc_opt( 'social_feat3_titulo', 'Comunidade ativa' ) ); ?></h4>
                        <p><?php echo esc_html( ambc_opt( 'social_feat3_desc', 'Participação de moradores e associados' ) ); ?></p>
                    </div>
                </div>
            </div>

            <a href="<?php echo esc_url( $instagram_url ); ?>"
               class="ambc-btn ambc-btn--insta ambc-insta-btn--desktop"
               target="_blank" rel="noopener">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.75"
                     stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="2" y="2" width="20" height="20" rx="5" ry="5"/>
                    <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/>
                    <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>
                </svg>
                Seguir no Instagram
            </a>
        </div>

        <!-- Grid de fotos: feed real → galeria manual → placeholders -->
        <?php
        $shortcode   = get_theme_mod( 'ambc_social_shortcode', '' );
        $fotos_man   = [];
        for ( $i = 1; $i <= 6; $i++ ) {
            $f = get_theme_mod( "ambc_social_foto_{$i}", '' );
            if ( $f ) $fotos_man[] = $f;
        }
        $gradients = [
            'linear-gradient(135deg,#f4a56a,#e8834a)',
            'linear-gradient(135deg,#7cb87c,#5a9a5a)',
            'linear-gradient(135deg,#8cb8c8,#6a9aaa)',
            'linear-gradient(135deg,#3a5a4a,#2a4a3a)',
            'linear-gradient(135deg,#c8dde8,#a0c0d0)',
            'linear-gradient(135deg,#e8d8c8,#c8b8a8)',
        ];
        ?>

        <?php if ( $shortcode ) : ?>
            <!-- Opção 1: feed real do Instagram via shortcode -->
            <div class="ambc-social__feed">
                <?php echo do_shortcode( wp_kses_post( $shortcode ) ); ?>
            </div>

        <?php elseif ( $fotos_man ) : ?>
            <!-- Opção 3: galeria manual de fotos -->
            <div class="ambc-social__grid">
                <?php foreach ( $fotos_man as $foto ) : ?>
                    <a href="<?php echo esc_url( $instagram_url ); ?>"
                       class="ambc-social__photo"
                       style="background-image:url('<?php echo esc_url( $foto ); ?>');background-size:cover;background-position:center;"
                       target="_blank" rel="noopener"
                       aria-label="Ver no Instagram"></a>
                <?php endforeach; ?>
                <?php for ( $i = count( $fotos_man ); $i < 6; $i++ ) : ?>
                    <a href="<?php echo esc_url( $instagram_url ); ?>"
                       class="ambc-social__photo"
                       style="background:<?php echo $gradients[ $i ]; ?>"
                       target="_blank" rel="noopener"
                       aria-label="Ver no Instagram"></a>
                <?php endfor; ?>
            </div>

        <?php else : ?>
            <!-- Fallback: quadrados coloridos -->
            <div class="ambc-social__grid">
                <?php foreach ( $gradients as $g ) : ?>
                    <a href="<?php echo esc_url( $instagram_url ); ?>"
                       class="ambc-social__photo"
                       style="background:<?php echo $g; ?>"
                       target="_blank" rel="noopener"
                       aria-label="Ver no Instagram"></a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Botão mobile: aparece abaixo das fotos -->
        <a href="<?php echo esc_url( $instagram_url ); ?>"
           class="ambc-btn ambc-btn--insta ambc-insta-btn--mobile"
           target="_blank" rel="noopener">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="1.75"
                 stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="2" y="2" width="20" height="20" rx="5" ry="5"/>
                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/>
                <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>
            </svg>
            Seguir no Instagram
        </a>

    </div>
</section>
<?php endif; ?>

<?php get_footer(); ?>
