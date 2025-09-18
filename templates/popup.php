<div id="unified-popup-<?php echo $unified_popup_id ?>" data-attr='<?php echo $popup_settings; ?>' class="unified-popup-main-wrapper unified-popup-overlay unified-popup-hidden">
	<div id="unified-popup-wrapper-<?php echo $unified_popup_id ?>" class="unified-container unified-popup-<?php echo $unified_popup_id ?>">
		<div class="unified-popup-close-wrapper">
			<button type="button" class="unified-close unified-popup-close " aria-label="Close">
				<svg xmlns="http://www.w3.org/2000/svg" fill="#000" viewBox="0 0 50 50" width="20px" height="20px"><path d="M 9.15625 6.3125 L 6.3125 9.15625 L 22.15625 25 L 6.21875 40.96875 L 9.03125 43.78125 L 25 27.84375 L 40.9375 43.78125 L 43.78125 40.9375 L 27.84375 25 L 43.6875 9.15625 L 40.84375 6.3125 L 25 22.15625 Z"/></svg>
			</button>
		</div>
		
		<!-- load the popup title -->

		<?php do_action('unified_before_popup_title',$unified_popup_id); ?>
		<?php /*
		<div id="unified_popup_title_<?php echo $unified_popup_id ?>" class="unified-title">
			<?php echo esc_html( apply_filters('unified_modify_popup_title', get_post_field('post_title', $unified_popup_id),$unified_popup_id) ); ?>
		</div>
		*/ ?>

		<?php do_action('unified_after_popup_title',$unified_popup_id); ?>

		<!-- load the popup content -->

		<?php do_action('unified_before_popup_content',$unified_popup_id); ?>

		<div class="unified-content unified-popup-content">
			<?php echo apply_filters('unified_modify_popup_content', get_post_field('post_content', $unified_popup_id),$unified_popup_id); ?>
		</div>

		<?php do_action('unified_after_popup_content',$unified_popup_id); ?>

	</div>
</div>