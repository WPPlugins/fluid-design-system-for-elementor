<?php
/**
 * @license MIT
 *
 * Modified by Artem Semkin on 21-January-2026 using {@see https://github.com/BrianHenryIE/strauss}.
 */

namespace ArtsFluidDS\Arts\ElementorExtension\Containers;

use ArtsFluidDS\Arts\Base\Containers\ManagersContainer as BaseManagersContainer;
use ArtsFluidDS\Arts\ElementorExtension\Managers\Categories;
use ArtsFluidDS\Arts\ElementorExtension\Managers\Editor;
use ArtsFluidDS\Arts\ElementorExtension\Managers\Tabs;
use ArtsFluidDS\Arts\ElementorExtension\Managers\Widgets;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Typed managers container for ArtsElementorExtension.
 *
 * Provides type-safe access to all managers.
 *
 * @property Categories $categories
 * @property Editor $editor
 * @property Tabs $tabs
 * @property Widgets $widgets
 *
 * @package ArtsFluidDS\Arts\ElementorExtension\Containers
 */
class ManagersContainer extends BaseManagersContainer {
}
