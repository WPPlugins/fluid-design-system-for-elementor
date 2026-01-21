<?php
/**
 * @license MIT
 *
 * Modified by Artem Semkin on 21-January-2026 using {@see https://github.com/BrianHenryIE/strauss}.
 */

namespace ArtsFluidDS\Arts\ElementorExtension\Plugins;

use ArtsFluidDS\Arts\Base\Plugins\BasePlugin as ArtsBasePlugin;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Abstract base class for Elementor-aware plugins.
 *
 * Extends the framework-agnostic BasePlugin with Elementor integration.
 *
 * @template TManagers of \Arts\Base\Containers\ManagersContainer
 * @extends ArtsBasePlugin<TManagers>
 *
 * @package ArtsFluidDS\Arts\ElementorExtension\Plugins
 */
abstract class BasePlugin extends ArtsBasePlugin {
	/**
	 * Initializes Elementor Extension Plugin after run.
	 */
	protected function do_run(): void {
		\ArtsFluidDS\Arts\ElementorExtension\Plugin::instance();
	}
}
