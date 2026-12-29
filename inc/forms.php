<?php
/**
 * Forms, built in the admin under Forms with the Advanced Forms plugin.
 *
 * The plugin looks after building forms, saving entries and sending emails. The theme prints
 * and checks the forms itself, so they're plain HTML with no scripts and no cookies.
 *
 * Field types that work here: text, text area, email, URL, number, select, checkbox, radio,
 * true / false and message. Spam is caught by a hidden field that only bots fill in, and by
 * forms sent back too quickly.
 */

/* Forms belong to each site, like pages do, so their fields aren't saved to acf-json. */
add_filter( 'acf/json/save_paths', 'goodapps_keep_forms_out_of_json', 10, 2 );
function goodapps_keep_forms_out_of_json( $paths, $post ) {
	$rules = array_merge( array(), ...array_values( (array) ( $post['location'] ?? array() ) ) );
	return in_array( 'af_form', array_column( $rules, 'param' ), true ) ? array() : $paths;
}

/* When a form was opened, signed so it can't be made up. */
function goodapps_form_stamp( $key, $time = null ) {
	$time = $time ?? time();
	return $time . '-' . wp_hash( "$key-$time" );
}

/* Too fast, too old or not from our form. */
function goodapps_is_spam( $key, $post ) {
	$stamp = is_string( $post['started'] ?? null ) ? $post['started'] : '';
	$time  = (int) strtok( $stamp, '-' );
	return ! empty( $post['website'] ) || ! hash_equals( goodapps_form_stamp( $key, $time ), $stamp ) || time() - $time < 3 || time() - $time > WEEK_IN_SECONDS;
}

/* What was typed and what needs fixing, so the form can show both. */
function goodapps_form_result( $new = null ) {
	static $result = array(
		'form'   => '',
		'values' => array(),
		'errors' => array(),
	);
	return $result = $new ?? $result;
}

add_action( 'template_redirect', 'goodapps_receive_form' );
function goodapps_receive_form() {
	$post = wp_unslash( $_POST );
	$form = is_string( $post['goodapps_form'] ?? null ) && function_exists( 'af_get_form' ) ? af_get_form( $post['goodapps_form'] ) : false;
	if ( ! $form ) {
		return;
	}

	$key    = $form['key'];
	$values = array();
	$errors = array();
	$fields = array();
	foreach ( af_get_form_fields( $key ) as $field ) {
		if ( 'message' === $field['type'] ) {
			continue;
		}
		$id            = $field['key'];
		$value         = goodapps_clean_value( $post['fields'][ $id ] ?? '', $field );
		$values[ $id ] = $value;
		$error         = goodapps_field_error( $value, $field );
		if ( $error ) {
			$errors[ $id ] = $error;
		}

		// The plugin expects typed text with slashes, as WordPress gives it
		$field['_input'] = wp_slash( $value );
		$field['value']  = acf_format_value( $value, 0, $field );
		$fields[]        = $field;
	}

	// Limits set on the form in the admin, such as closing dates
	$closed = apply_filters( 'af/form/restriction', false, $form, array() );
	if ( $closed ) {
		$errors['form'] = wp_strip_all_tags( $closed );
	} elseif ( ! $errors && goodapps_is_spam( $key, $post ) ) {
		$errors['form'] = __( 'That didn’t go through. Please wait a few seconds and send it again.', 'goodapps-guide' );
	}

	if ( ! $errors ) {
		AF()->submission = array(
			'form'       => $form,
			'args'       => array(),
			'fields'     => $fields,
			'errors'     => array(),
			'origin_url' => get_permalink(),
		);
		AF_Core_Forms_Submissions::call_submission_handlers( AF()->submission );

		if ( ! $form['create_entries'] || ! empty( AF()->submission['entry'] ) ) {
			wp_safe_redirect( add_query_arg( 'sent', $key, get_permalink() ) . '#sent' );
			exit;
		}
		$errors['form'] = __( 'Something went wrong on our side. Please try again.', 'goodapps-guide' );
	}

	goodapps_form_result( array( 'form' => $key ) + compact( 'values', 'errors' ) );
}

/* Keep only what the field allows. */
function goodapps_clean_value( $value, $field ) {
	switch ( $field['type'] ) {
		case 'checkbox':
			return array_values( array_intersect( array_map( 'strval', array_keys( $field['choices'] ) ), array_filter( (array) $value, 'is_string' ) ) );
		case 'select':
		case 'radio':
			return is_string( $value ) && isset( $field['choices'][ $value ] ) ? $value : '';
		case 'true_false':
			return $value ? '1' : '';
		case 'textarea':
			return is_string( $value ) ? trim( sanitize_textarea_field( $value ) ) : '';
		default:
			return is_string( $value ) ? sanitize_text_field( $value ) : '';
	}
}

/* What's wrong with an answer, if anything. */
function goodapps_field_error( $value, $field ) {
	if ( '' === $value || array() === $value ) {
		return $field['required'] ? __( 'Please fill this in.', 'goodapps-guide' ) : '';
	}
	if ( 'url' === $field['type'] && ! preg_match( '#^https?://[^\s/]+\.[^\s]+$#i', $value ) ) {
		return __( 'Add a full link, starting with https://', 'goodapps-guide' );
	}
	if ( 'email' === $field['type'] && ! is_email( $value ) ) {
		return __( 'Add a full email address, such as name@example.com', 'goodapps-guide' );
	}
	$max = (int) ( $field['maxlength'] ?? 0 );
	if ( $max && mb_strlen( str_replace( "\r\n", "\n", $value ) ) > $max ) {
		/* translators: %d: number of characters */
		return sprintf( __( 'Please keep this under %d characters.', 'goodapps-guide' ), $max );
	}
	$valid = apply_filters( "acf/validate_value/type={$field['type']}", true, $value, $field, '' );
	return true === $valid ? '' : ( is_string( $valid ) ? $valid : __( 'Please check this.', 'goodapps-guide' ) );
}

/**
 * Print a form, or its thank you message once it's been sent.
 *
 * On a page opened from an app, with ?about= and the app's ID in the address, fields named
 * app_name and app_link are filled in.
 */
function goodapps_form( $key, $button = '' ) {
	$form = function_exists( 'af_get_form' ) ? af_get_form( $key ) : false;
	if ( ! $form ) {
		return;
	}

	if ( ( $_GET['sent'] ?? '' ) === $key ) {
		echo '<div id="sent" role="status">', wp_kses_post( $form['display']['success_message'] ?: wpautop( esc_html__( 'Thanks! That’s been sent.', 'goodapps-guide' ) ) ), '</div>';
		return;
	}

	$closed = apply_filters( 'af/form/restriction', false, $form, array() );
	if ( $closed ) {
		echo wp_kses_post( wpautop( $closed ) );
		return;
	}

	$result = goodapps_form_result();
	$errors = $result['form'] === $key ? $result['errors'] : array();
	$about  = absint( $_GET['about'] ?? 0 );
	$filled = $about && 'app' === get_post_type( $about ) && 'publish' === get_post_status( $about ) ? array(
		'app_name' => wp_specialchars_decode( get_the_title( $about ), ENT_QUOTES ),
		'app_link' => get_permalink( $about ),
	) : array();
	?>
	<form id="<?php echo esc_attr( $key ); ?>" method="post" action="#<?php echo esc_attr( $key ); ?>">
		<?php if ( $errors ) { ?>
			<p role="alert"><?php echo esc_html( $errors['form'] ?? __( 'Please check the fields marked below.', 'goodapps-guide' ) ); ?></p>
			<?php
		}
		foreach ( af_get_form_fields( $key ) as $field ) {
			$id    = $field['key'];
			$value = $result['form'] === $key ? $result['values'][ $id ] ?? '' : $filled[ $field['name'] ] ?? $field['default_value'] ?? '';
			goodapps_form_field( $field, $value, $errors[ $id ] ?? '' );
		}
		?>
		<label hidden>
			<?php esc_html_e( 'Leave this empty', 'goodapps-guide' ); ?>

			<input name="website" tabindex="-1" autocomplete="off">
		</label>
		<input type="hidden" name="started" value="<?php echo esc_attr( goodapps_form_stamp( $key ) ); ?>">
		<button name="goodapps_form" value="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $button ?: __( 'Send', 'goodapps-guide' ) ); ?></button>
	</form>
	<?php
}

function goodapps_form_field( $field, $value, $error ) {
	$type  = $field['type'];
	$id    = $field['key'];
	$label = esc_html( $field['label'] );
	$note  = $error ?: $field['instructions'];
	$help  = $note ? "<small id=\"$id-note\">" . esc_html( $note ) . '</small>' : '';

	// Attributes left empty here are left out
	$attributes = array(
		'name'             => "fields[$id]" . ( 'checkbox' === $type ? '[]' : '' ),
		'required'         => $field['required'] && 'checkbox' !== $type,
		'aria-invalid'     => $error ? 'true' : '',
		'aria-describedby' => $note ? "$id-note" : '',
	);
	$print = function ( $attributes ) {
		$html = '';
		foreach ( $attributes as $name => $content ) {
			if ( true === $content ) {
				$html .= " $name";
			} elseif ( '' !== (string) $content ) {
				$html .= sprintf( ' %s="%s"', $name, esc_attr( $content ) );
			}
		}
		return $html;
	};
	$typed = $attributes + array(
		'placeholder' => $field['placeholder'] ?? '',
		'maxlength'   => $field['maxlength'] ?? '',
	);

	switch ( $type ) {
		case 'text':
		case 'email':
		case 'url':
		case 'number':
			$typed += array(
				'type'         => 'text' === $type ? '' : $type,
				'autocomplete' => 'email' === $type ? 'email' : ( 'your_name' === $field['name'] ? 'name' : '' ),
				'min'          => $field['min'] ?? '',
				'max'          => $field['max'] ?? '',
				'step'         => $field['step'] ?? '',
				'value'        => $value,
			);
			echo "<label>$label <input{$print( $typed )}>$help</label>";
			break;

		case 'textarea':
			$typed['rows'] = $field['rows'] ?: 4;
			echo "<label>$label <textarea{$print( $typed )}>", esc_textarea( $value ), "</textarea>$help</label>";
			break;

		case 'select':
			$options = $field['required'] && $value ? '' : '<option value="">' . esc_html__( 'Choose one', 'goodapps-guide' ) . '</option>';
			foreach ( $field['choices'] as $slug => $name ) {
				$options .= sprintf( '<option value="%s"%s>%s</option>', esc_attr( $slug ), selected( (string) $slug, (string) $value, false ), esc_html( $name ) );
			}
			echo "<label>$label <select{$print( $attributes )}>$options</select>$help</label>";
			break;

		case 'checkbox':
		case 'radio':
			echo "<fieldset><legend>$label</legend>";
			foreach ( $field['choices'] as $slug => $name ) {
				printf( '<label><input type="%s" value="%s"%s%s> %s</label> ', $type, esc_attr( $slug ), $print( $attributes ), checked( in_array( (string) $slug, array_map( 'strval', (array) $value ), true ), true, false ), esc_html( $name ) );
			}
			echo "$help</fieldset>";
			break;

		case 'true_false':
			echo '<label><input type="checkbox" value="1"', $print( $attributes ), checked( (bool) $value, true, false ), '> ', esc_html( $field['message'] ?: $field['label'] ), "$help</label>";
			break;

		case 'message':
			echo wp_kses_post( wpautop( $field['message'] ) );
			break;
	}
}

/* Name each entry after its first answer, instead of a number. */
add_action( 'af/form/entry_created', 'goodapps_name_entry' );
function goodapps_name_entry( $entry_id ) {
	foreach ( AF()->submission['fields'] as $field ) {
		if ( 'text' === $field['type'] && $field['_input'] ) {
			wp_update_post( array( 'ID' => $entry_id, 'post_title' => $field['_input'] ) );
			return;
		}
	}
}

/* Replying to an email from a form goes to the person who sent it. */
add_filter( 'af/form/email/headers', 'goodapps_reply_to_sender', 10, 4 );
function goodapps_reply_to_sender( $headers, $email, $form, $fields ) {
	foreach ( $fields as $field ) {
		if ( 'email' === $field['type'] && is_email( $field['_input'] ) && 'field' !== $email['recipient_type'] ) {
			$headers[] = 'Reply-To: ' . $field['_input'];
			break;
		}
	}
	return $headers;
}

/* Show names in subject lines as they were typed, not as HTML: "Tom & Jerry", not "Tom &amp; Jerry". */
add_filter( 'af/form/email/subject', fn( $subject, $email, $form, $fields ) => wp_specialchars_decode( af_resolve_merge_tags( $subject, $fields ), ENT_QUOTES ), 10, 4 );

/* List the forms in the Form block. */
add_filter( 'acf/load_field/key=field_block_form_form', 'goodapps_form_choices' );
function goodapps_form_choices( $field ) {
	$field['choices'] = function_exists( 'af_get_forms' ) ? array_column( af_get_forms(), 'title', 'key' ) : array();
	return $field;
}
