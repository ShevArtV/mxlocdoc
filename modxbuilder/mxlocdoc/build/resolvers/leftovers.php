<?php
/**
 * Leftovers. On update: the folder with a literal "{core_path}components" name, created by the static plugin of
 * the previous releases. On removal: records which MODX keeps after an update, because it takes them for foreign.
 * The path to the documents stays (see mxLocDocStorage::rescue), so does everything on a rollback.
 *
 * @var xPDOTransport $transport
 * @var array $options
 */
/** @var modX $modx */
$modx =& $transport->xpdo;

if ($options[xPDOTransport::PACKAGE_ACTION] !== xPDOTransport::ACTION_UNINSTALL) {
    $relative = '{core_path}components/mxlocdoc/elements/plugins/plugin.mxlocdoc_cache_clear.php';
    $roots = array(
        MODX_CORE_PATH . 'components/',
        MODX_BASE_PATH,
        (string)$modx->getOption('element_static_path', null, ''),
        (string)$modx->getOption('components_path', null, ''),
    );
    foreach (array_unique(array_filter($roots)) as $root) {
        $root = rtrim($root, '/') . '/';
        if (is_file($root . $relative)) {
            @unlink($root . $relative);
        }
        // rmdir() removes empty folders only: anything put there by hand stays.
        for ($folder = dirname($relative); $folder !== '.'; $folder = dirname($folder)) {
            if (!is_dir($root . $folder) || !@rmdir($root . $folder)) {
                break;
            }
        }
    }

    return true;
}

$mode = isset($options[xPDOTransport::PREEXISTING_MODE]) ? (int)$options[xPDOTransport::PREEXISTING_MODE] : 0;
if ($mode === xPDOTransport::RESTORE_PREEXISTING) {
    return true;
}
$criteria = array(
    'modSystemSetting' => array('namespace' => 'mxlocdoc', 'key:!=' => 'mxlocdoc.docs_path'),
    'modMenu' => array('namespace' => 'mxlocdoc'),
    'modPlugin' => array('name' => 'mxLocDocCacheClear'),
    'modCategory' => array('category' => 'mxLocDoc'),
);
foreach ($criteria as $class => $where) {
    foreach ($modx->getCollection($class, $where, false) as $item) {
        $item->remove();
    }
}
// remove() of a namespace takes all its settings along, the path to the documents too.
$modx->removeCollection('modAccessNamespace', array('target' => 'mxlocdoc'));
$modx->removeCollection('modNamespace', array('name' => 'mxlocdoc'));

return true;
