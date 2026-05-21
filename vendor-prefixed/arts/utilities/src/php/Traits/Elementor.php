<?php

namespace ArtsFluidDS\Arts\Utilities\Traits;

if (!defined('ABSPATH')) {
    exit;
    // Exit if accessed directly.
}
/**
 * Elementor Trait
 *
 * Acts as a container for all Elementor-related traits, providing
 * a single entry point for Elementor functionality.
 *
 * @package \ArtsFluidDS\Arts\Utilities\Traits
 * @since 1.0.0
 */
trait Elementor
{
    use \ArtsFluidDS\Arts\Utilities\Traits\Elementor\Controls;
    use \ArtsFluidDS\Arts\Utilities\Traits\Elementor\Document;
    use \ArtsFluidDS\Arts\Utilities\Traits\Elementor\Kit;
    use \ArtsFluidDS\Arts\Utilities\Traits\Elementor\Plugin;
    use \ArtsFluidDS\Arts\Utilities\Traits\Elementor\ResponsiveControls;
    use \ArtsFluidDS\Arts\Utilities\Traits\Elementor\ThemeBuilder;
}