<?php
/**
 * Callback form. Optional $args['model'] pre-selects the format of interest.
 */
$current = isset( $args['model']['slug'] ) ? $args['model']['slug'] : '';
?>
<p class="fform__title"><?php esc_html_e( 'Try the demo enquiry', 'chaatco' ); ?></p>
<p class="fform__sub"><?php esc_html_e( 'Concept project: sample information only. Nothing is sent or stored.', 'chaatco' ); ?></p>
<?php $enquiry_msg = chaatco_enquiry_message(); ?>
<?php if ( $enquiry_msg ) : ?>
	<p class="fform__note fform__note--<?php echo esc_attr( $enquiry_msg[0] ); ?>" role="status"><?php echo esc_html( $enquiry_msg[1] ); ?></p>
<?php endif; ?>
<form class="fform" data-demo-enquiry>
	<div class="fform__row">
		<div class="fform__field">
			<label for="franchise-format"><?php esc_html_e( 'Format', 'chaatco' ); ?></label>
			<select id="franchise-format" name="franchise_format">
				<option value=""><?php esc_html_e( 'Not sure yet', 'chaatco' ); ?></option>
				<?php foreach ( chaatco_get_franchise_models() as $opt ) : ?>
					<option value="<?php echo esc_attr( $opt['slug'] ); ?>"<?php selected( $current, $opt['slug'] ); ?>><?php echo esc_html( $opt['name'] ); ?></option>
				<?php endforeach; ?>
			</select>
		</div>
		<div class="fform__field">
			<label for="franchise-budget"><?php esc_html_e( 'Budget', 'chaatco' ); ?></label>
			<select id="franchise-budget" name="franchise_budget">
				<option value=""><?php esc_html_e( 'Select budget', 'chaatco' ); ?></option>
				<option value="5-lakh"><?php esc_html_e( 'Sample: from ₹5 lakh', 'chaatco' ); ?></option>
				<option value="5-10-lakh"><?php esc_html_e( 'Sample: ₹5 lakh to ₹10 lakh', 'chaatco' ); ?></option>
				<option value="10l-plus"><?php esc_html_e( 'Sample: ₹10 lakh+', 'chaatco' ); ?></option>
			</select>
		</div>
	</div>
	<button type="submit" class="btn-pill btn-pill--gold"><?php esc_html_e( 'Show demo success', 'chaatco' ); ?><?php echo chaatco_icon( 'arrow', 18 ); ?></button>
</form>