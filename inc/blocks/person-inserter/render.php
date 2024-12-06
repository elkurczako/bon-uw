<?php
/**
 * @see https://github.com/WordPress/gutenberg/blob/trunk/docs/reference-guides/block-api/block-metadata.md#render
 */



	$person_Post_ID = $attributes['personPostID'];

	if ( '' !==  $person_Post_ID ) {
		$person = get_post( $person_Post_ID);
		if ( null !== $person ) {
			$blocks = parse_blocks( $person->post_content );
			foreach ( $blocks as $block ) {
					echo apply_filters( 'the_content', render_block( $block ) );
			}
		}
	}


?>
