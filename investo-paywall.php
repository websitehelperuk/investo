<?php
/**
 * Plugin Name: Investo Paywall
 * Description: A lightweight membership and paywall plugin for WordPress.
 * Version: 1.0.0
 * Author: Jules
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Investo_Paywall_Bootstrap Class
 */
class Investo_Paywall_Bootstrap {

	/**
	 * Constructor
	 */
	public function __construct() {
		add_action( 'init', array( $this, 'register_rewrite_rules' ) );
		add_filter( 'query_vars', array( $this, 'register_query_vars' ) );
		add_action( 'template_redirect', array( $this, 'handle_template_redirect' ) );
	}

	/**
	 * Register custom rewrite rules
	 */
	public function register_rewrite_rules() {
		$rules = array(
			'investo-login/?$'     => 'index.php?investo_page=login',
			'investo-register/?$'  => 'index.php?investo_page=register',
			'investo-reset/?$'     => 'index.php?investo_page=reset',
			'investo-dashboard/?$' => 'index.php?investo_page=dashboard',
			'investo-account/?$'   => 'index.php?investo_page=account',
			'investo-billing/?$'   => 'index.php?investo_page=billing',
			'investo-topics/?$'    => 'index.php?investo_page=topics',
		);

		foreach ( $rules as $regex => $query ) {
			add_rewrite_rule( $regex, $query, 'top' );
		}
	}

	/**
	 * Register custom query variables
	 */
	public function register_query_vars( $vars ) {
		$vars[] = 'investo_page';
		return $vars;
	}

	/**
	 * Handle template redirection for custom routes
	 */
	public function handle_template_redirect() {
		$page = get_query_var( 'investo_page' );

		if ( ! $page ) {
			return;
		}

		$template_map = array(
			'login'     => 'account.php',
			'register'  => 'account.php',
			'reset'     => 'account.php',
			'dashboard' => 'dashboard.php',
			'account'   => 'account.php',
			'billing'   => 'billing.php',
			'topics'    => 'topics.php',
		);

		if ( isset( $template_map[ $page ] ) ) {
			$template_file = plugin_dir_path( __FILE__ ) . 'templates/' . $template_map[ $page ];

			if ( file_exists( $template_file ) ) {
				global $wp_query;
				$wp_query->is_404 = false;
				status_header( 200 );
				include $template_file;
				exit;
			}
		}
	}

	/**
	 * Activation hook: flush rewrite rules
	 */
	public static function activate() {
		$instance = new self();
		$instance->register_rewrite_rules();
		flush_rewrite_rules();
	}
}

// Initialize the bootstrap class
new Investo_Paywall_Bootstrap();

// Activation hook registration
register_activation_hook( __FILE__, array( 'Investo_Paywall_Bootstrap', 'activate' ) );
