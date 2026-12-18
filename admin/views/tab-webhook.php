<?php

defined( 'ABSPATH' ) || exit;

?>
<div id="seopul-tab-webhook" class="seopul-tab-panel" role="tabpanel">
	<?php
	Seopul_Admin_View::collapsible_section_start(
		__( 'Webhook Setup', 'seopul' ),
		array(
			'emoji'       => '🔗',
			'id'          => 'webhook-setup',
			'expanded'    => true,
			'extra_class' => 'seopul-settings-group--webhook-setup',
		)
	);
	?>
		<div class="seopul-webhook-intro" style="display: flex; flex-direction: column; gap: 16px;">
			<div class="seopul-webhook-status" style="padding: 12px; background: <?php echo ! empty( Seopul_Webhook::get_token() ) ? '#e7f7ed' : '#fffbe6'; ?>; border-radius: 8px; border-left: 3px solid <?php echo ! empty( Seopul_Webhook::get_token() ) ? '#00a32a' : '#dba617'; ?>;">
				<p style="margin: 0; font-weight: 600; color: #1d2327; display: flex; align-items: center; gap: 8px;">
					<span class="dashicons <?php echo ! empty( Seopul_Webhook::get_token() ) ? 'dashicons-yes-alt' : 'dashicons-warning'; ?>" style="color: <?php echo ! empty( Seopul_Webhook::get_token() ) ? '#00a32a' : '#dba617'; ?>;"></span>
					<?php
					if ( ! empty( Seopul_Webhook::get_token() ) ) {
						esc_html_e( 'Webhook is configured and active', 'seopul' );
					} else {
						esc_html_e( 'Webhook is not configured yet', 'seopul' );
					}
					?>
				</p>
			</div>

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

			<p class="description">
				<?php
					echo wp_kses(
						sprintf(

							__( 'Please connect your domain in %s before setting up webhook.', 'seopul' ),
							'<a href="#seopul-tab-general" class="seopul-next-step-tab">' . esc_html__( 'General Settings', 'seopul' ) . '</a>'
						),
						array(
							'a' => array(
								'href'  => true,
								'class' => true,
							),
						)
					);
				?>
			</p>
		</div>

		<div class="seopul-webhook-setup-steps">
			<div class="seopul-webhook-setup-step" style="margin-bottom: 20px;">
				<div style="display: flex; align-items: center; gap: 12px; margin-bottom: 12px;">
					<span class="seopul-step-number" style="display: inline-flex; align-items: center; justify-content: center; min-width: 28px; height: 28px; padding: 0 8px; background: linear-gradient(135deg, #ecc446 0%, #ffa101 100%); color: #ffffff; border-radius: 8px; font-size: 13px; font-weight: 600;">1</span>
					<p style="margin: 0; font-size: 15px; font-weight: 600; color: #1d2327;">
						<?php esc_html_e( 'Copy Endpoint URL', 'seopul' ); ?>
					</p>
				</div>
				<span class="seopul-webhook-field">
					<input type="text" id="seopul-webhook-url" class="regular-text code" value="<?php echo esc_attr( Seopul_Webhook::get_url() ); ?>" readonly style="font-size: 13px;" />
					<button type="button" class="button button-small seopul-copy-webhook-url" data-target="seopul-webhook-url">
						<?php echo esc_html__( 'Copy', 'seopul' ); ?>
					</button>
				</span>
				<p class="description" style="margin-top: 8px;">
					<?php
					echo wp_kses(
						sprintf(

							__( 'Both %1$s and the unified prefix route %2$s (when Auto Guest Post prefix is configured) are supported.', 'seopul' ),
							'<code>/wp-json/seopul/v1/webhook</code>',
							'<code>{prefix}/_seopul/webhook</code>'
						),
						array( 'code' => array() )
					);
					?>
				</p>
			</div>

			<div class="seopul-webhook-setup-step" style="margin-bottom: 20px;">
				<div style="display: flex; align-items: center; gap: 12px; margin-bottom: 12px;">
					<span class="seopul-step-number" style="display: inline-flex; align-items: center; justify-content: center; min-width: 28px; height: 28px; padding: 0 8px; background: linear-gradient(135deg, #ecc446 0%, #ffa101 100%); color: #ffffff; border-radius: 8px; font-size: 13px; font-weight: 600;">2</span>
					<p style="margin: 0; font-size: 15px; font-weight: 600; color: #1d2327;">
						<?php esc_html_e( 'Go to SEOPul Dashboard', 'seopul' ); ?>
					</p>
				</div>
				<div style="padding: 12px; background: #f6f7f7; border-radius: 8px;">
					<p class="description" style="margin: 0;">
						<?php esc_html_e( 'Navigate to:', 'seopul' ); ?>
						<strong style="color: #1d2327;">SEOPul → Domain Detail → Webhook section</strong>
					</p>
					<p class="description" style="margin: 6px 0 0;">
						<?php esc_html_e( 'Paste the Endpoint URL there.', 'seopul' ); ?>
					</p>
				</div>
			</div>

			<div class="seopul-webhook-setup-step" style="margin-bottom: 20px;">
				<div style="display: flex; align-items: center; gap: 12px; margin-bottom: 12px;">
					<span class="seopul-step-number" style="display: inline-flex; align-items: center; justify-content: center; min-width: 28px; height: 28px; padding: 0 8px; background: linear-gradient(135deg, #ecc446 0%, #ffa101 100%); color: #ffffff; border-radius: 8px; font-size: 13px; font-weight: 600;">3</span>
					<p style="margin: 0; font-size: 15px; font-weight: 600; color: #1d2327;">
						<?php esc_html_e( 'Copy Webhook Token (X-Token)', 'seopul' ); ?>
					</p>
				</div>
				<p class="description" style="margin-bottom: 8px;">
					<?php esc_html_e( 'Copy the X-Token from SEOPul and paste it below:', 'seopul' ); ?>
				</p>
				<p>
					<input
						type="password"
						id="seopul-webhook-secret"
						name="<?php echo esc_attr( SEOPUL_PLUGIN_OPTION_KEY ); ?>[webhook_secret]"
						class="regular-text code"
						value="<?php echo esc_attr( Seopul_Webhook::get_token() ); ?>"
						placeholder="<?php esc_attr_e( 'Paste the X-Token from SEOPul', 'seopul' ); ?>"
						autocomplete="new-password"
						style="font-size: 13px;"
					/>
				</p>
				<div class="seopul-security-notice" style="margin-top: 12px; padding: 12px; background: #fffbe6; border-left: 3px solid #dba617; border-radius: 6px;">
					<p style="margin: 0; font-size: 13px; color: #646970;">
						<span class="dashicons dashicons-lock" style="color: #dba617;"></span>
						<?php esc_html_e( 'Keep your webhook token secure. Do not share it publicly.', 'seopul' ); ?>
					</p>
				</div>
			</div>

			<div class="seopul-webhook-setup-step">
				<div style="display: flex; align-items: center; gap: 12px; margin-bottom: 12px;">
					<span class="seopul-step-number" style="display: inline-flex; align-items: center; justify-content: center; min-width: 28px; height: 28px; padding: 0 8px; background: linear-gradient(135deg, #ecc446 0%, #ffa101 100%); color: #ffffff; border-radius: 8px; font-size: 13px; font-weight: 600;">4</span>
					<p style="margin: 0; font-size: 15px; font-weight: 600; color: #1d2327;">
						<?php esc_html_e( 'Save Settings', 'seopul' ); ?>
					</p>
				</div>
				<div style="padding: 12px; background: linear-gradient(135deg, #e7f7ed 0%, #d4efdf 100%); border-radius: 8px; border-left: 3px solid #00a32a;">
					<p style="margin: 0; font-size: 13px; color: #1d2327;">
						<span class="dashicons dashicons-saved" style="color: #00a32a;"></span>
						<?php esc_html_e( 'Click "Save Settings" button at the bottom of this page to store your webhook token.', 'seopul' ); ?>
					</p>
				</div>
			</div>
		</div>
	<?php Seopul_Admin_View::collapsible_section_end(); ?>

	<?php
	Seopul_Admin_View::collapsible_section_start(
		__( 'Webhook Callbacks (Advanced)', 'seopul' ),
		array(
			'dashicon'    => 'dashicons-editor-code',
			'id'          => 'webhook-callbacks',
			'expanded'    => false,
			'extra_class' => 'seopul-settings-group--webhook-callbacks',
		)
	);
	?>
		<div class="seopul-webhook-callbacks-intro" style="padding: 12px; background: #f6f7f7; border-radius: 8px; margin-bottom: 16px;">
			<p style="margin: 0 0 6px; font-weight: 600; color: #1d2327;">
				<span class="dashicons dashicons-info" style="color: #ecc446;"></span>
				<?php esc_html_e( 'Optional: Run custom WordPress action hooks when webhooks are received.', 'seopul' ); ?>
			</p>
			<p style="margin: 0; font-size: 13px; color: #646970;">
				<?php esc_html_e( 'Hook names must start with', 'seopul' ); ?> <code>seopul_custom_</code>
				<?php esc_html_e( 'followed by up to 80 lowercase letters, digits, or underscores.', 'seopul' ); ?>
			</p>
		</div>

		<table class="form-table" role="presentation">
			<tr>
				<th scope="row"><?php esc_html_e( 'Guest Post Callback', 'seopul' ); ?></th>
				<td>
					<input
						type="text"
						id="seopul-webhook-gp-callback"
						name="<?php echo esc_attr( SEOPUL_PLUGIN_OPTION_KEY ); ?>[webhook_gp_callback]"
						class="regular-text code"
						value="<?php echo esc_attr( isset( $settings['webhook_gp_callback'] ) ? $settings['webhook_gp_callback'] : '' ); ?>"
						placeholder="<?php esc_attr_e( 'e.g. seopul_custom_my_gp_handler', 'seopul' ); ?>"
						aria-errormessage="seopul-webhook-gp-callback-error"
					/>
					<span
						id="seopul-webhook-gp-callback-error"
						class="seopul-field-error"
						role="alert"
						aria-live="polite"
						hidden
					></span>
					<p class="description" style="margin-top: 8px;">
						<?php esc_html_e( 'Must start with', 'seopul' ); ?> <code>seopul_custom_</code>.
					</p>
				</td>
			</tr>
			<tr>
				<th scope="row"><?php esc_html_e( 'Textlink Callback', 'seopul' ); ?></th>
				<td>
					<input
						type="text"
						id="seopul-webhook-textlink-callback"
						name="<?php echo esc_attr( SEOPUL_PLUGIN_OPTION_KEY ); ?>[webhook_textlink_callback]"
						class="regular-text code"
						value="<?php echo esc_attr( isset( $settings['webhook_textlink_callback'] ) ? $settings['webhook_textlink_callback'] : '' ); ?>"
						placeholder="<?php esc_attr_e( 'e.g. seopul_custom_my_textlink_handler', 'seopul' ); ?>"
						aria-errormessage="seopul-webhook-textlink-callback-error"
					/>
					<span
						id="seopul-webhook-textlink-callback-error"
						class="seopul-field-error"
						role="alert"
						aria-live="polite"
						hidden
					></span>
					<p class="description" style="margin-top: 8px;">
						<?php esc_html_e( 'Must start with', 'seopul' ); ?> <code>seopul_custom_</code>.
					</p>
				</td>
			</tr>
		</table>

		<details class="seopul-webhook-callback-guide">
			<summary class="button button-secondary seopul-webhook-callback-guide__summary">
				<span class="seopul-webhook-callback-guide__label seopul-webhook-callback-guide__label--closed"><?php esc_html_e( 'Show callback guide', 'seopul' ); ?></span>
				<span class="seopul-webhook-callback-guide__label seopul-webhook-callback-guide__label--open"><?php esc_html_e( 'Hide callback guide', 'seopul' ); ?></span>
			</summary>
			<div class="seopul-shortcode-list seopul-webhook-callback-guide__body">
				<div class="seopul-shortcode-help">
					<h4><?php esc_html_e( 'How to register your callback', 'seopul' ); ?></h4>
					<p class="description">
						<?php esc_html_e( 'These fields run WordPress action hooks when a webhook is received. Your code should be registered in your theme or a custom plugin via add_action().', 'seopul' ); ?>
					</p>

					<div class="seopul-callback-steps" style="display: flex; flex-direction: column; gap: 16px;">
						<div>
							<p><strong><?php esc_html_e( 'Step 1: Choose a hook name', 'seopul' ); ?></strong></p>
							<p class="description">
								<?php esc_html_e( 'Hook names must start with', 'seopul' ); ?> <code>seopul_custom_</code> <?php esc_html_e( 'followed by up to 80 lowercase letters, digits, or underscores.', 'seopul' ); ?>
							</p>
							<ul>
								<li><?php esc_html_e( 'Example for GP: ', 'seopul' ); ?> <code>seopul_custom_my_gp_handler</code></li>
								<li><?php esc_html_e( 'Example for textlink: ', 'seopul' ); ?> <code>seopul_custom_my_textlink_handler</code></li>
							</ul>
						</div>

						<div>
							<p><strong><?php esc_html_e( 'Step 2: Paste the hook name into the fields above', 'seopul' ); ?></strong></p>
							<p class="description">
								<?php esc_html_e( 'Save settings after updating the hook names.', 'seopul' ); ?>
							</p>
						</div>

						<div>
							<p><strong><?php esc_html_e( 'Step 3: Register your handler with add_action()', 'seopul' ); ?></strong></p>
							<p class="description">
								<?php esc_html_e( 'Add this code in your theme functions.php or a snippet plugin:', 'seopul' ); ?>
							</p>
							<pre class="seopul-code-pre"><code class="seopul-shortcode-value"><?php echo esc_html( "add_action('seopul_custom_my_gp_handler', function (\$payload) {\n    // Example: react to a specific action\n    if ((\$payload['action'] ?? '') === 'cancelled') {\n        // Do something...\n    }\n});" ); ?></code></pre>
							<pre class="seopul-code-pre"><code class="seopul-shortcode-value"><?php echo esc_html( "add_action('seopul_custom_my_textlink_handler', function (\$payload) {\n    // Example: clear a custom cache...\n});" ); ?></code></pre>
						</div>
					</div>

					<div class="seopul-callback-payload">
						<p><strong><?php esc_html_e( 'Payload fields', 'seopul' ); ?></strong></p>
						<ul>
							<li><code><?php echo esc_html( 'domain' ); ?></code> — <?php esc_html_e( 'Your domain name', 'seopul' ); ?></li>
							<li><code><?php echo esc_html( 'type' ); ?></code> — <?php esc_html_e( 'gp, textlink, or testing', 'seopul' ); ?></li>
							<li><code><?php echo esc_html( 'action' ); ?></code> — <?php esc_html_e( 'create, update, delete, renew, expire, schedule, testing, cancelled, rejected, end_time, start_time, rejected_gp_content', 'seopul' ); ?></li>
							<li><code><?php echo esc_html( 'order_number' ); ?></code> — <?php esc_html_e( 'SEOPul order number', 'seopul' ); ?></li>
							<li><code><?php echo esc_html( 'target_url' ); ?></code> — <?php esc_html_e( 'The target URL of the textlink or guest post', 'seopul' ); ?></li>
							<li><code><?php echo esc_html( 'timestamp' ); ?></code> — <?php esc_html_e( 'The timestamp of the webhook event', 'seopul' ); ?></li>
						</ul>
					</div>
				</div>
			</div>
		</details>
	<?php Seopul_Admin_View::collapsible_section_end(); ?>

	<?php
	Seopul_Admin_View::collapsible_section_start(
		__( 'Webhook Activity Log', 'seopul' ),
		array(
			'dashicon'    => 'dashicons-clipboard',
			'id'          => 'webhook-activity-log',
			'expanded'    => false,
			'extra_class' => 'seopul-settings-group--webhook-activity-log',
		)
	);
	?>
		<div class="seopul-webhook-log-info" style="padding: 12px; background: #f6f7f7; border-radius: 8px; margin-bottom: 16px;">
			<p style="margin: 0; font-size: 13px; color: #646970;">
				<span class="dashicons dashicons-info" style="color: #ecc446;"></span>
				<?php esc_html_e( 'After setup, incoming webhook requests will appear here.', 'seopul' ); ?>
			</p>
		</div>

		<table class="form-table" role="presentation">
			<tr>
				<th scope="row"><?php esc_html_e( 'Webhook Log', 'seopul' ); ?></th>
				<td>
					<?php if ( $has_webhook_log ) : ?>
						<div style="display: flex; flex-wrap: wrap; gap: 12px; align-items: center;">
							<a href="<?php echo esc_url( $webhook_log_download_url ); ?>" class="button">
								<span class="dashicons dashicons-download" style="margin-right: 6px;"></span>
								<?php esc_html_e( 'Download Log', 'seopul' ); ?>
							</a>
						</div>
						<p class="description" style="margin-top: 8px;">
							<?php esc_html_e( 'Download the latest webhook payloads for troubleshooting or send to support.', 'seopul' ); ?>
						</p>
					<?php else : ?>
						<div class="seopul-empty-state" style="padding: 16px; text-align: center; background: #f6f7f7; border-radius: 8px;">
							<span class="dashicons dashicons-migrate" style="font-size: 32px; color: #dcdcde; display: block; margin-bottom: 8px;"></span>
							<p class="description" style="margin: 0;">
								<?php esc_html_e( 'No webhook requests received yet.', 'seopul' ); ?>
							</p>
						</div>
					<?php endif; ?>
				</td>
			</tr>
		</table>
	<?php Seopul_Admin_View::collapsible_section_end(); ?>

	<p class="submit">
		<button type="submit" class="button button-primary">
			<?php esc_html_e( 'Save Settings', 'seopul' ); ?>
		</button>
	</p>

	<?php
	Seopul_Admin_View::collapsible_section_start(
		__( 'Troubleshooting', 'seopul' ),
		array(
			'dashicon'    => 'dashicons-admin-tools',
			'id'          => 'webhook-troubleshooting',
			'expanded'    => false,
			'extra_class' => 'seopul-settings-group--troubleshooting seopul-settings-group--webhook-troubleshooting',
		)
	);
	?>
		<div class="seopul-shortcode-help seopul-troubleshooting-help">
			<h4><?php esc_html_e( 'No webhook requests received', 'seopul' ); ?></h4>
			<p><?php esc_html_e( 'Make sure:', 'seopul' ); ?></p>
			<ul>
				<li><?php esc_html_e( 'Endpoint URL is correctly set in SEOPul', 'seopul' ); ?></li>
				<li><?php esc_html_e( 'Your website is publicly accessible (not localhost)', 'seopul' ); ?></li>
				<li><?php esc_html_e( 'Domain key is connected', 'seopul' ); ?></li>
			</ul>

			<h4><?php esc_html_e( 'Test webhook failed', 'seopul' ); ?></h4>
			<p><?php esc_html_e( 'Check:', 'seopul' ); ?></p>
			<ul>
				<li><?php esc_html_e( 'Webhook token is correct', 'seopul' ); ?></li>
				<li><?php esc_html_e( 'Token matches the one in SEOPul', 'seopul' ); ?></li>
				<li><?php esc_html_e( 'No extra spaces or invalid characters', 'seopul' ); ?></li>
			</ul>

			<h4><?php esc_html_e( 'Requests received but not working correctly', 'seopul' ); ?></h4>
			<ul>
				<li><?php esc_html_e( 'Check your webhook logs for errors', 'seopul' ); ?></li>
				<li><?php esc_html_e( 'Try clearing cache or resending the request', 'seopul' ); ?></li>
			</ul>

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
