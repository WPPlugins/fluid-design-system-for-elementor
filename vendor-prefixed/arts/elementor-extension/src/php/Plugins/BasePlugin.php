<?php

namespace ArtsFluidDS\Arts\ElementorExtension\Plugins;

use ArtsFluidDS\Arts\Base\Plugins\BasePlugin as ArtsBasePlugin;
if (!defined('ABSPATH')) {
    exit;
}
/**
 * Elementor-aware variant of the framework BasePlugin.
 *
 * @template TManagers of \Arts\Base\Containers\ManagersContainer
 * @extends ArtsBasePlugin<TManagers>
 *
 * @package \ArtsFluidDS\Arts\ElementorExtension\Plugins
 */
abstract class BasePlugin extends ArtsBasePlugin
{
    /**
     * Boots the shared ArtsElementorExtension Plugin singleton alongside the consumer plugin.
     */
    protected function do_run(): void
    {
        \ArtsFluidDS\Arts\ElementorExtension\Plugin::instance();
    }
}