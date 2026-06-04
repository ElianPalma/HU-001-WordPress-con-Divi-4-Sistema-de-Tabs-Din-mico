<?php
if ( ! function_exists( 'registrar_cpt_tab_servicio' ) ) {
    function registrar_cpt_tab_servicio() {
        $labels = array(
            'name'               => 'Tabs de Servicios',
            'singular_name'      => 'Tab de Servicio',
            'menu_name'          => 'Tabs de Servicios',
            'add_new'            => 'Añadir Nuevo',
            'add_new_item'       => 'Añadir Nuevo Tab de Servicio',
            'edit_item'          => 'Editar Tab de Servicio',
            'all_items'          => 'Todos los Tabs',
        );
        $args = array(
            'labels'             => $labels,
            'public'             => true,
            'show_ui'            => true,
            'show_in_menu'       => true,
            'supports'           => array( 'title', 'editor', 'thumbnail' ),
            'show_in_rest'       => true,
            'has_archive'        => false,
        );
        register_post_type( 'tab_servicio', $args );
    }
    add_action( 'init', 'registrar_cpt_tab_servicio' );
}

if ( ! function_exists( 'sc_sistema_tabs_dinamico' ) ) {
    function sc_sistema_tabs_dinamico( $atts ) {
        $query_args = array(
            'post_type'      => 'tab_servicio',
            'posts_per_page' => 3,
            'orderby'        => 'date',
            'order'          => 'ASC'
        );
        
        $tabs_query = new WP_Query( $query_args );
        
        if ( ! $tabs_query->have_posts() ) {
            return '<p>No hay servicios disponibles.</p>';
        }
        
        $posts_data = array();
        while ( $tabs_query->have_posts() ) {
            $tabs_query->the_post();
            $posts_data[] = array(
                'id'      => 'tab-' . get_the_ID(),
                'title'   => get_the_title(),
                'content' => apply_filters( 'the_content', get_the_content() )
            );
        }
        wp_reset_postdata();
        
        ob_start(); ?>
        <div class="tabs-container">
            <ul class="tabs-nav">
                <?php foreach ( $posts_data as $index => $tab ) : ?>
                    <li class="tab-link <?php echo $index === 0 ? 'active-tab' : ''; ?>" data-tab="<?php echo esc_attr( $tab['id'] ); ?>">
                        <?php echo esc_html( $tab['title'] ); ?>
                    </li>
                <?php endforeach; ?>
            </ul>
            <div class="tabs-content">
                <?php foreach ( $posts_data as $index => $tab ) : ?>
                    <div id="<?php echo esc_attr( $tab['id'] ); ?>" class="tab-panel <?php echo $index === 0 ? 'active-panel' : ''; ?>">
                        <?php echo $tab['content']; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }
    add_shortcode( 'sistema_tabs', 'sc_sistema_tabs_dinamico' );
}

if ( ! function_exists( 'encolar_recursos_sistema_tabs' ) ) {
    function encolar_recursos_sistema_tabs() {
        wp_enqueue_style( 'sistema-tabs-estilos', get_stylesheet_directory_uri() . '/style.css', array(), time() );
    }
    add_action( 'wp_enqueue_scripts', 'encolar_recursos_sistema_tabs' );
}

if ( ! function_exists( 'inyectar_js_sistema_tabs' ) ) {
    function inyectar_js_sistema_tabs() {
        ?>
        <script>
        document.addEventListener('click', function (e) {
            const link = e.target.closest('.tab-link');
            if (!link) return;

            e.preventDefault();

            const container = link.closest('.tabs-container');
            if (!container) return;

            container.querySelectorAll('.tab-link').forEach(item => item.classList.remove('active-tab'));
            container.querySelectorAll('.tab-panel').forEach(panel => panel.classList.remove('active-panel'));

            link.classList.add('active-tab');

            const targetTabId = link.getAttribute('data-tab');
            const targetPanel = container.querySelector('#' + targetTabId);

            if (targetPanel) {
                targetPanel.classList.add('active-panel');
            }
        });
        </script>
        <?php
    }
    add_action( 'wp_footer', 'inyectar_js_sistema_tabs', 100 );
}

if ( ! function_exists( 'activar_divi_en_tabs_servicio' ) ) {
    function activar_divi_en_tabs_servicio( $post_types ) {
        $post_types[] = 'tab_servicio';
        return $post_types;
    }
    add_filter( 'et_builder_default_post_types', 'activar_divi_en_tabs_servicio' );
}