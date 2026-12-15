<?php
/**
 * Plugin Name: Gestion des Artistes
 * Description: Extension permettant de gérer une liste d'artistes (nom, prénom, types, bio, vidéo YouTube, CV, événements) dans le back-office.
 * Version: 1.3.0
 * Author: Cédryc Ruth (+ Google Mode IA)
 * Author URI: https://ledilettante.be
 * Text Domain: gestion-artistes
 */

// Empêcher l'accès direct au fichier
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function ga_register_post_type_and_taxonomy() {
    // 1. Custom Post Type : Artiste
    $labels_artiste = array(
        'name'               => 'Artistes',
        'singular_name'      => 'Artiste',
        'menu_name'          => 'Artistes',
        'add_new'            => 'Ajouter un artiste',
        'add_new_item'       => 'Ajouter un nouvel artiste',
        'edit_item'          => 'Modifier l\'artiste',
        'new_item'           => 'Nouvel artiste',
        'view_item'          => 'Voir l\'artiste',
        'search_items'       => 'Rechercher un artiste',
        'not_found'          => 'Aucun artiste trouvé',
    );

    $args_artiste = array(
        'labels'             => $labels_artiste,
        'public'             => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'menu_icon'          => 'dashicons-groups',
        'supports'           => array( 'thumbnail' ),
        'show_in_rest'       => true,
    );
    register_post_type( 'artiste', $args_artiste );

    // 2. Taxonomie : Types d'artistes
    $labels_type = array(
        'name'              => 'Types d\'artistes',
        'singular_name'     => 'Type d\'artiste',
        'search_items'      => 'Rechercher un type',
        'all_items'         => 'Tous les types',
        'edit_item'         => 'Modifier le type',
        'update_item'       => 'Mettre à jour le type',
        'add_new_item'      => 'Ajouter un nouveau type',
        'new_item_name'     => 'Nom du nouveau type',
        'menu_name'         => 'Types d\'artistes',
    );

    $args_type = array(
        'hierarchical'      => true,
        'labels'            => $labels_type,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'show_in_rest'      => true,
    );
    register_taxonomy( 'type_artiste', array( 'artiste' ), $args_type );
}
add_action( 'init', 'ga_register_post_type_and_taxonomy' );

// Charger la médiathèque WordPress sur la fiche artiste (pour le téléversement du CV)
function ga_enqueue_admin_media( $hook ) {
    global $post;
    if ( ( 'post.php' === $hook || 'post-new.php' === $hook ) && isset( $post->post_type ) && 'artiste' === $post->post_type ) {
        wp_enqueue_media();
    }
}
add_action( 'admin_enqueue_scripts', 'ga_enqueue_admin_media' );

// Convertir une URL YouTube en URL embed sécurisée
function ga_get_youtube_embed_url( $url ) {
    if ( empty( $url ) ) {
        return '';
    }
    $pattern = '%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?|shorts)/|.*[?&]v=)|youtu\.be/)([a-zA-Z0-9_-]{11})%i';
    if ( preg_match( $pattern, $url, $matches ) ) {
        return 'https://www.youtube-nocookie.com/embed/' . $matches[1];
    }
    return '';
}

// Création de la boîte personnalisée (Meta Box)
function ga_add_meta_boxes() {
    add_meta_box(
        'ga_artiste_infos',
        'Informations de l\'artiste',
        'ga_artiste_meta_box_callback',
        'artiste',
        'normal',
        'high'
    );
}
add_action( 'add_meta_boxes', 'ga_add_meta_boxes' );

// Affichage des champs HTML dans le back-office
function ga_artiste_meta_box_callback( $post ) {
    wp_nonce_field( 'ga_save_artiste_data', 'ga_artiste_nonce' );

    $prenom      = get_post_meta( $post->ID, '_ga_prenom', true );
    $nom         = get_post_meta( $post->ID, '_ga_nom', true );
    $bio         = get_post_meta( $post->ID, '_ga_bio', true );
    $youtube_url = get_post_meta( $post->ID, '_ga_youtube_url', true );
    $cv_url      = get_post_meta( $post->ID, '_ga_cv_url', true );
    $cv_texte    = get_post_meta( $post->ID, '_ga_cv_texte', true );
    $evenements  = get_post_meta( $post->ID, '_ga_evenements', true );

    if ( ! is_array( $evenements ) ) {
        $evenements = array();
    }

    // Rétrocompatibilité si une bio avait été saisie dans l'éditeur principal auparavant
    if ( '' === $bio && ! empty( $post->post_content ) ) {
        $bio = $post->post_content;
    }
    ?>
    <style>
        .ga-events-table { width: 100%; border-collapse: collapse; margin-top: 8px; margin-bottom: 10px; }
        .ga-events-table th { text-align: left; padding: 8px; background: #f0f0f1; border: 1px solid #dcdcde; }
        .ga-events-table td { padding: 8px; border: 1px solid #dcdcde; background: #fff; }
        .ga-events-table input { width: 100%; }
    </style>

    <p>
        <label for="ga_prenom"><strong>Prénom :</strong></label><br>
        <input type="text" id="ga_prenom" name="ga_prenom" value="<?php echo esc_attr( $prenom ); ?>" style="width:100%; max-width:400px;" required>
    </p>
    <p>
        <label for="ga_nom"><strong>Nom :</strong></label><br>
        <input type="text" id="ga_nom" name="ga_nom" value="<?php echo esc_attr( $nom ); ?>" style="width:100%; max-width:400px;" required>
    </p>
    <p>
        <label for="ga_bio"><strong>Biographie :</strong></label><br>
        <?php
        wp_editor(
            $bio,
            'ga_bio',
            array(
                'textarea_name' => 'ga_bio',
                'textarea_rows' => 7,
                'media_buttons' => false,
                'teeny'         => true,
            )
        );
        ?>
    </p>

    <hr style="margin: 20px 0;">

    <div class="ga-events-admin-box">
        <label><strong>Événements de l'artiste (Date, Titre, Lieu) :</strong></label>
        <table class="ga-events-table" id="ga-events-table">
            <thead>
                <tr>
                    <th style="width: 170px;">Date</th>
                    <th>Titre de l'événement</th>
                    <th>Lieu</th>
                    <th style="width: 90px;">Action</th>
                </tr>
            </thead>
            <tbody id="ga-events-tbody">
                <?php if ( ! empty( $evenements ) ) : ?>
                    <?php foreach ( $evenements as $evt ) : ?>
                        <tr class="ga-event-row">
                            <td><input type="date" name="ga_event_date[]" value="<?php echo esc_attr( $evt['date'] ?? '' ); ?>"></td>
                            <td><input type="text" name="ga_event_titre[]" value="<?php echo esc_attr( $evt['titre'] ?? '' ); ?>" placeholder="Ex : Spectacle, Tournage, Concert..."></td>
                            <td><input type="text" name="ga_event_lieu[]" value="<?php echo esc_attr( $evt['lieu'] ?? '' ); ?>" placeholder="Ex : Théâtre Royal, Bruxelles"></td>
                            <td><button type="button" class="button ga-remove-event">Supprimer</button></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
        <button type="button" class="button button-secondary" id="ga-add-event">+ Ajouter un événement</button>
    </div>

    <hr style="margin: 20px 0;">

    <p>
        <label for="ga_youtube_url"><strong>URL de la vidéo YouTube :</strong></label><br>
        <input type="url" id="ga_youtube_url" name="ga_youtube_url" value="<?php echo esc_url( $youtube_url ); ?>" style="width:100%; max-width:500px;" placeholder="https://www.youtube.com/watch?v=...">
    </p>
    <p>
        <label for="ga_cv_url"><strong>Fichier CV (PDF / DOC) :</strong></label><br>
        <input type="url" id="ga_cv_url" name="ga_cv_url" value="<?php echo esc_url( $cv_url ); ?>" style="width:100%; max-width:400px;" placeholder="https://...">
        <button type="button" class="button" id="ga-upload-cv">Choisir / Téléverser un CV</button>
        <button type="button" class="button button-link-delete" id="ga-remove-cv" style="<?php echo $cv_url ? '' : 'display:none;'; ?>">Supprimer</button>
    </p>
    <p>
        <label for="ga_cv_texte"><strong>CV (texte / parcours) :</strong></label><br>
        <?php
        wp_editor(
            $cv_texte,
            'ga_cv_texte',
            array(
                'textarea_name' => 'ga_cv_texte',
                'textarea_rows' => 6,
                'media_buttons' => false,
                'teeny'         => true,
            )
        );
        ?>
    </p>

    <script>
    jQuery(document).ready(function($) {
        // Gestion du téléversement CV
        var frame;
        $('#ga-upload-cv').on('click', function(e) {
            e.preventDefault();
            if (frame) {
                frame.open();
                return;
            }
            frame = wp.media({
                title: 'Sélectionner ou téléverser un CV',
                button: { text: 'Utiliser ce CV' },
                multiple: false
            });
            frame.on('select', function() {
                var attachment = frame.state().get('selection').first().toJSON();
                $('#ga_cv_url').val(attachment.url);
                $('#ga-remove-cv').show();
            });
            frame.open();
        });

        $('#ga-remove-cv').on('click', function(e) {
            e.preventDefault();
            $('#ga_cv_url').val('');
            $(this).hide();
        });

        // Gestion dynamique des événements
        $('#ga-add-event').on('click', function(e) {
            e.preventDefault();
            var rowHtml = '<tr class="ga-event-row">' +
                '<td><input type="date" name="ga_event_date[]" value=""></td>' +
                '<td><input type="text" name="ga_event_titre[]" value="" placeholder="Ex : Spectacle, Tournage, Concert..."></td>' +
                '<td><input type="text" name="ga_event_lieu[]" value="" placeholder="Ex : Théâtre Royal, Bruxelles"></td>' +
                '<td><button type="button" class="button ga-remove-event">Supprimer</button></td>' +
                '</tr>';
            $('#ga-events-tbody').append(rowHtml);
        });

        $(document).on('click', '.ga-remove-event', function(e) {
            e.preventDefault();
            $(this).closest('tr').remove();
        });
    });
    </script>
    <?php
}

// Sauvegarde des données
function ga_save_artiste_meta( $post_id ) {
    if ( ! isset( $_POST['ga_artiste_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ga_artiste_nonce'] ) ), 'ga_save_artiste_data' ) ) {
        return;
    }
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    if ( isset( $_POST['ga_prenom'] ) ) {
        update_post_meta( $post_id, '_ga_prenom', sanitize_text_field( wp_unslash( $_POST['ga_prenom'] ) ) );
    }
    if ( isset( $_POST['ga_nom'] ) ) {
        update_post_meta( $post_id, '_ga_nom', sanitize_text_field( wp_unslash( $_POST['ga_nom'] ) ) );
    }
    if ( isset( $_POST['ga_bio'] ) ) {
        update_post_meta( $post_id, '_ga_bio', wp_kses_post( wp_unslash( $_POST['ga_bio'] ) ) );
    }
    if ( isset( $_POST['ga_youtube_url'] ) ) {
        update_post_meta( $post_id, '_ga_youtube_url', esc_url_raw( wp_unslash( $_POST['ga_youtube_url'] ) ) );
    }
    if ( isset( $_POST['ga_cv_url'] ) ) {
        update_post_meta( $post_id, '_ga_cv_url', esc_url_raw( wp_unslash( $_POST['ga_cv_url'] ) ) );
    }
    if ( isset( $_POST['ga_cv_texte'] ) ) {
        update_post_meta( $post_id, '_ga_cv_texte', wp_kses_post( wp_unslash( $_POST['ga_cv_texte'] ) ) );
    }

    // Sauvegarde et tri chronologique des événements
    $evenements_propres = array();
    if ( isset( $_POST['ga_event_titre'] ) && is_array( $_POST['ga_event_titre'] ) ) {
        $dates  = isset( $_POST['ga_event_date'] ) && is_array( $_POST['ga_event_date'] ) ? wp_unslash( $_POST['ga_event_date'] ) : array();
        $titres = wp_unslash( $_POST['ga_event_titre'] );
        $lieux  = isset( $_POST['ga_event_lieu'] ) && is_array( $_POST['ga_event_lieu'] ) ? wp_unslash( $_POST['ga_event_lieu'] ) : array();

        foreach ( $titres as $index => $titre_brut ) {
            $date_val  = isset( $dates[ $index ] ) ? sanitize_text_field( $dates[ $index ] ) : '';
            $titre_val = sanitize_text_field( $titre_brut );
            $lieu_val  = isset( $lieux[ $index ] ) ? sanitize_text_field( $lieux[ $index ] ) : '';

            if ( '' !== $date_val || '' !== $titre_val || '' !== $lieu_val ) {
                $evenements_propres[] = array(
                    'date'  => $date_val,
                    'titre' => $titre_val,
                    'lieu'  => $lieu_val,
                );
            }
        }

        usort( $evenements_propres, function( $a, $b ) {
            return strcmp( $a['date'], $b['date'] );
        } );
    }
    update_post_meta( $post_id, '_ga_evenements', $evenements_propres );
}
add_action( 'save_post_artiste', 'ga_save_artiste_meta' );

// 1. Mettre à jour le titre du post avec "Prénom Nom" automatiquement
function ga_auto_generate_title( $data, $postarr ) {
    if ( $data['post_type'] === 'artiste' && isset( $_POST['ga_prenom'], $_POST['ga_nom'] ) ) {
        $prenom = sanitize_text_field( wp_unslash( $_POST['ga_prenom'] ) );
        $nom    = sanitize_text_field( wp_unslash( $_POST['ga_nom'] ) );
        $data['post_title'] = trim( $prenom . ' ' . $nom );
    }
    return $data;
}
add_filter( 'wp_insert_post_data', 'ga_auto_generate_title', 10, 2 );

// 2. Personnaliser les colonnes de la liste dans le back-office
function ga_set_custom_columns( $columns ) {
    return array(
        'cb'                    => $columns['cb'],
        'nom'                   => 'Nom',
        'prenom'                => 'Prénom',
        'taxonomy-type_artiste' => 'Types',
        'medias'                => 'Contenus',
        'date'                  => 'Date d\'ajout',
    );
}
add_filter( 'manage_artiste_posts_columns', 'ga_set_custom_columns' );

// 3. Remplir les colonnes avec les valeurs enregistrées
function ga_custom_column_content( $column, $post_id ) {
    if ( $column === 'nom' ) {
        echo '<strong><a href="' . esc_url( get_edit_post_link( $post_id ) ) . '">' . esc_html( get_post_meta( $post_id, '_ga_nom', true ) ) . '</a></strong>';
    }
    if ( $column === 'prenom' ) {
        echo esc_html( get_post_meta( $post_id, '_ga_prenom', true ) );
    }
    if ( $column === 'medias' ) {
        $has_bio = ! empty( trim( wp_strip_all_tags( get_post_meta( $post_id, '_ga_bio', true ) ) ) );
        $has_yt  = ! empty( get_post_meta( $post_id, '_ga_youtube_url', true ) );
        $has_cv  = ! empty( get_post_meta( $post_id, '_ga_cv_url', true ) ) || ! empty( trim( wp_strip_all_tags( get_post_meta( $post_id, '_ga_cv_texte', true ) ) ) );
        $evts    = get_post_meta( $post_id, '_ga_evenements', true );
        $nb_evts = is_array( $evts ) ? count( $evts ) : 0;

        $items = array();
        if ( $has_bio ) {
            $items[] = 'Bio';
        }
        if ( $nb_evts > 0 ) {
            $items[] = $nb_evts . ' événement' . ( $nb_evts > 1 ? 's' : '' );
        }
        if ( $has_yt ) {
            $items[] = 'YouTube';
        }
        if ( $has_cv ) {
            $items[] = 'CV';
        }
        echo esc_html( ! empty( $items ) ? implode( ' • ', $items ) : '—' );
    }
}
add_action( 'manage_artiste_posts_custom_column', 'ga_custom_column_content', 10, 2 );

// Création du shortcode [liste_artistes] avec filtres, recherche en direct et compteur
function ga_shortcode_liste_artistes( $atts ) {
    $atts = shortcode_atts( array(
        'type'  => '',
        'limit' => -1,
    ), $atts, 'liste_artistes' );

    $args = array(
        'post_type'      => 'artiste',
        'post_status'    => 'publish',
        'posts_per_page' => intval( $atts['limit'] ),
        'orderby'        => 'title',
        'order'          => 'ASC',
    );

    if ( ! empty( $atts['type'] ) ) {
        $args['tax_query'] = array(
            array(
                'taxonomy' => 'type_artiste',
                'field'    => 'slug',
                'terms'    => sanitize_text_field( $atts['type'] ),
            ),
        );
    }

    $query = new WP_Query( $args );
    $total_initial = $query->found_posts;

    $tous_les_types = get_terms( array(
        'taxonomy'   => 'type_artiste',
        'hide_empty' => true,
    ) );

    ob_start();

    if ( $query->have_posts() ) {
        ?>
        <div class="ga-annuaire-wrapper">
            <div class="ga-outils-haut">
                <input type="search" id="ga-recherche" class="ga-recherche-input" placeholder="Rechercher un nom ou prénom...">
                <div class="ga-compteur-artistes">
                    <span id="ga-nombre-affiches"><?php echo esc_html( $total_initial ); ?></span>
                    <span id="ga-libelle-compteur"><?php echo ( $total_initial > 1 ) ? 'artistes affichés' : 'artiste affiché'; ?></span>
                </div>
            </div>

            <?php if ( empty( $atts['type'] ) && ! empty( $tous_les_types ) && ! is_wp_error( $tous_les_types ) ) : ?>
                <div class="ga-filtres-container">
                    <button type="button" class="ga-filtre-btn active" data-filtre="tous">Tous</button>
                    <?php foreach ( $tous_les_types as $type ) : ?>
                        <button type="button" class="ga-filtre-btn" data-filtre="<?php echo esc_attr( $type->slug ); ?>">
                            <?php echo esc_html( $type->name ); ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div class="ga-grille-artistes">
                <?php while ( $query->have_posts() ) : $query->the_post();
                    $post_id     = get_the_ID();
                    $prenom      = get_post_meta( $post_id, '_ga_prenom', true );
                    $nom         = get_post_meta( $post_id, '_ga_nom', true );
                    $nom_complet = trim( $prenom . ' ' . $nom );
                    $types       = get_the_terms( $post_id, 'type_artiste' );

                    $slugs_types = array();
                    if ( $types && ! is_wp_error( $types ) ) {
                        $slugs_types = wp_list_pluck( $types, 'slug' );
                    }
                ?>
                    <div class="ga-carte-artiste"
                         data-types="<?php echo esc_attr( implode( ' ', $slugs_types ) ); ?>"
                         data-nom="<?php echo esc_attr( mb_strtolower( $nom_complet, 'UTF-8' ) ); ?>">
                        <a href="<?php echo esc_url( get_permalink() ); ?>" class="ga-carte-lien">
                            <?php if ( has_post_thumbnail() ) : ?>
                                <?php the_post_thumbnail( 'medium' ); ?>
                            <?php else : ?>
                                <div class="ga-placeholder-photo">Aucune photo</div>
                            <?php endif; ?>

                            <div class="ga-artiste-nom">
                                <?php echo esc_html( $nom_complet ); ?>
                            </div>

                            <?php if ( $types && ! is_wp_error( $types ) ) :
                                $liste_types = wp_list_pluck( $types, 'name' );
                            ?>
                                <div class="ga-artiste-types">
                                    <?php echo esc_html( implode( ', ', $liste_types ) ); ?>
                                </div>
                            <?php endif; ?>
                        </a>
                    </div>
                <?php endwhile; ?>
            </div>

            <div id="ga-aucun-resultat" class="ga-aucun-resultat">
                Aucun artiste ne correspond à votre recherche.
            </div>
        </div>
        <?php
        wp_reset_postdata();
    } else {
        echo 'Aucun artiste à afficher pour le moment.';
    }
    return ob_get_clean();
}
add_shortcode( 'liste_artistes', 'ga_shortcode_liste_artistes' );

// Affichage personnalisé de la page de profil d'un artiste
function ga_afficher_profil_artiste( $content ) {
    if ( is_singular( 'artiste' ) && in_the_loop() && is_main_query() ) {
        $post_id     = get_the_ID();
        $prenom      = get_post_meta( $post_id, '_ga_prenom', true );
        $nom         = get_post_meta( $post_id, '_ga_nom', true );
        $bio         = get_post_meta( $post_id, '_ga_bio', true );
        $youtube_url = get_post_meta( $post_id, '_ga_youtube_url', true );
        $cv_url      = get_post_meta( $post_id, '_ga_cv_url', true );
        $cv_texte    = get_post_meta( $post_id, '_ga_cv_texte', true );
        $evenements  = get_post_meta( $post_id, '_ga_evenements', true );
        $types       = get_the_terms( $post_id, 'type_artiste' );
        $embed_url   = ga_get_youtube_embed_url( $youtube_url );

        $bio_a_afficher = ! empty( trim( wp_strip_all_tags( $bio ) ) ) ? wpautop( $bio ) : $content;

        ob_start();
        ?>
        <style>
            .ga-profil-container {
                display: flex;
                flex-wrap: wrap;
                gap: 30px;
                margin: 20px 0;
                padding: 25px;
                background: #f9f9f9;
                border-radius: 8px;
                border: 1px solid #eaeaea;
            }
            .ga-profil-photo {
                flex: 0 0 280px;
                max-width: 100%;
            }
            .ga-profil-photo img {
                width: 100%;
                height: auto;
                border-radius: 6px;
                display: block;
            }
            .ga-profil-details {
                flex: 1;
                min-width: 250px;
            }
            .ga-profil-badges {
                display: flex;
                flex-wrap: wrap;
                gap: 8px;
                margin-bottom: 20px;
            }
            .ga-profil-badge {
                background: #222;
                color: #fff;
                padding: 4px 12px;
                border-radius: 20px;
                font-size: 0.85em;
            }
            .ga-profil-bio {
                line-height: 1.6;
                color: #333;
            }
            .ga-profil-cv-btn {
                display: inline-block;
                margin-top: 15px;
                padding: 8px 14px;
                background: #222;
                color: #fff !important;
                text-decoration: none;
                border-radius: 5px;
                font-size: 0.9em;
            }
            .ga-profil-events,
            .ga-profil-cv-texte,
            .ga-profil-video {
                margin-top: 22px;
                padding-top: 16px;
                border-top: 1px solid #e2e2e2;
            }
            .ga-events-list {
                list-style: none;
                margin: 10px 0 0;
                padding: 0;
                display: flex;
                flex-direction: column;
                gap: 10px;
            }
            .ga-event-item {
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                gap: 12px;
                padding: 10px 14px;
                background: #fff;
                border: 1px solid #e2e2e2;
                border-radius: 6px;
            }
            .ga-event-date {
                background: #222;
                color: #fff;
                padding: 4px 10px;
                border-radius: 4px;
                font-size: 0.85em;
                font-weight: 600;
            }
            .ga-event-titre {
                font-weight: 700;
                color: #111;
            }
            .ga-event-lieu {
                color: #555;
                font-size: 0.92em;
            }
            .ga-youtube-responsive {
                position: relative;
                width: 100%;
                padding-bottom: 56.25%;
                border-radius: 6px;
                overflow: hidden;
                background: #000;
            }
            .ga-youtube-responsive iframe {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                border: 0;
            }
            .ga-retour-lien {
                display: inline-block;
                margin-top: 20px;
                text-decoration: none;
                font-weight: bold;
            }
        </style>

        <div class="ga-profil-container">
            <?php if ( has_post_thumbnail( $post_id ) ) : ?>
                <div class="ga-profil-photo">
                    <?php echo get_the_post_thumbnail( $post_id, 'large' ); ?>
                </div>
            <?php endif; ?>

            <div class="ga-profil-details">
                <?php if ( $types && ! is_wp_error( $types ) ) : ?>
                    <div class="ga-profil-badges">
                        <?php foreach ( $types as $type ) : ?>
                            <span class="ga-profil-badge"><?php echo esc_html( $type->name ); ?></span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <div class="ga-profil-bio">
                    <h3>Biographie</h3>
                    <?php
                    if ( ! empty( trim( wp_strip_all_tags( $bio_a_afficher ) ) ) ) {
                        echo wp_kses_post( $bio_a_afficher );
                    } else {
                        echo '<p><em>Aucune biographie renseignée pour cet artiste.</em></p>';
                    }
                    ?>
                </div>

                <?php if ( is_array( $evenements ) && ! empty( $evenements ) ) : ?>
                    <div class="ga-profil-events">
                        <h3>Événements</h3>
                        <ul class="ga-events-list">
                            <?php foreach ( $evenements as $evt ) :
                                $date_formatee = '';
                                if ( ! empty( $evt['date'] ) ) {
                                    $timestamp = strtotime( $evt['date'] );
                                    $date_formatee = $timestamp ? wp_date( 'j F Y', $timestamp ) : $evt['date'];
                                }
                            ?>
                                <li class="ga-event-item">
                                    <?php if ( $date_formatee ) : ?>
                                        <span class="ga-event-date"><?php echo esc_html( $date_formatee ); ?></span>
                                    <?php endif; ?>
                                    <?php if ( ! empty( $evt['titre'] ) ) : ?>
                                        <span class="ga-event-titre"><?php echo esc_html( $evt['titre'] ); ?></span>
                                    <?php endif; ?>
                                    <?php if ( ! empty( $evt['lieu'] ) ) : ?>
                                        <span class="ga-event-lieu">— <?php echo esc_html( $evt['lieu'] ); ?></span>
                                    <?php endif; ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <?php if ( $cv_url ) : ?>
                    <a href="<?php echo esc_url( $cv_url ); ?>" target="_blank" rel="noopener noreferrer" class="ga-profil-cv-btn">
                        Télécharger le CV
                    </a>
                <?php endif; ?>

                <?php if ( ! empty( trim( wp_strip_all_tags( $cv_texte ) ) ) ) : ?>
                    <div class="ga-profil-cv-texte">
                        <h3>CV</h3>
                        <?php echo wp_kses_post( wpautop( $cv_texte ) ); ?>
                    </div>
                <?php endif; ?>

                <?php if ( $embed_url ) : ?>
                    <div class="ga-profil-video">
                        <h3>Vidéo</h3>
                        <div class="ga-youtube-responsive">
                            <iframe
                                src="<?php echo esc_url( $embed_url ); ?>"
                                title="Vidéo de <?php echo esc_attr( trim( $prenom . ' ' . $nom ) ); ?>"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                allowfullscreen
                            ></iframe>
                        </div>
                    </div>
                <?php endif; ?>

                <a href="javascript:history.back()" class="ga-retour-lien">&larr; Retour à la liste</a>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }

    return $content;
}
add_filter( 'the_content', 'ga_afficher_profil_artiste' );

// Charger les fichiers CSS et JS de l'extension
function ga_enqueue_assets() {
    wp_enqueue_style(
        'ga-style',
        plugin_dir_url( __FILE__ ) . 'assets/gestion-artistes.css',
        array(),
        '1.3.0'
    );

    wp_enqueue_script(
        'ga-script',
        plugin_dir_url( __FILE__ ) . 'assets/gestion-artistes.js',
        array(),
        '1.3.0',
        true
    );
}
add_action( 'wp_enqueue_scripts', 'ga_enqueue_assets' );