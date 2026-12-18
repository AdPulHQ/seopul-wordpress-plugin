<?php

defined( 'ABSPATH' ) || exit;

?>
<div id="seopul-tab-auto-guestpost" class="seopul-tab-panel" role="tabpanel">

	<?php Seopul_Admin_View::important_integration_notice( 'seopul-guestpost-important-notice' ); ?>

	<?php
	Seopul_Admin_View::collapsible_section_start(
		__( 'About Auto Guest Post', 'seopul' ),
		array(
			'dashicon'    => 'dashicons-welcome-learn-more',
			'id'          => 'guestpost-intro',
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
			<p><?php esc_html_e( 'Auto Guest Post lets you display synced guest posts on your WordPress site.', 'seopul' ); ?></p>
			<div class="seopul-guestpost-features" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 12px;">
				<div class="seopul-guestpost-feature" style="padding: 12px; background: #f6f7f7; border-radius: 8px; border-left: 3px solid #ecc446;">
					<strong style="display: block; margin-bottom: 4px; color: #1d2327;">
						<span class="dashicons dashicons-superhero" style="color: #ecc446;"></span>
						<?php esc_html_e( 'Automatic Sync', 'seopul' ); ?>
					</strong>
					<span style="font-size: 13px; color: #646970;"><?php esc_html_e( 'Posts sync automatically from SEOPul', 'seopul' ); ?></span>
				</div>
				<div class="seopul-guestpost-feature" style="padding: 12px; background: #f6f7f7; border-radius: 8px; border-left: 3px solid #ecc446;">
					<strong style="display: block; margin-bottom: 4px; color: #1d2327;">
						<span class="dashicons dashicons-welcome-widgets-menus" style="color: #ecc446;"></span>
						<?php esc_html_e( 'Flexible Display', 'seopul' ); ?>
					</strong>
					<span style="font-size: 13px; color: #646970;"><?php esc_html_e( 'Show posts via shortcode or custom URLs', 'seopul' ); ?></span>
				</div>
			</div>
		</div>
	<?php Seopul_Admin_View::collapsible_section_end(); ?>

	<?php
	Seopul_Admin_View::collapsible_section_start(
		__( 'Quick Setup Guide', 'seopul' ),
		array(
			'dashicon'    => 'dashicons-yes-alt',
			'id'          => 'guestpost-quick-setup',
			'expanded'    => false,
			'extra_class' => 'seopul-settings-group--guestpost-quick-setup',
		)
	);
	?>
		<div class="seopul-setup-wizard" style="display: flex; flex-direction: column; gap: 16px;">
			<div class="seopul-setup-intro" style="padding: 12px; background: linear-gradient(135deg, #f0f6fc 0%, #e7f3ff 100%); border-radius: 8px; border-left: 3px solid #ecc446;">
				<p style="margin: 0; font-weight: 600; color: #1d2327;">
					<span class="dashicons dashicons-info" style="color: #ecc446;"></span>
					<?php esc_html_e( 'Follow these steps to set up Auto Guest Post on your site:', 'seopul' ); ?>
				</p>
			</div>

			<div class="seopul-setup-steps" style="display: flex; flex-direction: column; gap: 16px;">
				<div class="seopul-setup-step" style="padding: 16px; background: #ffffff; border: 1px solid #e0e4e7; border-radius: 8px;">
					<div style="display: flex; align-items: center; gap: 12px; margin-bottom: 8px;">
						<span class="seopul-step-number" style="display: inline-flex; align-items: center; justify-content: center; min-width: 28px; height: 28px; padding: 0 8px; background: linear-gradient(135deg, #ecc446 0%, #ffa101 100%); color: #ffffff; border-radius: 8px; font-size: 13px; font-weight: 600;">1</span>
						<strong style="color: #1d2327;"><?php esc_html_e( 'Enter Guest Post URL Slug', 'seopul' ); ?></strong>
					</div>
					<p class="description" style="margin: 0;">
						<?php esc_html_e( 'Choose a URL prefix for guest post detail pages. Example: gposts or guest-posts', 'seopul' ); ?>
					</p>
					<div style="margin-top: 8px; padding: 8px 12px; background: #f0f0f1; border-radius: 6px; font-family: monospace; font-size: 13px;">
						<?php echo esc_html( home_url( '/gposts/your-post-slug/' ) ); ?>
					</div>
				</div>

				<div class="seopul-setup-step" style="padding: 16px; background: #ffffff; border: 1px solid #e0e4e7; border-radius: 8px;">
					<div style="display: flex; align-items: center; gap: 12px; margin-bottom: 8px;">
						<span class="seopul-step-number" style="display: inline-flex; align-items: center; justify-content: center; min-width: 28px; height: 28px; padding: 0 8px; background: linear-gradient(135deg, #ecc446 0%, #ffa101 100%); color: #ffffff; border-radius: 8px; font-size: 13px; font-weight: 600;">2</span>
						<strong style="color: #1d2327;"><?php esc_html_e( 'Choose Display Page (Optional)', 'seopul' ); ?></strong>
					</div>
					<p class="description" style="margin: 0;">
						<?php esc_html_e( 'Select a WordPress page where guest posts should appear. If you skip this, steps 4-6 are not required.', 'seopul' ); ?>
					</p>
				</div>

				<div class="seopul-setup-step" style="padding: 16px; background: #ffffff; border: 1px solid #e0e4e7; border-radius: 8px;">
					<div style="display: flex; align-items: center; gap: 12px; margin-bottom: 8px;">
						<span class="seopul-step-number" style="display: inline-flex; align-items: center; justify-content: center; min-width: 28px; height: 28px; padding: 0 8px; background: linear-gradient(135deg, #ecc446 0%, #ffa101 100%); color: #ffffff; border-radius: 8px; font-size: 13px; font-weight: 600;">3</span>
						<strong style="color: #1d2327;"><?php esc_html_e( 'Save Settings', 'seopul' ); ?></strong>
					</div>
					<p class="description" style="margin: 0;">
						<?php esc_html_e( 'Click the "Save Settings" button below to apply your changes.', 'seopul' ); ?>
					</p>
				</div>

				<div class="seopul-setup-step-conditional" style="margin-top: 8px; padding: 16px; background: linear-gradient(135deg, #fffbe6 0%, #fff7e6 100%); border-radius: 8px; border-left: 3px solid #dba617;">
					<p style="margin: 0 0 12px; font-weight: 600; color: #1d2327;">
						<span class="dashicons dashicons-warning" style="color: #dba617;"></span>
						<?php esc_html_e( 'Only if you completed step 2 (selected a page):', 'seopul' ); ?>
					</p>
					<div style="display: flex; flex-direction: column; gap: 12px;">
						<div class="seopul-setup-step" style="padding: 12px; background: #ffffff; border: 1px solid #e0e4e7; border-radius: 8px;">
							<div style="display: flex; align-items: center; gap: 12px; margin-bottom: 6px;">
								<span class="seopul-step-number" style="display: inline-flex; align-items: center; justify-content: center; min-width: 28px; height: 28px; padding: 0 8px; background: linear-gradient(135deg, #dba617 0%, #b89212 100%); color: #ffffff; border-radius: 8px; font-size: 13px; font-weight: 600;">4</span>
								<strong style="color: #1d2327;"><?php esc_html_e( 'Edit Your Page', 'seopul' ); ?></strong>
							</div>
							<p class="description" style="margin: 0;"><?php esc_html_e( 'Open the page you selected in the WordPress editor', 'seopul' ); ?></p>
						</div>

						<div class="seopul-setup-step" style="padding: 12px; background: #ffffff; border: 1px solid #e0e4e7; border-radius: 8px;">
							<div style="display: flex; align-items: center; gap: 12px; margin-bottom: 6px;">
								<span class="seopul-step-number" style="display: inline-flex; align-items: center; justify-content: center; min-width: 28px; height: 28px; padding: 0 8px; background: linear-gradient(135deg, #dba617 0%, #b89212 100%); color: #ffffff; border-radius: 8px; font-size: 13px; font-weight: 600;">5</span>
								<strong style="color: #1d2327;"><?php esc_html_e( 'Add Shortcode', 'seopul' ); ?></strong>
							</div>
							<p class="description" style="margin: 0;"><?php esc_html_e( 'Add a Shortcode block and paste:', 'seopul' ); ?></p>
							<div style="margin-top: 6px; padding: 8px 12px; background: #f0f0f1; border-radius: 6px; font-family: monospace; font-size: 13px;">
								<?php echo esc_html( '[seopul_guestpost_list]' ); ?>
							</div>
						</div>

						<div class="seopul-setup-step" style="padding: 12px; background: #ffffff; border: 1px solid #e0e4e7; border-radius: 8px;">
							<div style="display: flex; align-items: center; gap: 12px; margin-bottom: 6px;">
								<span class="seopul-step-number" style="display: inline-flex; align-items: center; justify-content: center; min-width: 28px; height: 28px; padding: 0 8px; background: linear-gradient(135deg, #dba617 0%, #b89212 100%); color: #ffffff; border-radius: 8px; font-size: 13px; font-weight: 600;">6</span>
								<strong style="color: #1d2327;"><?php esc_html_e( 'Update & View', 'seopul' ); ?></strong>
							</div>
							<p class="description" style="margin: 0;"><?php esc_html_e( 'Update the page and view it on your website', 'seopul' ); ?></p>
						</div>
					</div>
				</div>
			</div>
		</div>
	<?php Seopul_Admin_View::collapsible_section_end(); ?>

	<?php
	Seopul_Admin_View::collapsible_section_start(
		__( 'Basic Settings', 'seopul' ),
		array(
			'dashicon'    => 'dashicons-welcome-write-blog',
			'id'          => 'guestpost-basic',
			'expanded'    => true,
			'extra_class' => 'seopul-settings-group--guest-posts',
		)
	);
	?>
		<table class="form-table" role="presentation">
			<tr>
				<th scope="row">
					<label><?php esc_html_e( 'Guest Post URL Slug', 'seopul' ); ?></label>
				</th>
				<td>
					<div id="seopul-gp-prefix-cards-container" class="seopul-gp-prefix-cards">
						<?php
						$domain_keys = Seopul_Settings::get_domain_keys();
						$seopul_gp_prefix_arr = isset( $settings['guestpost_prefix'] ) ? $settings['guestpost_prefix'] : array();
						if ( is_string( $seopul_gp_prefix_arr ) ) {
							$legacy_prefix = $seopul_gp_prefix_arr;
							$seopul_gp_prefix_arr = array();
							if ( ! empty( $domain_keys ) ) {
								$seopul_gp_prefix_arr[ $domain_keys[0] ] = $legacy_prefix;
							}
						}

						if ( empty( $seopul_gp_prefix_arr ) ) {
							$seopul_gp_prefix_arr = array( '' => '' );
						}

						$seopul_gp_home_base    = trailingslashit( home_url() );
						$seopul_gp_example_slug = 'post-name';

						foreach ( $seopul_gp_prefix_arr as $current_key => $val ) :
							$preview_slug = '' !== $val ? $val : 'gposts';
						?>
							<div class="seopul-gp-prefix-card seopul-gp-prefix-row" style="padding: 16px; border: 1px solid #ccd0d4; border-radius: 6px; margin-bottom: 12px; background: #fff; position: relative;">
								<div style="font-weight: 600; margin-bottom: 8px; color: #1d2327; display: flex; align-items: center; gap: 8px;">
									<label><?php esc_html_e( 'Domain Key:', 'seopul' ); ?></label>
									<select name="<?php echo esc_attr( SEOPUL_PLUGIN_OPTION_KEY ); ?>[guestpost_prefix_keys][]" class="seopul-gp-domain-key-select">
										<option value=""><?php esc_html_e( '&mdash; Select a Domain Key &mdash;', 'seopul' ); ?></option>
										<?php foreach ( $domain_keys as $dk ) : ?>
											<option value="<?php echo esc_attr( $dk ); ?>" <?php selected( $current_key, $dk ); ?>><?php echo esc_html( $dk ); ?></option>
										<?php endforeach; ?>
									</select>
								</div>
								<div class="seopul-gp-prefix-field">
									<input
										type="text"
										name="<?php echo esc_attr( SEOPUL_PLUGIN_OPTION_KEY ); ?>[guestpost_prefix_values][]"
										value="<?php echo esc_attr( $val ); ?>"
										class="regular-text code seopul-guestpost-prefix-input"
										placeholder="<?php esc_attr_e( 'Enter URL slug (e.g. gposts)', 'seopul' ); ?>"
										autocomplete="off"
									/>
									<span class="seopul-field-error seopul-gp-prefix-error" role="alert" aria-live="polite" hidden></span>

									<div class="seopul-gp-url-preview" style="margin-top: 8px;" data-home-base="<?php echo esc_attr( $seopul_gp_home_base ); ?>" data-example-slug="<?php echo esc_attr( $seopul_gp_example_slug ); ?>" data-fallback-slug="gposts">
										<span class="seopul-gp-url-preview-label"><?php esc_html_e( 'Preview:', 'seopul' ); ?></span>
										<span class="seopul-gp-url-preview-text seopul-status-text">
											<span class="seopul-gp-url-preview-base"><?php echo esc_html( $seopul_gp_home_base ); ?></span><span class="seopul-gp-url-preview-slug"><?php echo esc_html( $preview_slug ); ?></span><span class="seopul-gp-url-preview-tail">/<?php echo esc_html( $seopul_gp_example_slug ); ?></span>
										</span>
									</div>
								</div>
								<button type="button" class="button-link seopul-gp-prefix-remove" aria-label="<?php esc_attr_e( 'Remove this slug', 'seopul' ); ?>" style="position: absolute; top: 16px; right: 16px;">
									<span class="dashicons dashicons-trash" aria-hidden="true"></span>
								</button>
							</div>
						<?php endforeach; ?>
					</div>
					<div style="margin-top: 8px;">
						<button type="button" class="button" id="seopul-add-gp-prefix-card">
							<span class="dashicons dashicons-plus-alt2" style="margin-top: 4px;" aria-hidden="true"></span>
							<?php esc_html_e( 'Add Guest Post URL Slug', 'seopul' ); ?>
						</button>
					</div>
					<?php if ( empty( $domain_keys ) ) : ?>
						<p class="description" style="color: #d63638; margin-top: 8px;">
							<?php esc_html_e( 'Please add a Domain Key in General Settings first.', 'seopul' ); ?>
						</p>
					<?php endif; ?>
					<p class="description" style="margin-top: 8px;">
						<?php esc_html_e( 'This is the URL path used for guest post detail pages. Only lowercase letters, numbers, and hyphens are allowed.', 'seopul' ); ?>
						<br />
						<?php esc_html_e( 'Example: gposts or guest-posts.', 'seopul' ); ?>
					</p>
					<div class="seopul-warning-box" style="margin-top: 12px; padding: 12px; background: #fffbe6; border-left: 3px solid #dba617; border-radius: 6px;">
						<p style="margin: 0 0 6px; font-weight: 600; color: #1d2327;">
							<span class="dashicons dashicons-warning" style="color: #dba617;"></span>
							<?php esc_html_e( 'Important', 'seopul' ); ?>
						</p>
						<p style="margin: 0; font-size: 13px; color: #646970;">
							<?php esc_html_e( 'This must match the value in your SEOPul domain settings.', 'seopul' ); ?>
							<br />
							<?php esc_html_e( 'Go to: Domains → Domains Registered Auto Guest Post → Prefix Path', 'seopul' ); ?>
						</p>
					</div>
				</td>
			</tr>
			<tr>
				<th scope="row">
					<label for="seopul-guestpost-list-page"><?php esc_html_e( 'Display Page (Optional)', 'seopul' ); ?></label>
				</th>
				<td>
					<?php
					wp_dropdown_pages(
						array(
							'id'               => 'seopul-guestpost-list-page',
							'name'             => SEOPUL_PLUGIN_OPTION_KEY . '[guestpost_list_page_id]',
							'selected'         => (int) $settings['guestpost_list_page_id'],
							'show_option_none' => __( '— Select a page —', 'seopul' ),
						)
					);
					?>
					<p class="description" style="margin-top: 8px;">
						<?php
						printf(

							esc_html__(
								'Select an existing WordPress page (or create a new one) where the guest posts should appear.',
								'seopul'
							),
						);
						?>
					</p>
					<div class="seopul-warning-box" style="margin-top: 12px; padding: 12px; background: #fffbe6; border-left: 3px solid #dba617; border-radius: 6px;">
						<p style="margin: 0 0 6px; font-weight: 600; color: #1d2327;">
							<span class="dashicons dashicons-warning" style="color: #dba617;"></span>
							<?php esc_html_e( 'Important', 'seopul' ); ?>
						</p>
						<p style="margin: 0; font-size: 13px; color: #646970;">
							<?php esc_html_e( 'Guest posts will NOT appear automatically. You must add the shortcode to the page content.', 'seopul' ); ?>
						</p>
					</div>
				</td>
			</tr>
		</table>

		<div class="seopul-permalink-info" style="margin-top: 16px; padding: 12px; background: #f0f6fc; border-left: 3px solid #ecc446; border-radius: 6px;">
			<p style="margin: 0 0 6px; font-weight: 600; color: #1d2327;">
				<span class="dashicons dashicons-info" style="color: #ecc446;"></span>
				<?php esc_html_e( 'About Permalinks', 'seopul' ); ?>
			</p>
			<p style="margin: 0; font-size: 13px; color: #646970;">
				<?php
				esc_html_e(
					'When you change the guest post prefix and save here, rewrite rules are refreshed automatically.',
					'seopul'
				);
				?>
				<br />
				<?php
				printf(

					esc_html__( 'If URLs still misbehave, try saving once under %s.', 'seopul' ),
					'<a href="' . esc_url( admin_url( 'options-permalink.php' ) ) . '">' . esc_html__( 'Settings → Permalinks', 'seopul' ) . '</a>'
				);
				?>
			</p>
		</div>

		<?php if ( '' === (string) get_option( 'permalink_structure' ) ) : ?>
			<div class="seopul-permalink-warning" style="margin-top: 12px; padding: 12px; background: #ffebeb; border-left: 3px solid #d63638; border-radius: 6px;">
				<p style="margin: 0 0 6px; font-weight: 600; color: #1d2327;">
					<span class="dashicons dashicons-warning" style="color: #d63638;"></span>
					<?php esc_html_e( 'Plain Permalinks Detected', 'seopul' ); ?>
				</p>
				<p style="margin: 0; font-size: 13px; color: #646970;">
					<?php
					echo esc_html__( 'Plain permalinks are enabled. Prefix-based detail URLs may not work.', 'seopul' );
					echo '<br />';
					printf(

						esc_html__( 'Use query fallback: ?snw_slug=<post-slug>, or switch to a non-Plain permalink structure in %s.', 'seopul' ),
						'<a href="' . esc_url( admin_url( 'options-permalink.php' ) ) . '">' . esc_html__( 'Settings → Permalinks', 'seopul' ) . '</a>'
					);
					?>
				</p>
			</div>
		<?php endif; ?>

	<?php Seopul_Admin_View::collapsible_section_end(); ?>

	<p class="submit">
		<button type="submit" class="button button-primary">
			<?php esc_html_e( 'Save Settings', 'seopul' ); ?>
		</button>
	</p>

	<?php
	$seopul_gp_list_page_id = isset( $settings['guestpost_list_page_id'] ) ? (int) $settings['guestpost_list_page_id'] : 0;
	$seopul_gp_edit_url     = '';
	$seopul_gp_view_url     = '';
	if ( $seopul_gp_list_page_id > 0 ) {
		$seopul_gp_edit_raw = get_edit_post_link( $seopul_gp_list_page_id, 'raw' );
		$seopul_gp_edit_url = $seopul_gp_edit_raw ? $seopul_gp_edit_raw : '';
		$seopul_gp_permalink = get_permalink( $seopul_gp_list_page_id );
		$seopul_gp_view_url  = $seopul_gp_permalink ? $seopul_gp_permalink : '';
	}
	$seopul_gp_edit_ready = ( $seopul_gp_list_page_id > 0 && $seopul_gp_edit_url !== '' );
	$seopul_gp_view_ready = ( $seopul_gp_list_page_id > 0 && $seopul_gp_view_url !== '' );
	?>
	<div class="seopul-next-steps-banner" id="seopul-next-steps-banner-guestpost" hidden>
		<button type="button" class="seopul-next-steps-dismiss" aria-label="<?php esc_attr_e( 'Dismiss', 'seopul' ); ?>">
			<span class="dashicons dashicons-no-alt" aria-hidden="true"></span>
			<span class="screen-reader-text"><?php esc_html_e( 'Dismiss', 'seopul' ); ?></span>
		</button>
		<nav class="seopul-next-steps seopul-guestpost-next-steps" aria-label="<?php esc_attr_e( 'Suggested next steps', 'seopul' ); ?>">
			<h3 class="seopul-next-steps-heading"><?php esc_html_e( 'Next step:', 'seopul' ); ?></h3>
			<p class="seopul-next-steps-lead description"><?php esc_html_e( 'Add the shortcode to your selected page to display guest posts.', 'seopul' ); ?></p>
			<div class="seopul-guestpost-next-steps-actions">
				<button
					type="button"
					class="button seopul-copy-shortcode"
					data-shortcode="<?php echo esc_attr( '[seopul_guestpost_list]' ); ?>"
					data-copied-label="<?php echo esc_attr__( 'Copied!', 'seopul' ); ?>"
					title="<?php echo esc_attr__( 'Copy the shortcode to paste into your page', 'seopul' ); ?>"
				>
					<?php echo esc_html__( 'Copy Shortcode', 'seopul' ); ?>
				</button>
				<a
					id="seopul-gp-edit-page"
					class="button<?php echo $seopul_gp_edit_ready ? '' : ' disabled'; ?>"
					href="<?php echo $seopul_gp_edit_ready ? esc_url( $seopul_gp_edit_url ) : '#'; ?>"
					<?php echo $seopul_gp_edit_ready ? '' : ' aria-disabled="true" tabindex="-1"'; ?>
					title="<?php echo esc_attr__( 'Open this page in the WordPress editor', 'seopul' ); ?>"
				>
					<?php echo esc_html__( 'Edit Page', 'seopul' ); ?>
				</a>
				<a
					id="seopul-gp-view-page"
					class="button<?php echo $seopul_gp_view_ready ? '' : ' disabled'; ?>"
					href="<?php echo $seopul_gp_view_ready ? esc_url( $seopul_gp_view_url ) : '#'; ?>"
					<?php echo $seopul_gp_view_ready ? ' target="_blank" rel="noopener noreferrer"' : ' aria-disabled="true" tabindex="-1"'; ?>
					title="<?php echo esc_attr__( 'View this page on your website', 'seopul' ); ?>"
				>
					<?php echo esc_html__( 'View Page', 'seopul' ); ?>
					<?php if ( $seopul_gp_view_ready ) : ?>
						<span class="screen-reader-text"><?php esc_html_e( '(opens in a new tab)', 'seopul' ); ?></span>
					<?php endif; ?>
				</a>
			</div>
		</nav>
	</div>

	<?php
	Seopul_Admin_View::collapsible_section_start(
		__( 'Display Guest Posts on a Page', 'seopul' ),
		array(
			'dashicon'    => 'dashicons-admin-page',
			'id'          => 'guestpost-display',
			'expanded'    => false,
			'extra_class' => 'seopul-settings-group--guest-posts-shortcode-help seopul-gp-display-page',
		)
	);
	?>

		<div class="seopul-shortcode-showcase" style="display: flex; flex-direction: column; gap: 16px;">
			<div class="seopul-shortcode-main" style="padding: 16px; background: linear-gradient(135deg, #f0f6fc 0%, #e7f3ff 100%); border-radius: 8px; border-left: 3px solid #ecc446;">
				<h3 class="seopul-gp-display-subheading" style="margin: 0 0 12px; font-size: 16px; font-weight: 600; color: #1d2327;">
					<?php esc_html_e( 'Guest Posts Shortcode', 'seopul' ); ?>
				</h3>
				<div class="seopul-gp-shortcode-row">
					<code class="seopul-shortcode-value" style="font-size: 14px; padding: 10px 16px;">[seopul_guestpost_list]</code>
					<button
						type="button"
						class="button button-small seopul-copy-shortcode"
						data-shortcode="<?php echo esc_attr( '[seopul_guestpost_list]' ); ?>"
						data-copied-label="<?php echo esc_attr__( 'Copied!', 'seopul' ); ?>"
					>
						<?php echo esc_html__( 'Copy', 'seopul' ); ?>
					</button>
				</div>
			</div>

			<div class="seopul-shortcode-description">
				<p class="description seopul-desc-with-dashicon seopul-gp-shortcode-info">
					<span class="dashicons dashicons-info" aria-hidden="true"></span>
					<span><?php esc_html_e( 'A shortcode tells WordPress where to display your guest posts. Copy and paste it into your page content.', 'seopul' ); ?></span>
				</p>
			</div>

			<div class="seopul-shortcode-instructions">
				<h4 class="seopul-gp-how-heading"><?php esc_html_e( 'How to add the shortcode:', 'seopul' ); ?></h4>
				<ol class="seopul-gp-how-steps" style="margin: 8px 0 12px; padding-left: 24px;">
					<li><?php esc_html_e( 'In WordPress admin, go to Pages → All Pages', 'seopul' ); ?></li>
					<li><?php esc_html_e( 'Open your selected page (e.g. "Link in Bio")', 'seopul' ); ?></li>
					<li><?php esc_html_e( 'Click Edit', 'seopul' ); ?></li>
					<li><?php esc_html_e( 'Add a block → Choose "Shortcode" block (or Elementor shortcode widget)', 'seopul' ); ?></li>
					<li>
						<?php esc_html_e( 'Paste:', 'seopul' ); ?>
						<code class="seopul-shortcode-value seopul-gp-how-steps-code" style="font-size: 13px;">[seopul_guestpost_list]</code>
					</li>
					<li><?php esc_html_e( 'Click Update', 'seopul' ); ?></li>
				</ol>
			</div>

			<div class="seopul-gp-customize-section">
				<h4 class="seopul-gp-customize-heading"><?php esc_html_e( 'Customize Display (Optional)', 'seopul' ); ?></h4>
				<p class="description"><?php esc_html_e( 'You can customize the display using these attributes:', 'seopul' ); ?></p>

				<div class="seopul-shortcode-list seopul-gp-advanced-panel" style="margin-top: 12px;">
					<ul class="seopul-gp-advanced-attrs" style="margin: 8px 0 12px; padding-left: 24px; list-style: disc;">
						<li><code>layout</code> = <?php esc_html_e( '"grid" or "list" (default: grid)', 'seopul' ); ?></li>
						<li><code>columns</code> = <?php esc_html_e( '1-6 (default: 3)', 'seopul' ); ?></li>
						<li><code>show_image</code> = <?php esc_html_e( '0 or 1 (default: 1)', 'seopul' ); ?></li>
						<li><code>show_excerpt</code> = <?php esc_html_e( '0 or 1 (default: 1)', 'seopul' ); ?></li>
						<li><code>domain_key</code> = <?php esc_html_e( 'Optional. Show posts from a specific domain key', 'seopul' ); ?></li>
					</ul>
					<p class="description seopul-gp-advanced-example">
						<?php esc_html_e( 'Example:', 'seopul' ); ?>
						<code class="seopul-shortcode-value" style="font-size: 13px;">[seopul_guestpost_list layout="list" domain_key="key123"]</code>
					</p>
				</div>
			</div>
		</div>
	<?php Seopul_Admin_View::collapsible_section_end(); ?>

	<?php
	Seopul_Admin_View::collapsible_section_start(
		__( 'Troubleshooting', 'seopul' ),
		array(
			'dashicon'    => 'dashicons-admin-tools',
			'id'          => 'guestpost-troubleshooting',
			'expanded'    => false,
			'extra_class' => 'seopul-settings-group--troubleshooting seopul-settings-group--guestpost-troubleshooting',
		)
	);
	?>
		<div class="seopul-shortcode-help seopul-troubleshooting-help">
			<h4><?php esc_html_e( 'Guest post URLs return 404 error', 'seopul' ); ?></h4>
			<p><?php esc_html_e( 'Try refreshing your WordPress permalinks:', 'seopul' ); ?></p>
			<ul>
				<li>
					<?php
					printf(
						wp_kses(

							__( 'Go to %s', 'seopul' ),
							array(
								'a' => array(
									'href' => true,
								),
							)
						),
						'<a href="' . esc_url( admin_url( 'options-permalink.php' ) ) . '">' . esc_html__( 'Settings → Permalinks', 'seopul' ) . '</a>'
					);
					?>
				</li>
				<li><?php esc_html_e( 'Click Save Changes', 'seopul' ); ?></li>
				<li><?php esc_html_e( 'No changes are needed', 'seopul' ); ?></li>
			</ul>

			<h4><?php esc_html_e( 'Page shows empty', 'seopul' ); ?></h4>
			<ul>
				<li><?php esc_html_e( 'Make sure you have selected a page for the guest post list', 'seopul' ); ?></li>
				<li><?php esc_html_e( 'Verify the shortcode is added correctly', 'seopul' ); ?></li>
				<li><?php esc_html_e( 'Clear cache if you are using a caching plugin', 'seopul' ); ?></li>
			</ul>

			<h4><?php esc_html_e( 'Guest posts are duplicated or not displayed correctly', 'seopul' ); ?></h4>
			<p><?php esc_html_e( 'This may happen if Auto Guest Post is already integrated manually (e.g. via Nginx/Apache or custom routing) and the plugin is also enabled.', 'seopul' ); ?></p>
			<p><?php esc_html_e( 'Please disable one method and use only a single integration.', 'seopul' ); ?></p>

			<div class="seopul-troubleshooting-cta">
				<h4><?php esc_html_e( 'Still not working?', 'seopul' ); ?></h4>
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
