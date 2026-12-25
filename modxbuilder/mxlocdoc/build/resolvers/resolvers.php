<?php
/**
 * mxLocDoc resolvers, in the order of execution.
 *
 * @var modxBuilder $this
 */
return array(
    array(
        'type' => 'php',
        'source' => $this->config['resolvers'] . 'uninstall.php',
    ),
    array(
        'type' => 'file',
        'source' => $this->config['source_core'],
        'target' => "return MODX_CORE_PATH.'components/';",
    ),
    array(
        'type' => 'file',
        'source' => $this->config['source_assets'],
        'target' => "return MODX_ASSETS_PATH.'components/';",
    ),
    array(
        'type' => 'php',
        'source' => $this->config['resolvers'] . 'install.php',
    ),
    array(
        'type' => 'php',
        'source' => $this->config['resolvers'] . 'plugins.php',
    ),
    array(
        'type' => 'php',
        'source' => $this->config['resolvers'] . 'leftovers.php',
    ),
);
