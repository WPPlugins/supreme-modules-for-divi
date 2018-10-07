<?php

require_once plugin_dir_path( __FILE__ ) . 'class.settings-api.php';
require_once plugin_dir_path( __FILE__ ) . 'class.page-settings.php';

function dsm_setting_get_option( $option, $section, $default = '' ) {

    $options = get_option( $section );

    if ( isset( $options[$option] ) ) {
        return $options[$option];
    }

    return $default;
}

if ( dsm_setting_get_option( 'dsm_use_scheduled_content', 'dsm_general' ) == 'on' ) {
    add_filter('et_pb_all_fields_unprocessed_et_pb_section', 'dsm_add_section_setting');
    function dsm_add_section_setting($fields_unprocessed) {
        $fields = [];
        $fields['dsm_section_schedule_visibility'] = array(
            'label'            => esc_html__( 'Use Scheduled Content Visibility', 'dsm-supreme-modules-for-divi' ),
            'type'            => 'yes_no_button',
            'option_category' => 'configuration',
            'options'         => array(
                'off' => esc_html__( 'No', 'dsm-supreme-modules-for-divi' ),
                'on'  => esc_html__( 'Yes', 'dsm-supreme-modules-for-divi' ),
            ),
            'default_on_front' => 'off',
            'tab_slug'        => 'custom_css',
            'toggle_slug'     => 'visibility',
            'description'      => esc_html__( 'Here you can choose whether your Section will show or hide depending on the given date/time.', 'dsm-supreme-modules-for-divi' ),
        );
        $fields['dsm_section_schedule_show_hide'] = array(
            'label'            => esc_html__( 'Show or Hide Section', 'dsm-supreme-modules-for-divi' ),
            'type'            => 'select',
            'option_category' => 'configuration',
            'options'         => array(
                'start' => esc_html__( 'Show', 'dsm-supreme-modules-for-divi' ),
                'end'  => esc_html__( 'Hide', 'dsm-supreme-modules-for-divi' ),
            ),
            'default_on_front' => 'start',
            'tab_slug'        => 'custom_css',
            'toggle_slug'     => 'visibility',
            'show_if' => array(
                'dsm_section_schedule_visibility' => 'on',
            ),
        );
        $fields['dsm_section_schedule_after_datetime'] = array(
            'default'         => '',
            'label'           => esc_html__( 'Schedule a Date/Time', 'dsm-supreme-modules-for-divi' ),
            'type'            => 'date_picker',
            'tab_slug'        => 'custom_css',
            'toggle_slug'     => 'visibility',
            'show_if' => array(
                'dsm_section_schedule_visibility' => 'on',
            ),
        );
        return array_merge($fields_unprocessed, $fields);
    }

    add_filter( 'et_module_shortcode_output', 'output_section', 10, 3 );
    function output_section( $output, $render_slug, $module ) {
        if ('et_pb_section' !== $render_slug) {
            return $output;
        } else if ('on' !== $module->props['dsm_section_schedule_visibility']) {
            return $output;
        } else {
            $dsm_section_schedule_visibility = $module->props['dsm_section_schedule_visibility'];
            $dsm_section_schedule_show_hide = $module->props['dsm_section_schedule_show_hide'];
            $dsm_section_schedule_after_datetime = $module->props['dsm_section_schedule_after_datetime'];

            $dsm_section_class_output = '';
            if ($dsm_section_schedule_visibility == 'on') {
                $dsm_section_class_output .= ' dsm_schedule_visibility';
            }
            $output = str_replace('class="et_pb_section ', 'data-dsm-' . esc_html($dsm_section_schedule_show_hide) . '="' . esc_html($dsm_section_schedule_after_datetime) . '" class="et_pb_section'. $dsm_section_class_output .' ', $output);
            return $output;
        }
    }

    add_filter('et_pb_all_fields_unprocessed_et_pb_row', 'dsm_add_row_setting');
    function dsm_add_row_setting($fields_unprocessed) {
        $fields = [];
        $fields['dsm_row_schedule_visibility'] = array(
            'label'            => esc_html__( 'Use Scheduled Content Visibility', 'dsm-supreme-modules-for-divi' ),
            'type'            => 'yes_no_button',
            'option_category' => 'configuration',
            'options'         => array(
                'off' => esc_html__( 'No', 'dsm-supreme-modules-for-divi' ),
                'on'  => esc_html__( 'Yes', 'dsm-supreme-modules-for-divi' ),
            ),
            'default_on_front' => 'off',
            'tab_slug'        => 'custom_css',
            'toggle_slug'     => 'visibility',
            'description'      => esc_html__( 'Here you can choose whether your Row will show/hide depending on the given date/time.', 'dsm-supreme-modules-for-divi' ),
        );
        $fields['dsm_row_schedule_show_hide'] = array(
            'label'            => esc_html__( 'Show or Hide Row', 'dsm-supreme-modules-for-divi' ),
            'type'            => 'select',
            'option_category' => 'configuration',
            'options'         => array(
                'start' => esc_html__( 'Show', 'dsm-supreme-modules-for-divi' ),
                'end'  => esc_html__( 'Hide', 'dsm-supreme-modules-for-divi' ),
            ),
            'default_on_front' => 'start',
            'tab_slug'        => 'custom_css',
            'toggle_slug'     => 'visibility',
            'show_if' => array(
                'dsm_row_schedule_visibility' => 'on',
            ),
        );
        $fields['dsm_row_schedule_after_datetime'] = array(
            'default'         => '',
            'label'           => esc_html__( 'Schedule a Date/Time', 'dsm-supreme-modules-for-divi' ),
            'type'            => 'date_picker',
            'tab_slug'        => 'custom_css',
            'toggle_slug'     => 'visibility',
            'show_if' => array(
                'dsm_row_schedule_visibility' => 'on',
            ),
        );
        return array_merge($fields_unprocessed, $fields);
    }

    add_filter( 'et_module_shortcode_output', 'output_row', 10, 3 );
    function output_row( $output, $render_slug, $module ) {
        if ('et_pb_row' !== $render_slug) {
            return $output;
        } else if ('on' !== $module->props['dsm_row_schedule_visibility']) {
            return $output;
        } else {
            $dsm_row_schedule_visibility = $module->props['dsm_row_schedule_visibility'];
            $dsm_row_schedule_show_hide = $module->props['dsm_row_schedule_show_hide'];
            $dsm_row_schedule_after_datetime = $module->props['dsm_row_schedule_after_datetime'];

            $dsm_row_class_output = '';
            if ($dsm_row_schedule_visibility == 'on') {
                $dsm_row_class_output .= ' dsm_schedule_visibility';
            }
            $output = str_replace('class="et_pb_row ', 'data-dsm-' . esc_html($dsm_row_schedule_show_hide) . '="' . esc_html($dsm_row_schedule_after_datetime) . '" class="et_pb_row'. $dsm_row_class_output .' ', $output);
            return $output;
        }
    }

}

// Load custom CF7
if( ! function_exists( 'dsm_et_builder_load_actions' )) {
    function dsm_et_builder_load_actions( $actions ) {
        $actions[] = 'dsm_load_cf7_library';

        return $actions;
    }
}

add_filter( 'et_builder_load_actions', 'dsm_et_builder_load_actions' );

if( ! function_exists( 'dsm_load_cf7_library' )) {
function dsm_load_cf7_library() {
    if ( ! wp_verify_nonce( $_POST['et_admin_load_nonce'], 'et_admin_load_nonce' ) ) {
            wp_die();
        }  
        echo do_shortcode( '[contact-form-7 id="' . $_POST['cf7_library'] . '"]' );
        wp_die();
    }
}
add_action( 'wp_ajax_nopriv_dsm_load_cf7_library', 'dsm_load_cf7_library' );
add_action( 'wp_ajax_dsm_load_cf7_library', 'dsm_load_cf7_library' );

remove_action( 'wpcf7_init', 'wpcf7_add_shortcode_submit', 20 );
add_action( 'wpcf7_init', 'dsm_wpcf7_add_form_tag_submit' );
if ( !function_exists('dsm_wpcf7_add_form_tag_submit') ) {
    function dsm_wpcf7_add_form_tag_submit() {
        wpcf7_add_form_tag( 'submit', 'dsm_wpcf7_submit_form_tag_handler' );
    }
}

if ( !function_exists('dsm_wpcf7_submit_form_tag_handler') ) {
    function dsm_wpcf7_submit_form_tag_handler( $tag ) {
        $class = wpcf7_form_controls_class( $tag->type . ' et_pb_button' );

        $atts = array();

        $atts['class'] = $tag->get_class_option( $class );
        $atts['id'] = $tag->get_id_option();
        $atts['tabindex'] = $tag->get_option( 'tabindex', 'signed_int', true );

        $value = isset( $tag->values[0] ) ? $tag->values[0] : '';

        if ( empty( $value ) ) {
            $value = __( 'Send', 'contact-form-7' );
        }

        $atts['type'] = 'submit';
        $atts['value'] = $value;

        $atts = wpcf7_format_atts( $atts );

       // $html = sprintf( '<input %1$s />', $atts );
        $html = '<button ' . $atts . '>' . esc_attr( $value ) .  '</button>';

        return $html;
    }
}

remove_action( 'wpcf7_init', 'wpcf7_add_form_tag_select', 20 );
add_action( 'wpcf7_init', 'dsm_wpcf7_add_form_tag_select' );

function dsm_wpcf7_add_form_tag_select() {
    wpcf7_add_form_tag( array( 'select', 'select*' ),
        'dsm_wpcf7_select_form_tag_handler',
        array(
            'name-attr' => true,
            'selectable-values' => true,
        )
    );
}

function dsm_wpcf7_select_form_tag_handler( $tag ) {
    if ( empty( $tag->name ) ) {
        return '';
    }

    $validation_error = wpcf7_get_validation_error( $tag->name );

    $class = wpcf7_form_controls_class( $tag->type );

    if ( $validation_error ) {
        $class .= ' wpcf7-not-valid';
    }

    $atts = array();

    $atts['class'] = $tag->get_class_option( $class . ' et_pb_contact_select input' );
    $atts['id'] = $tag->get_id_option();
    $atts['tabindex'] = $tag->get_option( 'tabindex', 'signed_int', true );

    if ( $tag->is_required() ) {
        $atts['aria-required'] = 'true';
    }

    $atts['aria-invalid'] = $validation_error ? 'true' : 'false';

    $multiple = $tag->has_option( 'multiple' );
    $include_blank = $tag->has_option( 'include_blank' );
    $first_as_label = $tag->has_option( 'first_as_label' );

    if ( $tag->has_option( 'size' ) ) {
        $size = $tag->get_option( 'size', 'int', true );

        if ( $size ) {
            $atts['size'] = $size;
        } elseif ( $multiple ) {
            $atts['size'] = 4;
        } else {
            $atts['size'] = 1;
        }
    }

    $values = $tag->values;
    $labels = $tag->labels;

    if ( $data = (array) $tag->get_data_option() ) {
        $values = array_merge( $values, array_values( $data ) );
        $labels = array_merge( $labels, array_values( $data ) );
    }

    $default_choice = $tag->get_default_option( null, array(
        'multiple' => $multiple,
        'shifted' => $include_blank,
    ) );

    if ( $include_blank || empty( $values ) ) {
        array_unshift( $labels, '---' );
        array_unshift( $values, '' );
    } elseif ( $first_as_label ) {
        $values[0] = '';
    }

    $html = '';
    $hangover = wpcf7_get_hangover( $tag->name );

    foreach ( $values as $key => $value ) {
        if ( $hangover ) {
            $selected = in_array( $value, (array) $hangover, true );
        } else {
            $selected = in_array( $value, (array) $default_choice, true );
        }

        $item_atts = array(
            'value' => $value,
            'selected' => $selected ? 'selected' : '',
        );

        $item_atts = wpcf7_format_atts( $item_atts );

        $label = isset( $labels[$key] ) ? $labels[$key] : $value;

        $html .= sprintf( '<option %1$s>%2$s</option>',
            $item_atts, esc_html( $label ) );
    }

    if ( $multiple ) {
        $atts['multiple'] = 'multiple';
    }

    $atts['name'] = $tag->name . ( $multiple ? '[]' : '' );

    $atts = wpcf7_format_atts( $atts );

    $html = sprintf(
        '<span class="wpcf7-form-control-wrap dsm-contact-form-7-select %1$s"><select %2$s>%3$s</select>%4$s</span>',
        sanitize_html_class( $tag->name ), $atts, $html, $validation_error );

    return $html;
}

function dsm_admin_footer_text( $footer_text ) {
    $current_screen = get_current_screen();
    $is_divi_supreme_screen = ( $current_screen && false !== strpos( $current_screen->id, 'toplevel_page_divi_supreme_settings' ) );

    if ( $is_divi_supreme_screen ) {
        $footer_text = sprintf(
      __( 'If you like %1$s please leave us a %2$s rating. A huge thanks in advance!', 'dsm-supreme-modules-for-divi' ),
      sprintf( '<strong>%s</strong>', esc_html__( 'Divi Supreme', 'dsm-supreme-modules-for-divi' ) ),
      '<a href="https://wordpress.org/support/plugin/supreme-modules-for-divi/reviews/?rate=5#new-post" target="_blank" class="dsm-rating-link" data-rated="' . esc_attr__( 'Thanks :)', 'dsm-supreme-modules-for-divi' ) . '">&#9733;&#9733;&#9733;&#9733;&#9733;</a>'
        );
    }

    return $footer_text;
}

add_filter('admin_footer_text', 'dsm_admin_footer_text');
//End