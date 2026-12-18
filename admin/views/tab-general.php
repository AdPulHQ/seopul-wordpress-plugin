<?php

defined( 'ABSPATH' ) || exit;

?>
<div id="seopul-tab-general" class="seopul-tab-panel" role="tabpanel">

	<?php
	Seopul_Admin_View::collapsible_section_start(
		__( 'Domain Connection', 'seopul' ),
		array(
			'dashicon'    => 'dashicons-admin-network',
			'id'          => 'general-domain',
			'expanded'    => true,
			'extra_class' => 'seopul-settings-group--general seopul-settings-group--domain',
		)
	);
	?>
		<table class="form-table" role="presentation">
			<tr>
				<th scope="row">
					<label for="seopul_domain_key"><?php esc_html_e( 'Domain Key', 'seopul' ); ?></label>
				</th>
				<td>
					<div class="seopul-domain-key-wrapper" style="display: flex; flex-direction: column; gap: 12px;">
						<?php
						$seopul_keys = Seopul_Settings::get_domain_keys();
						if ( empty( $seopul_keys ) ) {
							$seopul_keys = array( '' );
						}
						?>
						<div id="seopul-domain-key-list" class="seopul-domain-key-list" style="display: flex; flex-direction: column; gap: 8px;">
							<?php foreach ( $seopul_keys as $seopul_i => $seopul_key ) : ?>
								<span class="seopul-domain-key-field seopul-domain-key-row">
									<input type="text" <?php echo 0 === $seopul_i ? 'id="seopul_domain_key"' : ''; ?> name="<?php echo esc_attr( SEOPUL_PLUGIN_OPTION_KEY ); ?>[domain_keys][]" value="<?php echo esc_attr( $seopul_key ); ?>" class="regular-text seopul-domain-key-input" placeholder="<?php esc_attr_e( 'Your domain key', 'seopul' ); ?>" />
									<span class="seopul-domain-key-status" aria-live="polite" title="<?php esc_attr_e( 'Validation status', 'seopul' ); ?>"></span>
									<button type="button" class="button-link seopul-domain-key-remove" aria-label="<?php esc_attr_e( 'Remove domain key', 'seopul' ); ?>"<?php echo count( $seopul_keys ) < 2 ? ' hidden' : ''; ?>>
										<span class="dashicons dashicons-trash" aria-hidden="true"></span>
									</button>
								</span>
							<?php endforeach; ?>
						</div>
						<div>
							<button type="button" class="button" id="seopul-add-domain-key">
								<span class="dashicons dashicons-plus-alt2" style="margin-top: 4px;" aria-hidden="true"></span>
								<?php esc_html_e( 'Add Domain Key', 'seopul' ); ?>
							</button>
						</div>
						<div class="seopul-domain-key-help" style="display: flex; flex-direction: column; gap: 8px;">
							<p class="description" style="margin: 0;">
								<?php esc_html_e( 'Enter the domain key provided by SEOPul. If this domain is shared among multiple publishers, click "Add Domain Key" to add each publisher\'s key.', 'seopul' ); ?>
							</p>
							<div class="seopul-info-box" style="padding: 12px; background: linear-gradient(135deg, #f0f6fc 0%, #e7f3ff 100%); border-left: 3px solid #ecc446; border-radius: 6px;">
								<p style="margin: 0 0 6px; font-weight: 600; color: #1d2327;">
									<?php esc_html_e( 'How to get your domain key:', 'seopul' ); ?>
								</p>
								<ol style="margin: 0; padding-left: 20px; color: #50575e;">
									<li><?php esc_html_e( 'Log in to your SEOPul dashboard', 'seopul' ); ?></li>
									<li><?php esc_html_e( 'Navigate to Domain Detail screen', 'seopul' ); ?></li>
									<li><?php esc_html_e( 'Find the Domain Integration Guide section', 'seopul' ); ?></li>
									<li><?php esc_html_e( 'Copy your domain key from there', 'seopul' ); ?></li>
								</ol>
							</div>
						</div>
					</div>
				</td>
			</tr>
		</table>
	<?php Seopul_Admin_View::collapsible_section_end(); ?>

	<?php
	Seopul_Admin_View::collapsible_section_start(
		__( 'Textlink Cache Settings', 'seopul' ),
		array(
			'dashicon'    => 'dashicons-performance',
			'id'          => 'general-textlink-cache',
			'expanded'    => true,
			'extra_class' => 'seopul-settings-group--textlink-cache',
		)
	);
	?>
		<table class="form-table" role="presentation">
			<tr>
				<th scope="row"><?php esc_html_e( 'Cache Duration', 'seopul' ); ?></th>
				<td>
					<?php
					$current_ttl_code = isset( $settings['cache_ttl'] ) ? $settings['cache_ttl'] : '15m';
					?>
					<select name="<?php echo esc_attr( SEOPUL_PLUGIN_OPTION_KEY ); ?>[cache_ttl]">
						<option value="5m" <?php selected( $current_ttl_code, '5m' ); ?>><?php esc_html_e( '5 minutes', 'seopul' ); ?></option>
						<option value="15m" <?php selected( $current_ttl_code, '15m' ); ?>><?php esc_html_e( '15 minutes (recommended)', 'seopul' ); ?></option>
						<option value="30m" <?php selected( $current_ttl_code, '30m' ); ?>><?php esc_html_e( '30 minutes', 'seopul' ); ?></option>
						<option value="1h" <?php selected( $current_ttl_code, '1h' ); ?>><?php esc_html_e( '1 hour', 'seopul' ); ?></option>
					</select>
					<p class="description" style="margin-top: 8px;">
						<?php esc_html_e( 'How long to cache textlinks before fetching fresh data from the API.', 'seopul' ); ?>
					</p>
				</td>
			</tr>
			<tr class="seopul-form-row-valign-top seopul-plugin-disable-cache-row">
				<th scope="row" class="seopul-valign-top"><?php echo esc_html__( 'Always Fetch Fresh', 'seopul' ) . '<br>' . esc_html__( '(Disable Cache)', 'seopul' ); ?></th>
				<td class="seopul-valign-top">
					<div class="seopul-plugin-disable-cache-stack">
						<label class="seopul-plugin-disable-cache-label">
							<input type="checkbox" id="seopul_disable_cache" name="<?php echo esc_attr( SEOPUL_PLUGIN_OPTION_KEY ); ?>[disable_cache]" value="1" <?php checked( ! empty( $settings['disable_cache'] ) ); ?> />
							<span class="seopul-plugin-disable-cache-label-text"><?php esc_html_e( 'Disable caching for textlinks', 'seopul' ); ?></span>
						</label>
						<p id="seopul-plugin-disable-cache-warning" class="description seopul-plugin-disable-cache-warning"<?php echo empty( $settings['disable_cache'] ) ? ' hidden' : ''; ?>>
							<span class="dashicons dashicons-warning" style="color: #dba617; margin-right: 4px;"></span>
							<?php esc_html_e( 'May increase API usage and slow down page loading. Not recommended for production sites.', 'seopul' ); ?>
						</p>
					</div>
				</td>
			</tr>
			<tr>
				<th scope="row"></th>
				<td colspan="2">
					<div class="seopul-cache-actions" style="display: flex; align-items: center; gap: 12px;">
						<button type="button" class="button" id="seopul-clear-cache">
							<?php esc_html_e( 'Clear Cache', 'seopul' ); ?>
						</button>
						<span class="description"><?php esc_html_e( 'Immediately clear all cached textlink data.', 'seopul' ); ?></span>
					</div>
					<div class="seopul-cache-clear-feedback" aria-live="polite"></div>
				</td>
			</tr>
		</table>
	<?php Seopul_Admin_View::collapsible_section_end(); ?>

	<?php
	Seopul_Admin_View::collapsible_section_start(
		__( 'Guest Post Cache Settings', 'seopul' ),
		array(
			'dashicon'    => 'dashicons-welcome-write-blog',
			'id'          => 'general-guestpost-cache',
			'expanded'    => true,
			'extra_class' => 'seopul-settings-group--guestpost-cache',
		)
	);
	?>
		<table class="form-table" role="presentation">
			<tr>
				<th scope="row"><?php esc_html_e( 'Cache Duration', 'seopul' ); ?></th>
				<td>
					<?php
					$current_gp_ttl_code = isset( $settings['guestpost_cache_ttl'] ) ? $settings['guestpost_cache_ttl'] : '15m';
					?>
					<select name="<?php echo esc_attr( SEOPUL_PLUGIN_OPTION_KEY ); ?>[guestpost_cache_ttl]">
						<option value="5m" <?php selected( $current_gp_ttl_code, '5m' ); ?>><?php esc_html_e( '5 minutes', 'seopul' ); ?></option>
						<option value="15m" <?php selected( $current_gp_ttl_code, '15m' ); ?>><?php esc_html_e( '15 minutes (recommended)', 'seopul' ); ?></option>
						<option value="30m" <?php selected( $current_gp_ttl_code, '30m' ); ?>><?php esc_html_e( '30 minutes', 'seopul' ); ?></option>
						<option value="1h" <?php selected( $current_gp_ttl_code, '1h' ); ?>><?php esc_html_e( '1 hour', 'seopul' ); ?></option>
					</select>
					<p class="description" style="margin-top: 8px;">
						<?php esc_html_e( 'How long to cache guest posts before fetching fresh data from the API.', 'seopul' ); ?>
					</p>
				</td>
			</tr>
			<tr class="seopul-form-row-valign-top seopul-guestpost-disable-cache-row">
				<th scope="row" class="seopul-valign-top"><?php echo esc_html__( 'Always Fetch Fresh', 'seopul' ) . '<br>' . esc_html__( '(Disable Cache)', 'seopul' ); ?></th>
				<td class="seopul-valign-top">
					<div class="seopul-guestpost-disable-cache-stack">
						<label class="seopul-guestpost-disable-cache-label">
							<input type="checkbox" id="seopul_guestpost_disable_cache" name="<?php echo esc_attr( SEOPUL_PLUGIN_OPTION_KEY ); ?>[guestpost_disable_cache]" value="1" <?php checked( ! empty( $settings['guestpost_disable_cache'] ) ); ?> />
							<span class="seopul-guestpost-disable-cache-label-text"><?php esc_html_e( 'Disable caching for guest posts', 'seopul' ); ?></span>
						</label>
						<p id="seopul-guestpost-disable-cache-warning" class="description seopul-guestpost-disable-cache-warning"<?php echo empty( $settings['guestpost_disable_cache'] ) ? ' hidden' : ''; ?>>
							<span class="dashicons dashicons-warning" style="color: #dba617; margin-right: 4px;"></span>
							<?php esc_html_e( 'May increase API usage and slow down page loading. Not recommended for production sites.', 'seopul' ); ?>
						</p>
					</div>
				</td>
			</tr>
			<tr>
				<th scope="row"></th>
				<td colspan="2">
					<div class="seopul-cache-actions" style="display: flex; align-items: center; gap: 12px;">
						<button type="button" class="button" id="seopul-clear-guestpost-cache">
							<?php esc_html_e( 'Clear Cache', 'seopul' ); ?>
						</button>
						<span class="description"><?php esc_html_e( 'Immediately clear all cached guest post data.', 'seopul' ); ?></span>
					</div>
					<div class="seopul-cache-clear-feedback" aria-live="polite"></div>
				</td>
			</tr>
		</table>
	<?php Seopul_Admin_View::collapsible_section_end(); ?>

	<?php
	Seopul_Admin_View::collapsible_section_start(
		__( 'Debug & Logs (Advanced)', 'seopul' ),
		array(
			'dashicon'    => 'dashicons-admin-tools',
			'id'          => 'general-debug-logs',
			'expanded'    => false,
			'extra_class' => 'seopul-settings-group--debug-logs',
		)
	);
	?>
		<table class="form-table" role="presentation">
			<tr>
				<th scope="row"><?php esc_html_e( 'Debug Logs', 'seopul' ); ?></th>
				<td>
					<?php if ( $has_logs ) : ?>
						<div style="display: flex; flex-wrap: wrap; gap: 12px; align-items: center;">
							<a href="<?php echo esc_url( $download_url ); ?>" class="button">
								<span class="dashicons dashicons-download" style="margin-right: 6px;"></span>
								<?php esc_html_e( 'Download Logs', 'seopul' ); ?>
							</a>
							<button type="button" id="seopul-clear-logs" class="button">
								<?php esc_html_e( 'Clear Logs', 'seopul' ); ?>
							</button>
						</div>
						<p class="description" style="margin-top: 8px;">
							<?php esc_html_e( 'Download debug logs for troubleshooting or send them to support.', 'seopul' ); ?>
						</p>
					<?php else : ?>
						<p class="description">
							<span class="dashicons dashicons-info" style="color: #ecc446; margin-right: 4px;"></span>
							<?php esc_html_e( 'No debug logs recorded yet. Logs will appear here as you use the plugin.', 'seopul' ); ?>
						</p>
					<?php endif; ?>
				</td>
			</tr>
		</table>
	<?php Seopul_Admin_View::collapsible_section_end(); ?>

	<p class="submit">
		<button type="submit" class="button button-primary">
			<span class="dashicons dashicons-saved" style="margin-right: 6px;"></span>
			<?php esc_html_e( 'Save Settings', 'seopul' ); ?>
		</button>
	</p>

	<div class="seopul-next-steps-banner" id="seopul-next-steps-banner-general" hidden>
		<button type="button" class="seopul-next-steps-dismiss" aria-label="<?php esc_attr_e( 'Dismiss', 'seopul' ); ?>">
			<span class="dashicons dashicons-no-alt" aria-hidden="true"></span>
			<span class="screen-reader-text"><?php esc_html_e( 'Dismiss', 'seopul' ); ?></span>
		</button>
		<nav class="seopul-next-steps seopul-general-next-steps" aria-label="<?php esc_attr_e( 'Suggested next steps', 'seopul' ); ?>">
			<h3 class="seopul-next-steps-heading"><?php esc_html_e( 'Next step:', 'seopul' ); ?></h3>
			<p class="seopul-next-steps-lead description"><?php esc_html_e( 'After saving your settings above, continue with the setup:', 'seopul' ); ?></p>
			<div class="seopul-next-steps-actions">
				<a href="#seopul-tab-placement" class="button seopul-next-step-tab">
					<span class="dashicons dashicons-admin-links" style="margin-right: 6px;"></span>
					<?php esc_html_e( 'Configure Textlinks', 'seopul' ); ?>
				</a>
				<a href="#seopul-tab-auto-guestpost" class="button seopul-next-step-tab">
					<span class="dashicons dashicons-welcome-write-blog" style="margin-right: 6px;"></span>
					<?php esc_html_e( 'Configure Guest Posts', 'seopul' ); ?>
				</a>
				<a href="#seopul-tab-webhook" class="button seopul-next-step-tab">
					<span class="dashicons dashicons-rest-api" style="margin-right: 6px;"></span>
					<?php esc_html_e( 'Setup Webhook', 'seopul' ); ?>
				</a>
			</div>
		</nav>
	</div>
</div>
