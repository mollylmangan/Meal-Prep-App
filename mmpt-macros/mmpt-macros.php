<?php
/**
 * Plugin Name: MMPT Macros App
 * Description: Serves the Molly Mangan PT macro/meal-planner app with inline auth, Cloudflare Turnstile, and server-side profile storage.
 * Version: 1.1.0
 * Author: Molly Mangan PT
 * Requires at least: 6.0
 * Requires PHP: 8.0
 */

defined( 'ABSPATH' ) || exit;

// ── ACTIVATION ───────────────────────────────────────────────────────────────

register_activation_hook( __FILE__, function () {
	// Default role for new users is Subscriber (no admin access)
	update_option( 'default_role', 'subscriber' );
} );

// ── ADMIN SETTINGS ───────────────────────────────────────────────────────────

add_action( 'admin_menu', function () {
	add_options_page(
		'MMPT Macros Settings',
		'MMPT Macros',
		'manage_options',
		'mmpt-macros',
		'mmpt_settings_page'
	);
} );

add_action( 'admin_init', function () {
	register_setting( 'mmpt_macros_settings', 'mmpt_turnstile_site_key', [
		'type'              => 'string',
		'sanitize_callback' => 'sanitize_text_field',
		'default'           => '',
	] );
	register_setting( 'mmpt_macros_settings', 'mmpt_turnstile_secret_key', [
		'type'              => 'string',
		'sanitize_callback' => 'sanitize_text_field',
		'default'           => '',
	] );
} );

function mmpt_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	?>
	<div class="wrap">
		<h1>MMPT Macros Settings</h1>
		<p>Get your Turnstile keys from <a href="https://www.cloudflare.com/products/turnstile/" target="_blank" rel="noopener">cloudflare.com/products/turnstile</a>.</p>
		<form method="post" action="options.php">
			<?php settings_fields( 'mmpt_macros_settings' ); ?>
			<table class="form-table">
				<tr>
					<th scope="row"><label for="mmpt_turnstile_site_key">Turnstile Site Key</label></th>
					<td><input type="text" id="mmpt_turnstile_site_key" name="mmpt_turnstile_site_key"
						value="<?php echo esc_attr( get_option( 'mmpt_turnstile_site_key', '' ) ); ?>"
						class="regular-text" placeholder="0x4AAAAAAA..."></td>
				</tr>
				<tr>
					<th scope="row"><label for="mmpt_turnstile_secret_key">Turnstile Secret Key</label></th>
					<td><input type="text" id="mmpt_turnstile_secret_key" name="mmpt_turnstile_secret_key"
						value="<?php echo esc_attr( get_option( 'mmpt_turnstile_secret_key', '' ) ); ?>"
						class="regular-text" placeholder="0x4AAAAAAA..."></td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}

// ── TURNSTILE HELPERS ────────────────────────────────────────────────────────

/**
 * Output the Turnstile widget HTML (used on wp-login.php forms).
 */
function mmpt_turnstile_widget() {
	$site_key = get_option( 'mmpt_turnstile_site_key', '' );
	$secret_key = get_option( 'mmpt_turnstile_secret_key', '' );
	if ( ! $site_key || ! $secret_key ) {
		return;
	}
	echo '<div class="cf-turnstile" data-sitekey="' . esc_attr( $site_key ) . '" style="margin:12px 0;"></div>';
}

/**
 * Enqueue the Turnstile JS (for wp-login.php pages).
 */
function mmpt_enqueue_turnstile_js() {
	if ( get_option( 'mmpt_turnstile_site_key', '' ) ) {
		wp_enqueue_script( 'cf-turnstile', 'https://challenges.cloudflare.com/turnstile/v0/api.js', [], null, false );
	}
}

/**
 * Verify a Turnstile token server-side.
 *
 * @param string $token
 * @return bool
 */
function mmpt_verify_turnstile( string $token ): bool {
	$site   = get_option( 'mmpt_turnstile_site_key', '' );
	$secret = get_option( 'mmpt_turnstile_secret_key', '' );
	if ( ! $site || ! $secret ) {
		return false;
	}
	if ( ! $token ) {
		return false;
	}

	$response = wp_remote_post(
		'https://challenges.cloudflare.com/turnstile/v0/siteverify',
		[
			'body'    => [
				'secret'   => $secret,
				'response' => $token,
				'remoteip' => $_SERVER['REMOTE_ADDR'] ?? '',
			],
			'timeout' => 10,
		]
	);

	if ( is_wp_error( $response ) ) {
		return false;
	}

	$body = json_decode( wp_remote_retrieve_body( $response ), true );
	return ! empty( $body['success'] );
}

// ── RATE LIMITING (transient-based, per IP) ──────────────────────────────────

function mmpt_check_rate_limit( string $action, int $max = 10, int $window_seconds = 900 ): bool {
	$key      = 'mmpt_rl_' . $action . '_' . md5( $_SERVER['REMOTE_ADDR'] ?? '' );
	$attempts = (int) get_transient( $key );
	if ( $attempts >= $max ) {
		return false;
	}
	set_transient( $key, $attempts + 1, $window_seconds );
	return true;
}

function mmpt_clear_rate_limit( string $action ): void {
	$key = 'mmpt_rl_' . $action . '_' . md5( $_SERVER['REMOTE_ADDR'] ?? '' );
	delete_transient( $key );
}

// ── TURNSTILE ON wp-login.php ────────────────────────────────────────────────

add_action( 'login_enqueue_scripts', 'mmpt_enqueue_turnstile_js' );
add_action( 'login_form', 'mmpt_turnstile_widget' );
add_action( 'register_form', 'mmpt_turnstile_widget' );
// Turnstile is NOT added to lostpassword_form or resetpass_form — on WordPress.com,
// Jetpack manages the password reset flow and these hooks conflict with it.
// Password reset is already secured by requiring access to the user's email inbox.

add_filter( 'wp_authenticate_user', function ( $user ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		return $user;
	}
	$site_key = get_option( 'mmpt_turnstile_site_key', '' );
	$secret_key = get_option( 'mmpt_turnstile_secret_key', '' );
	if ( ! $site_key || ! $secret_key ) {
		// Not configured: leave wp-login.php as stock WordPress so admins are
		// never locked out. The app's own REST endpoints still fail closed.
		return $user;
	}
	if ( is_wp_error( $user ) ) {
		return $user;
	}
	$token = sanitize_text_field( $_POST['cf-turnstile-response'] ?? '' );
	if ( ! mmpt_verify_turnstile( $token ) ) {
		return new WP_Error( 'turnstile_failed', __( 'Anti-bot verification failed. Please try again.', 'mmpt-macros' ) );
	}
	return $user;
}, 10, 1 );

add_filter( 'registration_errors', function ( WP_Error $errors ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		return $errors;
	}
	$site_key = get_option( 'mmpt_turnstile_site_key', '' );
	$secret_key = get_option( 'mmpt_turnstile_secret_key', '' );
	if ( ! $site_key || ! $secret_key ) {
		return $errors; // Not configured: stock WordPress behavior on wp-login.php.
	}
	$token = sanitize_text_field( $_POST['cf-turnstile-response'] ?? '' );
	if ( ! mmpt_verify_turnstile( $token ) ) {
		$errors->add( 'turnstile_failed', __( 'Anti-bot verification failed. Please try again.', 'mmpt-macros' ) );
	}
	return $errors;
}, 10, 1 );

// ── REST API ─────────────────────────────────────────────────────────────────

add_action( 'rest_api_init', function () {

	// POST /wp-json/mmpt/v1/login
	register_rest_route( 'mmpt/v1', '/login', [
		'methods'             => WP_REST_Server::CREATABLE,
		'callback'            => 'mmpt_rest_login',
		'permission_callback' => '__return_true',
	] );

	// POST /wp-json/mmpt/v1/register
	register_rest_route( 'mmpt/v1', '/register', [
		'methods'             => WP_REST_Server::CREATABLE,
		'callback'            => 'mmpt_rest_register',
		'permission_callback' => '__return_true',
	] );

	// POST /wp-json/mmpt/v1/forgot-password
	register_rest_route( 'mmpt/v1', '/forgot-password', [
		'methods'             => WP_REST_Server::CREATABLE,
		'callback'            => 'mmpt_rest_forgot_password',
		'permission_callback' => '__return_true',
	] );

	// POST /wp-json/mmpt/v1/reset-password
	register_rest_route( 'mmpt/v1', '/reset-password', [
		'methods'             => WP_REST_Server::CREATABLE,
		'callback'            => 'mmpt_rest_reset_password',
		'permission_callback' => '__return_true',
	] );

	// GET|POST /wp-json/mmpt/v1/profile
	register_rest_route( 'mmpt/v1', '/profile', [
		[
			'methods'             => WP_REST_Server::READABLE,
			'callback'            => 'mmpt_get_profile',
			'permission_callback' => 'is_user_logged_in',
		],
		[
			'methods'             => WP_REST_Server::CREATABLE,
			'callback'            => 'mmpt_save_profile',
			'permission_callback' => 'is_user_logged_in',
			'args'                => mmpt_profile_args(),
		],
	] );
	register_rest_route( 'mmpt/v1', '/profile/chef', [
		[
			'methods'             => WP_REST_Server::READABLE,
			'callback'            => 'mmpt_get_chef_profile',
			'permission_callback' => 'is_user_logged_in',
		],
		[
			'methods'             => WP_REST_Server::CREATABLE,
			'callback'            => 'mmpt_save_chef_profile',
			'permission_callback' => 'is_user_logged_in',
			'args'                => mmpt_profile_args(),
		],
	] );
} );

// ── LOGIN ENDPOINT ───────────────────────────────────────────────────────────

function mmpt_rest_login( WP_REST_Request $request ) {
	// Rate limit: 10 attempts per 15 minutes per IP
	if ( ! mmpt_check_rate_limit( 'login', 10, 900 ) ) {
		return new WP_Error( 'rate_limited', 'Too many login attempts. Please wait 15 minutes and try again.', [ 'status' => 429 ] );
	}

	$email    = sanitize_email( $request->get_param( 'email' ) ?? '' );
	$password = $request->get_param( 'password' ) ?? '';
	$token    = sanitize_text_field( $request->get_param( 'turnstileToken' ) ?? '' );

	if ( ! $email || ! $password ) {
		return new WP_Error( 'missing_fields', 'Email and password are required.', [ 'status' => 400 ] );
	}

	if ( ! mmpt_verify_turnstile( $token ) ) {
		return new WP_Error( 'turnstile_failed', 'Anti-bot check failed. Please try again.', [ 'status' => 403 ] );
	}

	if ( ! mmpt_check_rate_limit( 'login_email_' . md5( $email ), 10, 900 ) ) {
		return new WP_Error( 'rate_limited', 'Too many login attempts for this account. Please wait 15 minutes and try again.', [ 'status' => 429 ] );
	}

	$user = get_user_by( 'email', $email );
	if ( ! $user ) {
		return new WP_Error( 'invalid_credentials', 'Incorrect email or password.', [ 'status' => 401 ] );
	}

	$authenticated = wp_signon(
		[
			'user_login'    => $user->user_login,
			'user_password' => $password,
			'remember'      => true,
		],
		is_ssl()
	);

	if ( is_wp_error( $authenticated ) ) {
		return new WP_Error( 'invalid_credentials', 'Incorrect email or password.', [ 'status' => 401 ] );
	}

	mmpt_clear_rate_limit( 'login' );
	mmpt_clear_rate_limit( 'login_email_' . md5( $email ) );
	return rest_ensure_response( [ 'success' => true ] );
}

// ── REGISTER ENDPOINT ────────────────────────────────────────────────────────

function mmpt_rest_register( WP_REST_Request $request ) {
	if ( ! get_option( 'users_can_register', 0 ) ) {
		return new WP_Error( 'registration_disabled', 'Sign-ups are turned off on this site.', [ 'status' => 403 ] );
	}

	// Rate limit: 5 registrations per hour per IP
	if ( ! mmpt_check_rate_limit( 'register', 5, 3600 ) ) {
		return new WP_Error( 'rate_limited', 'Too many sign-up attempts. Please try again later.', [ 'status' => 429 ] );
	}

	$email    = sanitize_email( $request->get_param( 'email' ) ?? '' );
	$password = $request->get_param( 'password' ) ?? '';
	$token    = sanitize_text_field( $request->get_param( 'turnstileToken' ) ?? '' );

	if ( ! $email || ! $password ) {
		return new WP_Error( 'missing_fields', 'Email and password are required.', [ 'status' => 400 ] );
	}

	if ( ! is_email( $email ) ) {
		return new WP_Error( 'invalid_email', 'Please enter a valid email address.', [ 'status' => 400 ] );
	}

	if ( strlen( $password ) < 8 ) {
		return new WP_Error( 'weak_password', 'Password must be at least 8 characters.', [ 'status' => 400 ] );
	}

	if ( ! mmpt_verify_turnstile( $token ) ) {
		return new WP_Error( 'turnstile_failed', 'Anti-bot check failed. Please try again.', [ 'status' => 403 ] );
	}

	if ( email_exists( $email ) ) {
		return new WP_Error( 'email_exists', 'An account with that email already exists.', [ 'status' => 409 ] );
	}

	// Generate a unique username from the email prefix
	$username_base = sanitize_user( strstr( $email, '@', true ), true );
	$username      = $username_base;
	$suffix        = 2;
	while ( username_exists( $username ) ) {
		$username = $username_base . $suffix++;
	}

	$user_id = register_new_user( $username, $email );

	if ( is_wp_error( $user_id ) ) {
		return new WP_Error(
			$user_id->get_error_code(),
			trim( preg_replace( '/^Error:\s*/i', '', wp_strip_all_tags( $user_id->get_error_message() ) ) ) ?: 'Could not create account.',
			[ 'status' => 400 ]
		);
	}

	wp_set_password( $password, $user_id );

	// Ensure Subscriber role (no admin access)
	$user = new WP_User( $user_id );
	$user->set_role( 'subscriber' );

	// Auto-login after registration
	wp_set_auth_cookie( $user_id, true, is_ssl() );

	return rest_ensure_response( [ 'success' => true ] );
}

// ── FORGOT PASSWORD ENDPOINT ─────────────────────────────────────────────────

function mmpt_rest_forgot_password( WP_REST_Request $request ) {
	// Rate limit: 5 attempts per hour per IP
	if ( ! mmpt_check_rate_limit( 'forgot', 5, 3600 ) ) {
		return new WP_Error( 'rate_limited', 'Too many requests. Please try again later.', [ 'status' => 429 ] );
	}

	$email = sanitize_email( $request->get_param( 'email' ) ?? '' );
	$token = sanitize_text_field( $request->get_param( 'turnstileToken' ) ?? '' );

	if ( ! is_email( $email ) ) {
		return new WP_Error( 'invalid_email', 'Please enter a valid email address.', [ 'status' => 400 ] );
	}

	if ( ! mmpt_verify_turnstile( $token ) ) {
		return new WP_Error( 'turnstile_failed', 'Anti-bot check failed. Please try again.', [ 'status' => 403 ] );
	}

	// Always return success — never reveal whether an email is registered
	$user = get_user_by( 'email', $email );
	if ( $user ) {
		$reset_key = get_password_reset_key( $user );
		if ( is_wp_error( $reset_key ) ) {
			return rest_ensure_response( [
				'success' => true,
				'message' => "If that email is registered, you'll receive a password reset link shortly.",
			] );
		}

		$app_url = sanitize_url( $request->get_param( 'appUrl' ) ?? '' );
		$app_parts = $app_url ? wp_parse_url( $app_url ) : [];
		$site_parts = wp_parse_url( home_url() );
		$valid_app_url = $app_url
			&& isset( $app_parts['scheme'], $app_parts['host'] )
			&& 'https' === $app_parts['scheme']
			&& isset( $site_parts['host'] )
			&& hash_equals( strtolower( $site_parts['host'] ), strtolower( $app_parts['host'] ) );
		if ( ! $valid_app_url ) {
			$app_url = home_url( '/meal-prep-app', 'https' );
		}
		$reset_url = add_query_arg( [
			'mmpt_reset' => rawurlencode( $reset_key ),
			'mmpt_login' => rawurlencode( $user->user_login ),
		], $app_url );

		$site_name = get_bloginfo( 'name' );
		$subject   = 'Reset your ' . $site_name . ' password';
		$message   = "Hi,\n\n"
			. "You requested a password reset for your " . $site_name . " account.\n\n"
			. "Click the link below to choose a new password:\n\n"
			. $reset_url . "\n\n"
			. "This link expires in 1 hour. If you didn't request this, you can ignore this email.\n\n"
			. "— " . $site_name;

		wp_mail( $user->user_email, $subject, $message );
	}

	return rest_ensure_response( [
		'success' => true,
		'message' => "If that email is registered, you'll receive a password reset link shortly.",
	] );
}

// ── RESET PASSWORD ENDPOINT ──────────────────────────────────────────────────

function mmpt_rest_reset_password( WP_REST_Request $request ) {
	$raw_token = sanitize_text_field( $request->get_param( 'key' )      ?? '' );
	$login     = sanitize_text_field( $request->get_param( 'login' )    ?? '' );
	$password  = $request->get_param( 'password' ) ?? '';

	if ( ! $raw_token || ! $login || ! $password ) {
		return new WP_Error( 'missing_fields', 'Missing required fields.', [ 'status' => 400 ] );
	}

	if ( strlen( $password ) < 8 ) {
		return new WP_Error( 'weak_password', 'Password must be at least 8 characters.', [ 'status' => 400 ] );
	}

	$user = get_user_by( 'login', $login );
	if ( ! $user ) {
		return new WP_Error( 'invalid_key', 'This reset link is invalid or has expired.', [ 'status' => 400 ] );
	}

	$check = check_password_reset_key( $raw_token, $login );
	if ( is_wp_error( $check ) ) {
		return new WP_Error( 'invalid_key', 'This reset link is invalid or has expired.', [ 'status' => 400 ] );
	}

	// Same hook wp-login.php runs, so password-policy plugins can reject it.
	$errors = new WP_Error();
	do_action( 'validate_password_reset', $errors, $user );
	if ( $errors->has_errors() ) {
		return new WP_Error(
			'password_rejected',
			trim( preg_replace( '/^Error:\s*/i', '', wp_strip_all_tags( $errors->get_error_message() ) ) ),
			[ 'status' => 400 ]
		);
	}

	reset_password( $user, $password );
	// No auto-login: the user signs in normally, so 2FA and login hooks apply.

	return rest_ensure_response( [ 'success' => true ] );
}

// ── PROFILE ENDPOINTS ────────────────────────────────────────────────────────

function mmpt_get_profile(): WP_REST_Response {
	$data = get_user_meta( get_current_user_id(), 'mmpt_profile', true );
	return rest_ensure_response( $data ?: (object) [] );
}

function mmpt_save_profile( WP_REST_Request $request ) {
	$params    = $request->get_json_params();
	$sanitized = mmpt_sanitize_profile( $params );

	if ( is_wp_error( $sanitized ) ) {
		return $sanitized;
	}

	$current = get_user_meta( get_current_user_id(), 'mmpt_profile', true );
	if ( $current !== $sanitized
		&& ! update_user_meta( get_current_user_id(), 'mmpt_profile', $sanitized ) ) {
		return new WP_Error( 'profile_save_failed', 'Could not save profile data.', [ 'status' => 500 ] );
	}
	return rest_ensure_response( $sanitized );
}

function mmpt_get_chef_profile(): WP_REST_Response {
	$data = get_user_meta( get_current_user_id(), 'mmpt_chef_profile', true );
	return rest_ensure_response( $data ?: (object) [] );
}

function mmpt_save_chef_profile( WP_REST_Request $request ) {
	$params    = $request->get_json_params();
	$sanitized = mmpt_sanitize_profile( $params );

	if ( is_wp_error( $sanitized ) ) {
		return $sanitized;
	}

	$current = get_user_meta( get_current_user_id(), 'mmpt_chef_profile', true );
	if ( $current !== $sanitized
		&& ! update_user_meta( get_current_user_id(), 'mmpt_chef_profile', $sanitized ) ) {
		return new WP_Error( 'chef_profile_save_failed', 'Could not save chef profile data.', [ 'status' => 500 ] );
	}
	return rest_ensure_response( $sanitized );
}

function mmpt_profile_args(): array {
	return [
		'totalCal' => [ 'type' => 'integer', 'minimum' => 0, 'maximum' => 10000 ],
		'protein'  => [ 'type' => 'object', 'properties' => [
			'grams' => [ 'type' => 'integer', 'minimum' => 0, 'maximum' => 1000 ],
			'pct'   => [ 'type' => 'integer', 'minimum' => 0, 'maximum' => 100 ],
		] ],
		'carbs'    => [ 'type' => 'object', 'properties' => [
			'grams' => [ 'type' => 'integer', 'minimum' => 0, 'maximum' => 1000 ],
			'pct'   => [ 'type' => 'integer', 'minimum' => 0, 'maximum' => 100 ],
		] ],
		'fats'     => [ 'type' => 'object', 'properties' => [
			'grams' => [ 'type' => 'integer', 'minimum' => 0, 'maximum' => 1000 ],
			'pct'   => [ 'type' => 'integer', 'minimum' => 0, 'maximum' => 100 ],
		] ],
		'mealPlan' => [ 'type' => 'object' ],
	];
}

function mmpt_sanitize_profile( $raw ) {
	if ( ! is_array( $raw ) ) {
		return new WP_Error( 'invalid_data', 'Profile data must be a JSON object.', [ 'status' => 400 ] );
	}

	$allowed_days  = [ 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday' ];
	$allowed_meals = [ 'Breakfast', 'Lunch', 'Dinner', 'Snack' ];
	$out           = [];

	if ( isset( $raw['totalCal'] ) ) {
		$v = intval( $raw['totalCal'] );
		if ( $v < 0 || $v > 10000 ) {
			return new WP_Error( 'invalid_totalCal', 'totalCal must be 0–10000.', [ 'status' => 400 ] );
		}
		$out['totalCal'] = $v;
	}

	foreach ( [ 'protein', 'carbs', 'fats' ] as $macro ) {
		if ( isset( $raw[ $macro ] ) && is_array( $raw[ $macro ] ) ) {
			$mg = [];
			if ( isset( $raw[ $macro ]['grams'] ) ) {
				$g = intval( $raw[ $macro ]['grams'] );
				if ( $g < 0 || $g > 1000 ) {
					return new WP_Error( "invalid_{$macro}_grams", "{$macro}.grams must be 0–1000.", [ 'status' => 400 ] );
				}
				$mg['grams'] = $g;
			}
			if ( isset( $raw[ $macro ]['pct'] ) ) {
				$p = intval( $raw[ $macro ]['pct'] );
				if ( $p < 0 || $p > 100 ) {
					return new WP_Error( "invalid_{$macro}_pct", "{$macro}.pct must be 0–100.", [ 'status' => 400 ] );
				}
				$mg['pct'] = $p;
			}
			$out[ $macro ] = $mg;
		}
	}

	if ( isset( $raw['mealPlan'] ) && is_array( $raw['mealPlan'] ) ) {
		$plan = [];
		foreach ( $raw['mealPlan'] as $day => $meals ) {
			if ( ! in_array( $day, $allowed_days, true ) || ! is_array( $meals ) ) {
				continue;
			}
			$plan[ $day ] = [];
			foreach ( $meals as $meal_type => $recipe_ids ) {
				if ( ! in_array( $meal_type, $allowed_meals, true ) || ! is_array( $recipe_ids ) ) {
					continue;
				}
				$safe_ids = [];
				foreach ( $recipe_ids as $rid ) {
					if ( preg_match( '/^[a-zA-Z0-9_\-]{1,64}$/', (string) $rid ) ) {
						$safe_ids[] = (string) $rid;
					}
				}
				$plan[ $day ][ $meal_type ] = $safe_ids;
			}
		}
		$out['mealPlan'] = $plan;
	}

	return $out;
}

// ── SHORTCODE [mmpt_macro_app] ───────────────────────────────────────────────

add_shortcode( 'mmpt_macro_app', 'mmpt_macro_app_shortcode' );

function mmpt_macro_app_shortcode(): string {
	ob_start();

	if ( is_user_logged_in() ) {
		$user       = wp_get_current_user();
		$profile    = get_user_meta( $user->ID, 'mmpt_profile', true );
		$nonce      = wp_create_nonce( 'wp_rest' );
		$logout_url = wp_logout_url( get_permalink() );

		$mmpt_data = [
			'user'      => [
				'id'    => $user->ID,
				'email' => $user->user_email,
				'name'  => $user->display_name,
			],
			'profile'   => $profile ?: (object) [],
			'nonce'     => $nonce,
			'logoutUrl' => $logout_url,
			'restBase'  => rest_url( 'mmpt/v1/' ),
		];
	} else {
		$mmpt_data = [
			'user'             => null,
			'turnstileSiteKey' => get_option( 'mmpt_turnstile_site_key', '' ),
			'restBase'         => rest_url( 'mmpt/v1/' ),
		];
	}

	// Enqueue app.js as a proper WordPress script (bypasses content filtering).
	// wp_localize_script injects window.mmptData before the script runs.
	wp_enqueue_script(
		'mmpt-app',
		plugin_dir_url( __FILE__ ) . 'assets/app.js',
		[],
		'1.1.0',
		true  // load in footer
	);
	wp_localize_script( 'mmpt-app', 'mmptData', $mmpt_data );

	// Enqueue Turnstile for logged-out users
	if ( ! is_user_logged_in() && get_option( 'mmpt_turnstile_site_key', '' ) ) {
		wp_enqueue_script(
			'cf-turnstile',
			'https://challenges.cloudflare.com/turnstile/v0/api.js',
			[],
			null,
			true
		);
	}

	// Output the HTML template (no <script> block — JS is enqueued above)
	$template = plugin_dir_path( __FILE__ ) . 'mmpt-app-template.php';
	if ( file_exists( $template ) ) {
		include $template;
	} else {
		echo '<p style="color:red;">MMPT: app template not found at: ' . esc_html( $template ) . '</p>';
	}

	return ob_get_clean();
}

// ── SHORTCODE [mmpt_macro_app_lifetime] ──────────────────────────────────────
// Same account, login, and profile data as [mmpt_macro_app] — this is the
// same tool, just wearing the Life Time skin (mmpt-app-template-lifetime.php)
// instead of the personal Molly Mangan PT skin. A client who logs in on one
// page is logged in on both, and their macros/meal plan carry over between
// them, since both read/write the same 'mmpt_profile' user meta.
//
// If you'd rather keep Life Time visitors' data completely separate from
// your personal-brand clients, let Claude know and this can be changed to
// its own 'mmpt_profile_lifetime' meta key + its own REST endpoint instead.

add_shortcode( 'mmpt_macro_app_lifetime', 'mmpt_macro_app_lifetime_shortcode' );

function mmpt_macro_app_lifetime_shortcode(): string {
	ob_start();

	if ( is_user_logged_in() ) {
		$user       = wp_get_current_user();
		$profile    = get_user_meta( $user->ID, 'mmpt_profile', true );
		$nonce      = wp_create_nonce( 'wp_rest' );
		$logout_url = wp_logout_url( get_permalink() );

		$mmpt_data = [
			'user'      => [
				'id'    => $user->ID,
				'email' => $user->user_email,
				'name'  => $user->display_name,
			],
			'profile'   => $profile ?: (object) [],
			'nonce'     => $nonce,
			'logoutUrl' => $logout_url,
			'restBase'  => rest_url( 'mmpt/v1/' ),
		];
	} else {
		$mmpt_data = [
			'user'             => null,
			'turnstileSiteKey' => get_option( 'mmpt_turnstile_site_key', '' ),
			'restBase'         => rest_url( 'mmpt/v1/' ),
		];
	}

	// Same app.js as the personal version — the branding lives entirely in
	// the template's CSS/markup, not the JS, so there's nothing to duplicate.
	wp_enqueue_script(
		'mmpt-app-lifetime',
		plugin_dir_url( __FILE__ ) . 'assets/app.js',
		[],
		'1.1.0',
		true
	);
	wp_localize_script( 'mmpt-app-lifetime', 'mmptData', $mmpt_data );

	if ( ! is_user_logged_in() && get_option( 'mmpt_turnstile_site_key', '' ) ) {
		wp_enqueue_script(
			'cf-turnstile',
			'https://challenges.cloudflare.com/turnstile/v0/api.js',
			[],
			null,
			true
		);
	}

	$template = plugin_dir_path( __FILE__ ) . 'mmpt-app-template-lifetime.php';
	if ( file_exists( $template ) ) {
		include $template;
	} else {
		echo '<p style="color:red;">MMPT: Life Time app template not found at: ' . esc_html( $template ) . '</p>';
	}

	return ob_get_clean();
}

// ── SHORTCODE [mmpt_chef_app] ────────────────────────────────────────────────

add_shortcode( 'mmpt_chef_app', 'mmpt_chef_app_shortcode' );

function mmpt_chef_app_shortcode(): string {
	ob_start();

	if ( is_user_logged_in() ) {
		$user       = wp_get_current_user();
		$profile    = get_user_meta( $user->ID, 'mmpt_chef_profile', true );
		$nonce      = wp_create_nonce( 'wp_rest' );
		$logout_url = wp_logout_url( get_permalink() );

		$mmpt_data = [
			'user'      => [
				'id'    => $user->ID,
				'email' => $user->user_email,
				'name'  => $user->display_name,
			],
			'profile'   => $profile ?: (object) [],
			'nonce'     => $nonce,
			'logoutUrl' => $logout_url,
			'restBase'  => rest_url( 'mmpt/v1/' ),
		];
	} else {
		$mmpt_data = [
			'user'             => null,
			'turnstileSiteKey' => get_option( 'mmpt_turnstile_site_key', '' ),
			'restBase'         => rest_url( 'mmpt/v1/' ),
		];
	}

	wp_enqueue_script(
		'mmpt-chef-app',
		plugin_dir_url( __FILE__ ) . 'assets/app-chef.js',
		[],
		'1.0.0',
		true
	);
	wp_localize_script( 'mmpt-chef-app', 'mmptData', $mmpt_data );

	if ( ! is_user_logged_in() && get_option( 'mmpt_turnstile_site_key', '' ) ) {
		wp_enqueue_script(
			'cf-turnstile',
			'https://challenges.cloudflare.com/turnstile/v0/api.js',
			[],
			null,
			true
		);
	}

	$template = plugin_dir_path( __FILE__ ) . 'mmpt-chef-template.php';
	if ( file_exists( $template ) ) {
		include $template;
	} else {
		echo '<p style="color:red;">MMPT: chef template not found at: ' . esc_html( $template ) . '</p>';
	}

	return ob_get_clean();
}
