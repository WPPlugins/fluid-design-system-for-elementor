<?php
/**
 * @license GPL-3.0-or-later
 *
 * Modified by Artem Semkin on 21-January-2026 using {@see https://github.com/BrianHenryIE/strauss}.
 */

namespace ArtsFluidDS\Arts\Utilities\Traits;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Elementor Trait
 *
 * Acts as a container for all Elementor-related traits, providing
 * a single entry point for Elementor functionality.
 *
 * @package ArtsFluidDS\Arts\Utilities\Traits
 * @since 1.0.0
 */
trait Elementor {
	use Elementor\Controls;
	use Elementor\Document;
	use Elementor\Kit;
	use Elementor\Plugin;
	use Elementor\ResponsiveControls;
	use Elementor\ThemeBuilder;
}
