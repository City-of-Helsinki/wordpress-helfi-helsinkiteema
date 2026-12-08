<?php

declare(strict_types = 1);

namespace CityOfHelsinki\WordPress\Helsinki\Theme\Setup\Context;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use CityOfHelsinki\WordPress\Helsinki\Theme\Functions\Hero\Hero_Type;

final class Current_View
{
	public function __construct(
		private ?int $id,
		private string $title,
		private string $description,
		private View_Layout $layout,
		private Hero_Type $hero_type
	) {}

	public function id(): ?int
	{
		return $this->id;
	}

	public function title(): string
	{
		return $this->title;
	}

	public function description(): string
	{
		return $this->description;
	}

	public function layout(): View_Layout
	{
		return $this->layout;
	}

	public function is_layout( View_Layout $layout ): bool
	{
		return $layout === $this->layout;
	}

	public function hero_type(): Hero_Type
	{
		return $this->hero_type;
	}

	public function is_hero( Hero_Type $hero_type ): bool
	{
		return $hero_type === $this->hero_type;
	}

	public function hero_enabled(): bool
	{
		return Hero_Type::DISABLED !== $this->hero_type;
	}
}
