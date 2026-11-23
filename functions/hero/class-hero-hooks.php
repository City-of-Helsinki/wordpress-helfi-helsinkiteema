<?php

namespace CityOfHelsinki\WordPress\Helsinki\Theme\Functions\Hero;

if ( ! defined( 'ABSPATH' ) ) {
	die();
}

use CityOfHelsinki\WordPress\Helsinki\Theme\Functions\Hero\Layouts\Background_Image_Hero;
use CityOfHelsinki\WordPress\Helsinki\Theme\Functions\Hero\Layouts\Diagonal_Hero;
use CityOfHelsinki\WordPress\Helsinki\Theme\Functions\Hero\Layouts\Disabled_Hero;
use CityOfHelsinki\WordPress\Helsinki\Theme\Functions\Hero\Layouts\Image_Below_Hero;
use CityOfHelsinki\WordPress\Helsinki\Theme\Functions\Hero\Layouts\Image_Text_Hero;
use CityOfHelsinki\WordPress\Helsinki\Theme\Functions\Hero\Layouts\No_Image_Hero;
use CityOfHelsinki\WordPress\Helsinki\Theme\Functions\Hero\Layouts\Hero_Layout;
use CityOfHelsinki\WordPress\Helsinki\Theme\Setup\Context\Current_View;
use CityOfHelsinki\WordPress\Helsinki\Theme\Setup\Context\Hero_Type;

final class Hero_Hooks
{
	private Hero_Setup $setup;

	public function __construct(
		private Current_View $view
	) {}

	public function body_class( array $classes ): array
	{
		if ( $this->view->hero_enabled() ) {
			return \helsinki_append_body_classes( $classes, array(
				'has-hero',
				'has-hero--' . $this->view->hero_type()->value
			) );
		}

		return $classes;
	}

	public function archive_hero(): void
	{
		$this->create_setup();

		$this->apply_layout(
			new Hero_Position( 'helsinki_loop_top' )
		);
	}

	public function front_page_hero(): void
	{
		$this->create_setup( $this->post_buttons() );

		$this->apply_layout(
			new Hero_Position( 'helsinki_front_page' ),
			(int) \get_post_thumbnail_id( $this->view->id() )
		);
	}

	public function page_hero(): void
	{
		$this->create_setup( $this->post_buttons() );

		$position = $this->view->hero_enabled()
			? new Hero_Position( 'helsinki_content_article_top' )
			: new Hero_Position( 'helsinki_content_article' );

		$this->apply_layout(
			$position,
			(int) \get_post_thumbnail_id( $this->view->id() )
		);
	}

	public function determine_koros_name( ?string $name, string $type, string $id ): ?string
	{
		if ( 'wave' === $type ) {
			$inverse = $this->view->is_hero( Hero_Type::BACKGROUND_IMAGE )
				? array( 'page_hero_mobile' )
				: array( 'page_hero_overlay', 'page_hero' );

			return in_array( $id, $inverse ) ? 'inverse' : $name;
		}

		return $name;
	}

	public function determine_koros_flip( bool $flipped, string $type, string $id ): bool
	{
		if ( 'wave' === $type ) {
			$no_flip = $this->view->is_hero( Hero_Type::BACKGROUND_IMAGE )
				? array( 'page_hero_mobile' )
				: array( 'page_hero_overlay', 'page_hero' );

			return in_array( $id, $no_flip ) ? false : $flipped;
		}

		return $flipped;
	}

	private function apply_layout( Hero_Position $position, int $image_id = 0 ): void
	{
		$layout = match( $this->view->hero_type() ) {
			Hero_Type::BACKGROUND_IMAGE => new Background_Image_Hero(
				$position,
				$this->setup,
				$image_id
			),
			Hero_Type::DIAGONAL => new Diagonal_Hero(
				$position,
				$this->setup,
				$image_id
			),
			Hero_Type::DISABLED => new Disabled_Hero(),
			Hero_Type::IMAGE_BELOW => new Image_Below_Hero(
				$position,
				$this->setup,
				$image_id
			),
			Hero_Type::IMAGE_LEFT,
			Hero_Type::IMAGE_RIGHT => new Image_Text_Hero(
				$position,
				$this->setup,
				$image_id
			),
			Hero_Type::NO_IMAGE => new No_Image_Hero(
				$position,
				$this->setup,
			),
		};

		\add_filter( 'body_class', array( $this, 'body_class' ), 10 );

		$layout->add_hooks();
	}

	private function post_buttons(): array
	{
		$buttons = $this->view->id()
			? \helsinki_content_article_call_to_action_data( $this->view->id() )
			: array();

		return array_filter(
			$buttons,
			fn( $config ) => (! empty( $config['text'] ) && ! empty( $config['url'] ))
		);
	}

	private function create_setup( array $buttons = array() ): void
	{
		$setup = new Hero_Setup(
			array( 'hero' ),
			$this->view->title(),
		);

		$this->determine_buttons( $setup, $buttons );
		$this->determine_description( $setup );
		$this->determine_koros( $setup );
		$this->determine_style( $setup );

		$this->setup = $setup;
	}

	private function determine_buttons( Hero_Setup $setup, array $buttons ): void
	{
		if ( $buttons ) {
			$setup->buttons = $buttons;
			$setup->classes[] = 'has-call-to-action';
		}
	}

	private function determine_description( Hero_Setup $setup ): void
	{
		if ( $this->view->description() ) {
			$setup->description = $this->view->description();
			$setup->classes[] = 'has-excerpt';
		}
	}

	private function determine_koros( Hero_Setup $setup ): void
	{
		$type = \apply_filters( 'helsinki_koros_type', \helsinki_koros_type_basic() );

		if ( $type ) {
			$setup->koros = new Hero_Koros( $type );

			$setup->classes[] = 'has-koros';
			$setup->classes[] = 'has-koros--' . $type;

			\add_filter(
				'helsinki_koros_name',
				array( $this, 'determine_koros_name' ),
				10, 3
			);

			\add_filter(
				'helsinki_koros_flipped',
				array( $this, 'determine_koros_flip' ),
				10, 3
			);
		}
	}

	private function determine_style( Hero_Setup $setup ): void
	{
		$setup->classes[] = 'has-' . $this->view->hero_type()->value;

		$default_style = \apply_filters(
			'helsinki_hero_layout_style_default',
			Hero_Type::NO_IMAGE->value
		);

		if ( $this->view->hero_type()->value === $default_style ) {
			$classes[] = 'has-default-style';
		}
	}
}
