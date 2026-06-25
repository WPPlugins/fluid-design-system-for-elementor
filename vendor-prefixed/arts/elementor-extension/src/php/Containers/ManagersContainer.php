<?php

namespace ArtsFluidDS\Arts\ElementorExtension\Containers;

use ArtsFluidDS\Arts\Base\Containers\ManagersContainer as BaseManagersContainer;
use ArtsFluidDS\Arts\ElementorExtension\Managers\Categories;
use ArtsFluidDS\Arts\ElementorExtension\Managers\Editor;
use ArtsFluidDS\Arts\ElementorExtension\Managers\Tabs;
use ArtsFluidDS\Arts\ElementorExtension\Managers\Widgets;
if (!defined('ABSPATH')) {
    exit;
    // Exit if accessed directly.
}
/**
 * Typed managers container — exists purely to give static analyzers and IDEs
 * the concrete property types for each manager attached at runtime.
 *
 * @property Categories $categories
 * @property Editor $editor
 * @property Tabs $tabs
 * @property Widgets $widgets
 *
 * @package \ArtsFluidDS\Arts\ElementorExtension\Containers
 */
class ManagersContainer extends BaseManagersContainer
{
}