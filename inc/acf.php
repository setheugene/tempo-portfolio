<?php
/**
 * ACF Pro presence check.
 *
 * The component system in inc/components.php depends on
 * acf_add_local_field_group(), which only exists when ACF Pro is
 * active (flexible content fields require the Pro version). Fail
 * gracefully with an admin notice instead of a fatal error.
 *
 * @package Tempo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'admin_notices',
	function () {
		if ( function_exists( 'acf_add_local_field_group' ) ) {
			return;
		}

		if ( ! current_user_can( 'activate_plugins' ) ) {
			return;
		}
		?>
		<div class="notice notice-error">
			<p>
				<?php
				esc_html_e(
					'The Tempo theme requires Advanced Custom Fields PRO to be installed and active. Page components will not be available until it is.',
					'tempo'
				);
				?>
			</p>
		</div>
		<?php
	}
);
