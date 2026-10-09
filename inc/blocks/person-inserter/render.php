<?php

$person_Post_ID = absint( $attributes['personPostID'] ?? 0 );

if ( $person_Post_ID > 0 ) {
	$person = get_post( $person_Post_ID );

	if (
		$person
		&& 'person' === $person->post_type
		&& 'publish' === $person->post_status
		&& '' === $person->post_password
	) {
		$blocks = parse_blocks( $person->post_content );

		foreach ( $blocks as $block ) {
			echo apply_filters( 'the_content', render_block( $block ) );
		}
	}
}
