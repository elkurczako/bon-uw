<?php
/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a
 * different template.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package bon
 */

$menupos = get_theme_mod('menu_layout', 'menu-horizontal');
get_header();
the_breadcrumb(); 
	if ($menupos === 'menu-vertical') get_sidebar('menu');
	 ?>
	<main id="primary" class="site-main <?php if ($menupos === 'menu-vertical') echo 'has-sidebar-menu';?>" >
	<?php
?>
		<div>
		<!-- Formularze logowania / wylogowania -->
		<?php if ( !is_user_logged_in() ) { //jeśli nie jest zalogowany ani zarejestrowany?>
		
		<div class="bon-loginform entry-header">
			<div class="title">
				<h1 class="entry-title"><?php esc_html_e('Log in', 'bon'); ?></h1>
			</div>
		</div>
		<div class="entry-content">
			<?php 
			global $user_login;
			if ( isset( $_GET['login'] ) && $_GET['login'] == 'failed' ) { // błąd logowania.
				?> 
					<p role="alert" class="error"><?php esc_html_e('Wrong username or password.', 'bon'); ?></p>
				<?php 
			} elseif  ( isset( $_GET['reset-link-sent'] ) && $_GET['reset-link-sent'] == 'true' ) { // błąd logowania.
				?> 
					<p role="alert" class="success"><?php esc_html_e('Link for password reset sent.', 'bon'); ?></p>
				<?php 
			} elseif ( isset( $_GET['directaccess']) && $_GET['directaccess'] == 'denied' ) { //póba dostępu do plików bezpośrednio
				if (!empty($_SERVER['HTTP_CLIENT_IP'])) {  
					$agent_ip = $_SERVER['HTTP_CLIENT_IP'];  
				}  //whether ip is from the proxy  
				elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {  
					$agent_ip = $_SERVER['HTTP_X_FORWARDED_FOR'];  
				}  //whether ip is from the remote address  
				else {  
					$agent_ip = $_SERVER['REMOTE_ADDR'];  
				}
				if (isset($_SERVER['HTTP_USER_AGENT'])) {
					$agent_name = $_SERVER['HTTP_USER_AGENT'];
				} else {
					$agent_name = 'zarejestrowana';
				}
				printf('<p role="alert" class="error">Próbujesz uzyskać dostęp do zasobów zastrzeżonych dla zalogowanych użytkowników!<span class="agent-info">Twój adres IP – %s</span><span class="agent-info">Twoja przeglądarka – %s</span></p>', $agent_ip, $agent_name);
			} else {
				?>
					<p role="alert" class="info"><?php esc_html_e('Enter your account details to log in', 'bon'); ?></p><!-- jak nie ma błędu -->
			<?php } 
			// If user is already logged in.
			if ( is_user_logged_in() ) { ?>
				<p class="info"> 									
					<?php  
						echo 'Witaj'. $user_login; 
					?>
					</br>
					Już jesteś zalogowany.
				</p>
			
				<a id="wp-submit" href="<?php echo wp_logout_url(); ?>" >Wyloguj się</a>
			<?php  } else {	// If user is not logged in.
								// Login form arguments.
				$loginurl_r = home_url() .'/logowanie/';
				$args = array(
					'echo'           => true,
					'redirect'       => $loginurl_r,
					'form_id'        => 'loginform',
					'label_username' => __( 'Username' ),
					'label_password' => __( 'Password' ),
					'label_remember' => __( 'Remember Me' ),
					'label_log_in'   => __( 'Log In' ),
					'id_username'    => 'user_login',
					'id_password'    => 'user_pass',
					'id_remember'    => 'rememberme',
					'id_submit'      => 'wp-submit',
					'remember'       => true,
					'value_username' => NULL,
					'value_remember' => true
				); 
				//Social login - logowanie kontem Google
				if(class_exists('NextendSocialLogin', false)){
					echo NextendSocialLogin::renderButtonsWithContainer();
				}
				// Calling the login form.
				wp_login_form( $args );
				?>
					<p><?php esc_html_e('Forgotten password?', 'bon'); ?> <a href="<?php echo esc_url(wp_lostpassword_url()); ?>" target="_self"><strong><?php esc_html_e('Click here to reset your password.', 'bon'); ?></strong></a></p>
				<?php 
			}
		?></div><?php
		} else { ?>
		<div id="logged-in" class="bon-loginform entry-header">
			<h1 class="page-title"><?php esc_html_e('You are logged in as:', 'bon'); ?> <?php the_author_meta( 'display_name', $current_user->ID ); ?></h1>
		</div>
		<div class="entry-content">
			<a href="<?php echo wp_logout_url( get_permalink() ); ?>"><button id="logout-bttn" name="Wyloguj" class="button"><?php esc_html_e('Log out', 'bon'); ?></button></a>
		</div>	
		<?php } ?>	
		</div>
	</main><!-- #main -->
<?php
get_footer();
