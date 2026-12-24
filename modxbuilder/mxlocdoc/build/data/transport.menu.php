<?php
/**
 * mxLocDoc manager menu.
 *
 * @var modxBuilder $this
 * @var string $namespace
 */

/** @var modMenu $menu */
$menu = $this->modx->newObject('modMenu');
$menu->fromArray(array(
    'text' => 'mxlocdoc',
    'parent' => 'components',
    'description' => 'mxlocdoc_menu_desc',
    'action' => 'index',
    'icon' => '<i class="icon icon-book"></i>',
    'menuindex' => 0,
    'params' => '',
    'handler' => '',
    'permissions' => 'mxlocdoc_view',
    'namespace' => $namespace,
), '', true, true);

return array($menu);
