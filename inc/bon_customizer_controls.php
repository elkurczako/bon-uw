<?php
/**
 *  Custom customizer functions and controls for BON-UW theme
 */


/**
 *  Enqueue custom WP Customizer scripts and styles
 */
add_action('customize_controls_enqueue_scripts', 'bon_customizer_enqueue');

function bon_customizer_enqueue() {
	$translation_array = array(
		'templateUrl' => get_stylesheet_directory_uri(),
		'imageURI' => get_template_directory_uri() . '/images/drag-vertical.svg',
	);
	wp_enqueue_script('draggable', get_template_directory_uri() . '/js/drag-and-drop.js', array ('jquery', 'customize-controls'), _S_VERSION, true);
	wp_enqueue_style('bon-customizer-css', get_template_directory_uri() . '/css/customizer.css', '', _S_VERSION);

	wp_localize_script('draggable', 'phpStrings', $translation_array);
}


/**
 * Custom controls
 */

/**
 *  Theme layout control
 */
class BonLayout extends WP_Customize_Control {
	public $type = 'bon_layout';


	/**
	 * Render the control's content.
	 */
	public function render_content() {

        $current_layout = $this->value();
        $layout = json_decode($current_layout);
		$desc_id = 'customize_description-' . $this->type;
		$input_id = '_customize-input-' . $this->type;
		$data_link = $this->get_link();
		?>
        <hr>
		<span class="customize-control-title"><?php echo $this->label; ?></span>
		<span id="<?php echo $desc_id ?>" class="description customize-control-description"><?php echo $this->description; ?></span>
        <div class="site-wireframe">
            <div id="header-frame" class="static-wireframe" style="background-image: url('<?php echo get_template_directory_uri() ?>/images/header-mockup.svg');"><?php esc_html_e('header', 'bon'); ?></div>
            <div class="main-wireframe">
                <div class="main-wireframe-slot" id="main-slot">
                <?php
                $labels = array(
                        'content' => [__('page content', 'bon') , 'style="background-image: url(\'' . get_template_directory_uri() . '/images/content-mockup.svg\');"'],
                        'smart-boxes' => [__('navigation boxes', 'bon'), 'style="background-image: url(\'' . get_template_directory_uri() . '/images/boxes-mockup.svg\');"'],
                        'promo' => [__('promotion', 'bon'), 'style="background-image: url(\'' . get_template_directory_uri() . '/images/promo-mockup.svg\');"'],
                        'latest' => [__('latest posts', 'bon'), 'style="background-image: url(\'' . get_template_directory_uri() . '/images/posts-mockup.svg\');"'],
                        'smart-panel' => [__('link panel', 'bon'), 'style="background-image: url(\'' . get_template_directory_uri() . '/images/panel-mockup.svg\');"'],
                );

                foreach ($layout as $section) {
	                echo '<div class="section-frame" id="section-frame-' . $section . '" draggable="true" ' . $labels[$section][1] . '>' . $labels[$section][0] . '</div>';

                }
                ?>
                </div>
            </div>
            <div id="footer-frame" class="static-wireframe" style="background-image: url('<?php echo get_template_directory_uri() ?>/images/footer-mockup.svg');"><?php esc_html_e('footer', 'bon'); ?></div>
        </div>

        <input type="hidden" id="<?php echo $input_id; ?>" value="<?php echo $current_layout; ?>"  aria-describedby="<?php echo $desc_id ;?>" <?php echo $data_link; ?> >
        <hr>
		<?php
	}
}

/**
 * Multiple select control
 */

class MultiSelect extends WP_Customize_Control {
	public $type = 'multiselect';
	/**
	 * Render the control's content.
	 */
	public function render_content() {
        $current_selection = $this->value();
		$input_id         = '_customize-input-' . $this->id;
		$description_id   = '_customize-description-' . $this->id;
		$describedby_attr = ( ! empty( $this->description ) ) ? ' aria-describedby="' . esc_attr( $description_id ) . '" ' : '';

        /*
         * control body
         */
		if ( empty( $this->choices ) ) {
			return;
		}
        if ( ! empty( $this->label ) ) : ?>
            <label for="<?php echo esc_attr( $input_id ); ?>" class="customize-control-title"><?php echo esc_html( $this->label ); ?></label>
		<?php endif; ?>
		<?php if ( ! empty( $this->description ) ) : ?>
            <span id="<?php echo esc_attr( $description_id ); ?>" class="description customize-control-description"><?php echo $this->description; ?></span>
		<?php endif; ?>
        <select id="<?php echo esc_attr( $input_id ); ?>" <?php echo $describedby_attr; ?> <?php $this->link(); ?> multiple aria-multiselectable="true">
			<?php
			foreach ( $this->choices as $value => $label ) {
                $selected = (is_array($value) && in_array($value, $current_selection)) ? 'selected' : '';
				echo '<option value="' . esc_attr( $value ) . '" ' . $selected . '>' . esc_html( $label ) . '</option>';
			}
			?>
        </select>
		<?php
        ?>
        <hr>
        <?php
    }
}



