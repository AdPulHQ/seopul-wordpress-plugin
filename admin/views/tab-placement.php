<?php

defined( 'ABSPATH' ) || exit;

?>
<div id="seopul-tab-placement" class="seopul-tab-panel" role="tabpanel">

	<?php Seopul_Admin_View::important_integration_notice( 'seopul-placement-important-notice' ); ?>

	<?php
	Seopul_Admin_View::collapsible_section_start(
		__( 'About Textlinks', 'seopul' ),
		array(
			'dashicon'    => 'dashicons-welcome-learn-more',
			'id'          => 'placement-intro',
			'expanded'    => false,
			'extra_class' => 'seopul-settings-group--tab-intro',
		)
	);
	?>
		<div class="seopul-placement-intro-content" style="display: flex; flex-direction: column; gap: 16px;">
			<p class="seopul-placement-intro-guide">
				<a href="<?php echo esc_url( SEOPUL_PLUGIN_DOCS_WP_INTEGRATION_URL ); ?>" class="button" target="_blank" rel="noopener noreferrer">
					<?php
					echo esc_html__( 'View Full Setup Guide', 'seopul' );
					echo ' <span aria-hidden="true">→</span>';
					?>
					<span class="screen-reader-text">
						<?php esc_html_e( '(opens in a new tab)', 'seopul' ); ?>
					</span>
				</a>
			</p>
			<p><?php esc_html_e( 'Textlink lets you automatically display backlinks on your website.', 'seopul' ); ?></p>
			<div class="seopul-placement-features" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 12px;">
				<div class="seopul-placement-feature" style="padding: 12px; background: #f6f7f7; border-radius: 8px; border-left: 3px solid #ecc446;">
					<strong style="display: block; margin-bottom: 4px; color: #1d2327;">
						<span class="dashicons dashicons-yes-alt" style="color: #ecc446;"></span>
						<?php esc_html_e( 'Auto Placement', 'seopul' ); ?>
					</strong>
					<span style="font-size: 13px; color: #646970;"><?php esc_html_e( 'Automatically show links in header, footer, or homepage', 'seopul' ); ?></span>
				</div>
				<div class="seopul-placement-feature" style="padding: 12px; background: #f6f7f7; border-radius: 8px; border-left: 3px solid #ecc446;">
					<strong style="display: block; margin-bottom: 4px; color: #1d2327;">
						<span class="dashicons dashicons-editor-code" style="color: #ecc446;"></span>
						<?php esc_html_e( 'Manual Placement', 'seopul' ); ?>
					</strong>
					<span style="font-size: 13px; color: #646970;"><?php esc_html_e( 'Use shortcodes to place links anywhere', 'seopul' ); ?></span>
				</div>
			</div>
		</div>
	<?php Seopul_Admin_View::collapsible_section_end(); ?>

	<?php
	Seopul_Admin_View::collapsible_section_start(
		__( 'Auto Placement', 'seopul' ),
		array(
			'dashicon' => 'dashicons-layout',
			'id'       => 'placement-auto',
			'expanded' => true,
		)
	);
	?>
		<p class="description" style="margin-bottom: 16px;">
			<?php esc_html_e( 'Choose where textlinks should appear on your website:', 'seopul' ); ?>
		</p>

		<div class="seopul-placement-groups">
			<fieldset class="seopul-placement-group <?php echo ! empty( $settings['placements']['top'] ) ? 'is-enabled' : 'is-disabled'; ?>" data-seopul-group="top">
				<h3>
					<span class="dashicons dashicons-arrow-up-alt2" style="color: #ecc446;"></span>
					<?php esc_html_e( 'Header', 'seopul' ); ?>
				</h3>
				<label class="seopul-placement-toggle">
					<input type="checkbox" class="seopul-placement-toggle-input" name="<?php echo esc_attr( SEOPUL_PLUGIN_OPTION_KEY ); ?>[top_enabled]" value="1" <?php checked( ! empty( $settings['placements']['top'] ) ); ?> />
					<span class="seopul-toggle-label"><?php esc_html_e( 'Enable header placement', 'seopul' ); ?></span>
				</label>
				<div class="seopul-placement-options">
					<p style="margin: 0 0 8px; font-weight: 600; color: #1d2327;">
						<?php esc_html_e( 'Position:', 'seopul' ); ?>
					</p>
					<label style="display: flex; align-items: center; gap: 8px; margin-bottom: 6px;">
						<input type="radio" name="<?php echo esc_attr( SEOPUL_PLUGIN_OPTION_KEY ); ?>[top_position]" value="above_header" <?php checked( 'above_header', $settings['top_position'] ); ?> <?php disabled( empty( $settings['placements']['top'] ) ); ?> />
						<span><?php esc_html_e( 'Above header (top of page)', 'seopul' ); ?></span>
					</label>
					<label style="display: flex; align-items: center; gap: 8px;">
						<input type="radio" name="<?php echo esc_attr( SEOPUL_PLUGIN_OPTION_KEY ); ?>[top_position]" value="below_header" <?php checked( 'below_header', $settings['top_position'] ); ?> <?php disabled( empty( $settings['placements']['top'] ) ); ?> />
						<span><?php esc_html_e( 'Below header (menu area)', 'seopul' ); ?></span>
					</label>
					<p class="description" style="margin-top: 8px;">
						<span class="dashicons dashicons-info" style="color: #646970;"></span>
						<?php esc_html_e( 'Links will appear in your site header or navigation area.', 'seopul' ); ?>
					</p>
				</div>
			</fieldset>

			<fieldset class="seopul-placement-group <?php echo ! empty( $settings['placements']['body'] ) ? 'is-enabled' : 'is-disabled'; ?>" data-seopul-group="body">
				<h3>
					<span class="dashicons dashicons-text-page" style="color: #ecc446;"></span>
					<?php esc_html_e( 'Body', 'seopul' ); ?>
				</h3>
				<div class="seopul-placement-notice" style="margin: 0 0 12px; padding: 10px; background: #fffbe6; border-left: 3px solid #dba617; border-radius: 4px;">
					<p style="margin: 0; font-size: 13px; color: #646970;">
						<span class="dashicons dashicons-warning" style="color: #dba617;"></span>
						<?php
						printf(

							esc_html__( 'If your site is built with Elementor or other page builders, auto placement may not work. Use shortcode %s instead.', 'seopul' ),
							'<code>[seopul_textlink position="body"]</code>'
						);
						?>
					</p>
				</div>
				<label class="seopul-placement-toggle">
					<input type="checkbox" class="seopul-placement-toggle-input" name="<?php echo esc_attr( SEOPUL_PLUGIN_OPTION_KEY ); ?>[body_enabled]" value="1" <?php checked( ! empty( $settings['placements']['body'] ) ); ?> />
					<span class="seopul-toggle-label"><?php esc_html_e( 'Enable body placement', 'seopul' ); ?></span>
				</label>
				<div class="seopul-placement-options">
					<p class="description" style="margin: 0;">
						<span class="dashicons dashicons-info" style="color: #646970;"></span>
						<?php esc_html_e( 'Links will appear in the main content area of your site.', 'seopul' ); ?>
					</p>
				</div>
			</fieldset>

			<fieldset class="seopul-placement-group <?php echo ! empty( $settings['placements']['footer'] ) ? 'is-enabled' : 'is-disabled'; ?>" data-seopul-group="footer">
				<h3>
					<span class="dashicons dashicons-arrow-down-alt2" style="color: #ecc446;"></span>
					<?php esc_html_e( 'Footer', 'seopul' ); ?>
				</h3>
				<label class="seopul-placement-toggle">
					<input type="checkbox" class="seopul-placement-toggle-input" name="<?php echo esc_attr( SEOPUL_PLUGIN_OPTION_KEY ); ?>[footer_enabled]" value="1" <?php checked( ! empty( $settings['placements']['footer'] ) ); ?> />
					<span class="seopul-toggle-label"><?php esc_html_e( 'Enable footer placement', 'seopul' ); ?></span>
				</label>
				<div class="seopul-placement-options">
					<p class="description" style="margin: 0;">
						<span class="dashicons dashicons-info" style="color: #646970;"></span>
						<?php esc_html_e( 'Links will appear in the bottom section of your site.', 'seopul' ); ?>
					</p>
				</div>
			</fieldset>

			<fieldset class="seopul-placement-group <?php echo ! empty( $settings['placements']['breadcrumb'] ) ? 'is-enabled' : 'is-disabled'; ?>" data-seopul-group="breadcrumb">
				<h3>
					<span class="dashicons dashicons-admin-generic" style="color: #ecc446;"></span>
					<?php esc_html_e( 'Breadcrumb', 'seopul' ); ?>
				</h3>
				<label class="seopul-placement-toggle" style="display: none;">
					<input type="checkbox" class="seopul-placement-toggle-input" name="<?php echo esc_attr( SEOPUL_PLUGIN_OPTION_KEY ); ?>[breadcrumb_enabled]" value="1" <?php checked( ! empty( $settings['placements']['breadcrumb'] ) ); ?> />
					<span class="seopul-toggle-label"><?php esc_html_e( 'Enable breadcrumb placement', 'seopul' ); ?></span>
				</label>
				<div class="seopul-placement-options">
					<p class="description" style="margin: 0;">
						<span class="dashicons dashicons-info" style="color: #646970;"></span>
						<?php esc_html_e( 'Links will appear in the breadcrumb area. Use shortcode [seopul_textlink position="breadcrumb"] for manual placement.', 'seopul' ); ?>
					</p>
				</div>
			</fieldset>

			<fieldset class="seopul-placement-group <?php echo ! empty( $settings['placements']['sidebar'] ) ? 'is-enabled' : 'is-disabled'; ?>" data-seopul-group="sidebar">
				<h3>
					<span class="dashicons dashicons-align-left" style="color: #ecc446;"></span>
					<?php esc_html_e( 'Sidebar', 'seopul' ); ?>
				</h3>
				<label class="seopul-placement-toggle" style="display: none;">
					<input type="checkbox" class="seopul-placement-toggle-input" name="<?php echo esc_attr( SEOPUL_PLUGIN_OPTION_KEY ); ?>[sidebar_enabled]" value="1" <?php checked( ! empty( $settings['placements']['sidebar'] ) ); ?> />
					<span class="seopul-toggle-label"><?php esc_html_e( 'Enable sidebar placement', 'seopul' ); ?></span>
				</label>
				<div class="seopul-placement-options">
					<p class="description" style="margin: 0;">
						<span class="dashicons dashicons-info" style="color: #646970;"></span>
						<?php esc_html_e( 'Links will appear in the sidebar area. Use shortcode [seopul_textlink position="sidebar"] for manual placement.', 'seopul' ); ?>
					</p>
				</div>
			</fieldset>
		</div>
	<?php Seopul_Admin_View::collapsible_section_end(); ?>

	<p class="submit seopul-placement-submit-row">
		<button type="submit" class="button button-primary">
			<?php esc_html_e( 'Save Settings', 'seopul' ); ?>
		</button>
		<button type="button" id="seopul-fetch-preview" class="button">
			<?php echo esc_html__( 'Preview Links', 'seopul' ); ?>
		</button>
	</p>

	<div class="seopul-next-steps-banner" id="seopul-next-steps-banner-placement" hidden>
		<button type="button" class="seopul-next-steps-dismiss" aria-label="<?php esc_attr_e( 'Dismiss', 'seopul' ); ?>">
			<span class="dashicons dashicons-no-alt" aria-hidden="true"></span>
			<span class="screen-reader-text"><?php esc_html_e( 'Dismiss', 'seopul' ); ?></span>
		</button>
		<nav class="seopul-next-steps seopul-placement-next-steps" aria-label="<?php esc_attr_e( 'Suggested next steps', 'seopul' ); ?>">
			<h3 class="seopul-next-steps-heading"><?php esc_html_e( 'Next step:', 'seopul' ); ?></h3>
			<p class="seopul-next-steps-lead description"><?php esc_html_e( 'After saving, open your live site to confirm how textlinks look.', 'seopul' ); ?></p>
			<div class="seopul-next-steps-actions">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="button" target="_blank" rel="noopener noreferrer">
					<?php echo esc_html__( '🌐 View Website', 'seopul' ); ?>
					<span class="screen-reader-text"><?php esc_html_e( '(opens in a new tab)', 'seopul' ); ?></span>
				</a>
			</div>
		</nav>
	</div>

	<div id="seopul-preview-box" style="display:none;">
		<?php
		Seopul_Admin_View::collapsible_section_start(
			__( 'Live Preview', 'seopul' ),
			array(
				'dashicon'    => 'dashicons-visibility',
				'id'          => 'placement-preview',
				'expanded'    => false,
				'extra_class' => 'seopul-settings-group--preview',
			)
		);
		?>
			<p class="description" style="margin-bottom: 12px;">
				<?php esc_html_e( 'This shows how your textlinks will be displayed on your website.', 'seopul' ); ?>
			</p>
			<p class="description">
				<span class="dashicons dashicons-info" style="color: #646970;"></span>
				<?php esc_html_e( 'The actual display may vary depending on your theme and caching.', 'seopul' ); ?>
			</p>
			<div id="seopul-preview-content" class="seopul-preview-content"></div>
		<?php Seopul_Admin_View::collapsible_section_end(); ?>
	</div>

	<?php
	Seopul_Admin_View::collapsible_section_start(
		__( 'Manual Placement (Shortcodes)', 'seopul' ),
		array(
			'dashicon'    => 'dashicons-editor-code',
			'id'          => 'placement-shortcodes',
			'expanded'    => false,
			'extra_class' => 'seopul-settings-group--shortcodes',
		)
	);
	?>
		<div class="seopul-shortcode-list">
			<?php
			$shortcodes = array(
				'top'           => array(
					'label' => __( 'Header Placement', 'seopul' ),
					'icon' => 'dashicons-arrow-up-alt2',
				),
				'body'          => array(
					'label' => __( 'Body Placement', 'seopul' ),
					'icon' => 'dashicons-text-page',
				),
				'footer'     => array(
					'label' => __( 'Footer Placement', 'seopul' ),
					'icon' => 'dashicons-arrow-down-alt2',
				),
				'breadcrumb' => array(
					'label' => __( 'Breadcrumb Placement', 'seopul' ),
					'icon' => 'dashicons-admin-generic',
				),
				'sidebar'       => array(
					'label' => __( 'Sidebar Placement', 'seopul' ),
					'icon' => 'dashicons-align-left',
				),
			);
			foreach ( $shortcodes as $sc_position => $sc_data ) :
				$sc_value = '[seopul_textlink position="' . $sc_position . '"]';
				?>
				<div class="seopul-shortcode-item">
					<div style="display: flex; align-items: center; gap: 8px; margin-bottom: 8px;">
						<span class="dashicons <?php echo esc_attr( $sc_data['icon'] ); ?>" style="color: #ecc446;"></span>
						<span class="seopul-shortcode-label"><?php echo esc_html( $sc_data['label'] ); ?></span>
					</div>
					<span class="seopul-shortcode-field">
						<code class="seopul-shortcode-value"><?php echo esc_html( $sc_value ); ?></code>
						<button type="button" class="button button-small seopul-copy-shortcode" data-shortcode="<?php echo esc_attr( $sc_value ); ?>">
							<?php esc_html_e( 'Copy', 'seopul' ); ?>
						</button>
					</span>
				</div>
			<?php endforeach; ?>

			<div class="seopul-shortcode-help">
				<h4><?php esc_html_e( 'How to use shortcodes:', 'seopul' ); ?></h4>

				<p><strong><?php esc_html_e( 'Method 1: Widget', 'seopul' ); ?></strong></p>
				<ol>
					<li><?php
						printf(

							esc_html__( 'Go to %s', 'seopul' ),
							'<strong>' . esc_html__( 'Appearance → Widgets', 'seopul' ) . '</strong>'
						);
					?></li>
					<li><?php esc_html_e( 'Add a Shortcode block and paste the shortcode', 'seopul' ); ?></li>
					<li><?php esc_html_e( 'Save', 'seopul' ); ?></li>
				</ol>

				<p><strong><?php esc_html_e( 'Method 2: Page/Post Editor', 'seopul' ); ?></strong></p>
				<ol>
					<li><?php esc_html_e( 'Edit the page or post where you want the links', 'seopul' ); ?></li>
					<li><?php esc_html_e( 'Add a Shortcode block and paste the shortcode', 'seopul' ); ?></li>
					<li><?php esc_html_e( 'Update or Publish', 'seopul' ); ?></li>
				</ol>

				<p><strong><?php esc_html_e( 'Method 3: Page Builders', 'seopul' ); ?></strong></p>
				<ul>
					<li><strong>Elementor:</strong> <?php esc_html_e( 'Use the Shortcode widget', 'seopul' ); ?></li>
					<li><strong>WPBakery:</strong> <?php esc_html_e( 'Use a Text Block element', 'seopul' ); ?></li>
					<li><strong>Divi:</strong> <?php esc_html_e( 'Use a Code module', 'seopul' ); ?></li>
					<li><strong>Beaver Builder:</strong> <?php esc_html_e( 'Use an HTML module', 'seopul' ); ?></li>
				</ul>

				<p><strong><?php esc_html_e( 'Method 4: PHP Template (for developers)', 'seopul' ); ?></strong></p>
				<p class="description"><?php esc_html_e( 'Add to your theme template file:', 'seopul' ); ?></p>
				<p><code>&lt;?php echo do_shortcode('[seopul_textlink position="footer"]'); ?&gt;</code></p>
			</div>
		</div>
	<?php Seopul_Admin_View::collapsible_section_end(); ?>

	<?php
	Seopul_Admin_View::collapsible_section_start(
		__( 'Troubleshooting', 'seopul' ),
		array(
			'dashicon'    => 'dashicons-admin-tools',
			'id'          => 'placement-troubleshooting',
			'expanded'    => false,
			'extra_class' => 'seopul-settings-group--troubleshooting',
		)
	);
	?>
		<div class="seopul-shortcode-help seopul-troubleshooting-help">
			<h4><?php esc_html_e( 'No textlinks showing', 'seopul' ); ?></h4>
			<ul>
				<li><?php esc_html_e( 'Check that your domain key is correct (General settings)', 'seopul' ); ?></li>
				<li><?php esc_html_e( 'Verify your domain is active in SEOPul', 'seopul' ); ?></li>
				<li><?php esc_html_e( 'Ensure you have active textlink orders', 'seopul' ); ?></li>
				<li><?php esc_html_e( 'Click the "Preview Links" button above', 'seopul' ); ?></li>
			</ul>

			<h4><?php esc_html_e( 'Links not in expected position', 'seopul' ); ?></h4>
			<ul>
				<li><?php esc_html_e( 'Your theme may override certain areas (especially header)', 'seopul' ); ?></li>
				<li><?php esc_html_e( 'Try switching to another position to test', 'seopul' ); ?></li>
				<li><?php esc_html_e( 'Use shortcodes for manual placement', 'seopul' ); ?></li>
			</ul>

			<h4><?php esc_html_e( 'Page shows outdated content', 'seopul' ); ?></h4>
			<ul>
				<li><?php esc_html_e( 'Clear your website cache', 'seopul' ); ?></li>
				<li><?php esc_html_e( 'Disable caching plugins temporarily to test', 'seopul' ); ?></li>
				<li><?php esc_html_e( 'Refresh the page', 'seopul' ); ?></li>
			</ul>

			<h4><?php esc_html_e( 'Duplicate or multiple links', 'seopul' ); ?></h4>
			<p><?php esc_html_e( 'This may happen if textlinks are already integrated manually (e.g., via Nginx/Apache or custom code) and the plugin is also enabled.', 'seopul' ); ?></p>
			<p><?php esc_html_e( 'Please disable one method and use only a single integration.', 'seopul' ); ?></p>

			<div class="seopul-troubleshooting-cta">
				<h4><?php esc_html_e( 'Still need help?', 'seopul' ); ?></h4>
				<p>
					<a href="<?php echo esc_url( SEOPUL_PLUGIN_DOCS_WP_INTEGRATION_URL ); ?>" class="button" target="_blank" rel="noopener noreferrer">
						<?php
						echo esc_html__( 'Open Full Setup Guide', 'seopul' );
						echo ' <span aria-hidden="true">→</span>';
						?>
						<span class="screen-reader-text">
							<?php esc_html_e( '(opens in a new tab)', 'seopul' ); ?>
						</span>
					</a>
				</p>
			</div>
		</div>
	<?php Seopul_Admin_View::collapsible_section_end(); ?>
</div>
