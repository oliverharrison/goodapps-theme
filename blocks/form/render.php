<?php
/* A form from the Forms section of the admin. */
if ( ! get_field( 'form' ) ) {
	echo $is_preview ? '<p>' . esc_html__( 'Choose a form in the block’s settings.', 'goodapps-guide' ) . '</p>' : '';
	return;
}

echo $is_preview ? '<div inert>' : '';
goodapps_form( get_field( 'form' ), get_field( 'button' ) );
echo $is_preview ? '</div>' : '';
