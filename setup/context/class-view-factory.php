<?php

declare(strict_types = 1);

namespace CityOfHelsinki\WordPress\Helsinki\Theme\Setup\Context;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use CityOfHelsinki\WordPress\Helsinki\Theme\Functions\Hero\Hero_Type;
use WP_Post;
use WP_Post_Type;
use WP_Term;
use WP_User;

final class View_Factory
{
	public function current_view( mixed $queried_object ): Current_View
	{
		if ( \is_front_page() && \is_home() ) {
			return $this->blog();
		}

		if ( \is_front_page() ) {
			return $this->front_page( $queried_object );
		}

		if ( \is_page() ) {
			return $this->page(
				$queried_object,
				\apply_filters( 'helsinki_sidebar_page_enabled', false )
			);
		}

		if ( \is_home() ) {
			return $this->posts_page( $queried_object );
		}

		if ( \is_singular() ) {
			return $this->post( $queried_object );
		}

		if ( \is_search() ) {
			return $this->search();
		}

		if ( \is_404() ) {
			return $this->not_found();
		}

		if ( \is_category() || \is_tag() || \is_tax() ) {
			return $this->term( $queried_object );
		}

		if ( \is_author() ) {
			return $this->author( $queried_object );
		}

		if ( \is_post_type_archive() ) {
			return $this->post_type_archive( $queried_object );
		}

		if ( \is_archive() ) {
			return $this->archive();
		}

		return $this->unknown();
	}

	private function front_page( WP_Post $post ): Current_View
	{
		return $this->page( $post, false, __FUNCTION__ );
	}

	private function posts_page( ?WP_Post $post ): Current_View
	{
		if ( $post ) {
			$id = $post->ID;
			$title = \get_the_title( $post );
			$description = \get_the_excerpt( $post );
		} else {
			$id = 0;
			$title = \get_bloginfo( 'name' );
			$description = '';
		}

		return $this->create_view(
			__FUNCTION__,
			$id,
			$title,
			$description,
			View_Layout::WITH_SIDEBAR,
			Hero_Type::NO_IMAGE
		);
	}

	private function page( WP_Post $post, bool $sidebar, string $type = '' ): Current_View
	{
		$template = \get_page_template_slug( $post );

		$layout = match( $template ) {
			'template/no-sidebar.php' => View_Layout::NO_SIDEBAR,
			'template/landing-page.php' => View_Layout::LANDING_PAGE,
			default => $sidebar
				? View_Layout::WITH_SIDEBAR
				: View_Layout::DEFAULT,
		};

		$hero_type = Hero_Type::NO_IMAGE;

		if ( View_Layout::LANDING_PAGE === $layout ) {
			$hero_style = \get_post_meta( $post->ID, 'hero_layout_style', true );

			if ( $hero_style ) {
				$hero_type = Hero_Type::tryFrom( $hero_style ) ?: Hero_Type::NO_IMAGE;
			}
			// Legacy meta key
			else if ( \get_post_meta( $id, 'hero_layout_full', true ) ) {
				$hero_type = Hero_Type::BACKGROUND_IMAGE;
			}
		} else if ( \get_post_meta( $post->ID, 'disable_page_hero', true ) ) {
			$hero_type = Hero_Type::DISABLED;
		}

		return $this->create_view(
			$type ?: __FUNCTION__,
			$post->ID,
			\get_the_title( $post ),
			\get_the_excerpt( $post ),
			$layout,
			$hero_type
		);
	}

	private function post( WP_Post $post ): Current_View
	{
		return $this->create_view(
			__FUNCTION__,
			$post->ID,
			\get_the_title( $post ),
			\get_the_excerpt( $post ),
			View_Layout::WITH_SIDEBAR,
			Hero_Type::DISABLED
		);
	}

	private function term( WP_Term $term ): Current_View
	{
		return $this->create_view(
			__FUNCTION__,
			$term->term_id,
			$term->name,
			\get_the_archive_description(),
			View_Layout::WITH_SIDEBAR,
			Hero_Type::NO_IMAGE
		);
	}

	private function author( WP_User $user ): Current_View
	{
		return $this->create_view(
			__FUNCTION__,
			$user->ID,
			$user->display_name,
			\get_the_author_meta( 'description', $user->ID ),
			View_Layout::WITH_SIDEBAR,
			Hero_Type::NO_IMAGE
		);
	}

	private function post_type_archive( WP_Post_Type $post_type ): Current_View
	{
		return $this->create_view(
			__FUNCTION__,
			null,
			\post_type_archive_title( '', false ),
			\get_the_archive_description(),
			View_Layout::WITH_SIDEBAR,
			Hero_Type::NO_IMAGE
		);
	}

	private function blog(): Current_View
	{
		return $this->create_view(
			__FUNCTION__,
			null,
			\get_bloginfo( 'name' ),
			\get_bloginfo( 'description' ),
			View_Layout::WITH_SIDEBAR,
			Hero_Type::NO_IMAGE
		);
	}

	private function archive(): Current_View
	{
		return $this->create_view(
			__FUNCTION__,
			null,
			\get_the_archive_title(),
			\get_the_archive_description(),
			View_Layout::WITH_SIDEBAR,
			Hero_Type::NO_IMAGE
		);
	}

	private function search(): Current_View
	{
		return $this->create_view(
			__FUNCTION__,
			null,
			__( 'Search', 'helsinki-universal' ),
			'',
			View_Layout::DEFAULT,
			Hero_Type::DISABLED
		);
	}

	private function not_found(): Current_View
	{
		return $this->create_view(
			__FUNCTION__,
			null,
			__( 'Not Found', 'helsinki-universal' ),
			'',
			View_Layout::NO_SIDEBAR,
			Hero_Type::DISABLED
		);
	}

	private function unknown(): Current_View
	{
		return $this->create_view(
			__FUNCTION__,
			null,
			\get_bloginfo( 'name' ),
			'',
			View_Layout::DEFAULT,
			Hero_Type::NO_IMAGE
		);
	}

	private function create_view(
		string $type,
		?int $id,
		string $title,
		string $description,
		View_Layout $layout,
		Hero_Type $hero_type
	): Current_View
	{
		$view = new Current_View(
			$id,
			$title,
			$description,
			$layout,
			$hero_type
		);

		\do_action( "helsinki_setup_{$type}_view", $view );

		\do_action( 'helsinki_setup_current_view', $view );

		return $view;
	}
}
