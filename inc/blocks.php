<?php
/**
 * Register custom Image block styles.
 */
function base44_register_image_block_styles() {

    register_block_style(
        'core/image',
        array(
            'name'  => 'round',
            'label' => 'Round',
        )
    );

}
add_action( 'init', 'base44_register_image_block_styles' );