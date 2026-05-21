<?php

namespace ArtsFluidDS\Arts\Utilities;

if (!defined('ABSPATH')) {
    exit;
    // Exit if accessed directly.
}
/**
 * Utilities Class
 *
 * A comprehensive collection of utility methods that can be used during WordPress theme
 * or plugin development. This class uses traits to organize functionality into logical groups.
 *
 * @package \Arts\Utilities
 * @since 1.0.0
 */
class Utilities
{
    use \ArtsFluidDS\Arts\Utilities\Traits\ACF;
    use \ArtsFluidDS\Arts\Utilities\Traits\Blog;
    use \ArtsFluidDS\Arts\Utilities\Traits\Conditions;
    use \ArtsFluidDS\Arts\Utilities\Traits\ContactForm7;
    use \ArtsFluidDS\Arts\Utilities\Traits\Elementor;
    use \ArtsFluidDS\Arts\Utilities\Traits\Fonts;
    use \ArtsFluidDS\Arts\Utilities\Traits\Frontend;
    use \ArtsFluidDS\Arts\Utilities\Traits\Images;
    use \ArtsFluidDS\Arts\Utilities\Traits\LoopedPosts;
    use \ArtsFluidDS\Arts\Utilities\Traits\Markup;
    use \ArtsFluidDS\Arts\Utilities\Traits\Plugin;
    use \ArtsFluidDS\Arts\Utilities\Traits\Query;
    use \ArtsFluidDS\Arts\Utilities\Traits\Shortcodes;
    use \ArtsFluidDS\Arts\Utilities\Traits\Strings;
    use \ArtsFluidDS\Arts\Utilities\Traits\Taxonomies;
    use \ArtsFluidDS\Arts\Utilities\Traits\Theme;
    use \ArtsFluidDS\Arts\Utilities\Traits\TypeGuards;
    use \ArtsFluidDS\Arts\Utilities\Traits\URL;
    use \ArtsFluidDS\Arts\Utilities\Traits\WooCommerce;
}