<?php
/**
 * @license MIT
 *
 * Modified by Artem Semkin on 13-January-2026 using {@see https://github.com/BrianHenryIE/strauss}.
 */

namespace ArtsFluidDS\Arts\ElementorExtension\Plugins;

use ArtsFluidDS\Arts\Base\Managers\BaseManager as ArtsBaseManager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Abstract base class for plugin managers.
 *
 * Extends the framework-agnostic BaseManager for use with Elementor plugins.
 *
 * @package ArtsFluidDS\Arts\ElementorExtension\Plugins
 */
abstract class BaseManager extends ArtsBaseManager {
}
