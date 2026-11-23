<figure class="hero__thumbnail hero__thumbnail__mobile" <?php echo helsinki_element_styles( $args['styles'], true ); ?>>
	<?php

		/**
		* Hook: helsinki_hero_mobile_image
		*
		*/
		do_action( 'helsinki_hero_mobile_image', $args );

	?>
</figure>
