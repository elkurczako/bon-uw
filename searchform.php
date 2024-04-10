<form role="search" method="get" class="search-form" action="https://sirta.pl/">
	<label>
		<span class="screen-reader-text"><?php esc_html_e('Search', 'bon'); ?></span>
		<input id="search" type="search" class="search-field" placeholder="<?php echo esc_attr('Search ...', 'bon'); ?>" value="" name="s">
	</label>
	<button type="submit" class="search-submit"><span class="screen-reader-text"><?php echo esc_attr('Search', 'bon'); ?>"</span><img src="<?php echo get_template_directory_uri() . '/images/icon-search.svg' ; ?>" alt=""></button>
		
</form>