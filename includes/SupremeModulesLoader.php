<?php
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
//End