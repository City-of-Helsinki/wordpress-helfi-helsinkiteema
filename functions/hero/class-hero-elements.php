<?php

namespace CityOfHelsinki\WordPress\Helsinki\Theme\Functions\Hero;

if ( ! defined( 'ABSPATH' ) ) {
	die();
}

final class Hero_Elements
{
	public function __construct(
		private Hero_Setup $setup
	) {}

	public function element(): void
	{
		$wrap_classes = array( 'hero-aligner' );

		if ( $this->setup->decoration ) {
			$wrap_classes[] = 'has-decoration';
		}

		if ( $this->setup->image?->caption ) {
			$wrap_classes[] = 'has-caption';
		}

		$name = \apply_filters( 'helsinki_hero_name', null );
		$args = \apply_filters(
			'helsinki_hero_args',
			array(
				'wrap_classes' => $wrap_classes,
				'classes' => $this->setup->classes
			),
			$name
		);

		\get_template_part( 'partials/hero/hero', $name, $args );
	}

	public function content(): void
	{
		$name = \apply_filters( 'helsinki_hero_content_name', null );
		$args = \apply_filters( 'helsinki_hero_content_args', array(), $name );

		\get_template_part( 'partials/hero/parts/content', $name, $args );
	}

	public function title(): void
	{
		if ( $this->setup->title ) {
			printf(
				'<h1 class="hero__title">%s</h1>',
				\esc_html( $this->setup->title )
			);
		}
	}

	public function description(): void
	{
		if ( $this->setup->description ) {
			$text = $this->setup->description;

			$max_length = (int) \apply_filters( 'helsinki_content_excerpt_length', null );
			if ( $max_length > 0 && mb_strlen( $text ) > $max_length ) {
				$text = mb_substr( $text, 0, $max_length );
			}

			printf(
				'<p class="hero__excerpt excerpt size-xl">%s</p>',
				\esc_html( $text )
			);
		}
	}

	public function buttons(): void
	{
		if ( $this->setup->buttons ) {
			\get_template_part(
				'partials/content/parts/call-to-action',
				null,
				array( 'cta' => $this->setup->buttons )
			);
		}
	}

	public function decoration(): void
	{
		if ( $this->setup->decoration ) {
			printf(
				'<div class="hero__decoration hero__decoration--arrow">%s</div>',
				\helsinki_get_svg_icon( 'arrow-down' )
			);
		}
	}

	public function caption(): void
	{
		if ( $this->setup?->image->caption ) {
			printf(
				'<figcaption class="wp-caption-text hero__thumbnail_caption">%s</figcaption>',
				\esc_html( $this->setup->image->caption )
			);
		}
	}

	public function image(): void
	{
		$styles = \apply_filters(
			'helsinki_hero_image_styles',
			$this->setup?->image->styles ?: array()
		);

		$name = \apply_filters( 'helsinki_hero_image_name', null );
		$args = \apply_filters(
			'helsinki_hero_image_args',
			array( 'styles' => $styles ),
			$name
		);

		\get_template_part( 'partials/hero/parts/image', $name, $args );
	}

	public function mobile_image(): void
	{
		$styles = \apply_filters(
			'helsinki_hero_image_mobile_styles',
			array()
		);

		$name = \apply_filters( 'helsinki_hero_image_name', null );
		$args = \apply_filters(
			'helsinki_hero_image_args',
			array( 'styles' => $styles ),
			$name
		);

		\get_template_part( 'partials/hero/parts/mobile-image', $name, $args );
	}

	public function image_element(): void
	{
		$image = \wp_get_attachment_image(
			$this->setup->image->id,
			$this->setup->image->size,
		);

		if ( $image ) {
			echo \helsinki_image_with_wrap(
				$image,
				\apply_filters( 'helsinki_hero_image_fixed_size', true )
			);
		}
	}

	public function koros(): void
	{
		if ( $this->setup->koros ) {
			\helsinki_koros(
				'page_hero',
				\apply_filters( 'helsinki_hero_koros_flipped', true ),
				$this->setup->koros->type
			);
		}
	}

	public function mobile_koros(): void
	{
		if ( $this->setup->koros ) {
			\helsinki_koros(
				'page_hero_mobile',
				\apply_filters( 'helsinki_hero_koros_mobile_flipped', true ),
				$this->setup->koros->type
			);
		}
	}
}
