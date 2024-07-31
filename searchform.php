<?php
$searched_string = (get_search_query() !== '') ? '' : __('Search ...', 'niewi');
?>
<form role="search" method="get" class="search-form" action="<?php echo home_url(); ?>">
    <label for="site-search"><span class="sr-only"><?php echo esc_html__('Search the site', 'bon'); ?></span></label>
        <input id="site-search" type="search" class="search-field" value="<?php if ($searched_string === '') echo esc_attr(get_search_query());?>" name="s" placeholder=" " autocomplete="on" required>
    <button type="submit" class="search-submit"><span class="sr-only"></span>
        <svg width="50" height="50" aria-label="<?php esc_html_e( 'Search', 'bon' ); ?>" role="img" viewBox="0 0 13.23 13.23" xmlns="http://www.w3.org/2000/svg">
            <path style="fill:#ffffff " d="m12.537 10.935-2.6252-2.6252c0.51709-0.79553 0.79553-1.7502 0.79553-2.7645 0-2.844-2.3269-5.1709-5.1709-5.1709s-5.1709 2.3269-5.1709 5.1709 2.3269 5.1709 5.1709 5.1709c0.97452 0 1.8695-0.25855 2.6451-0.73586l2.6451 2.6451c1.1336 1.1336 2.8241-0.57676 1.7104-1.7104zm-10.561-5.3897c0-1.9689 1.6109-3.56 3.56-3.56 1.9689 0 3.56 1.5911 3.56 3.56s-1.6109 3.56-3.56 3.56c-1.9689 0-3.56-1.6109-3.56-3.56z" />
        </svg>
    </button>
</form>