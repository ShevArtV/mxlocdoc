<?php
/**
 * Runs after the package files are copied.
 *
 * @var xPDOObject $object
 * @var array $options
 */
if (!$object->xpdo || $options[xPDOTransport::PACKAGE_ACTION] === xPDOTransport::ACTION_UNINSTALL) {
    return true;
}

$component = MODX_CORE_PATH . 'components/mxlocdoc/';
require_once $component . 'install/storage.class.php';
require_once $component . 'install/permission.class.php';

$permission = new mxLocDocPermission($object->xpdo);
$permission->grant();

// Left by the previous releases, the code does not use it any more.
$files = new mxLocDocFiles(array());
$files->removeTree($component . 'vendor');

$storage = new mxLocDocStorage($object->xpdo);

return $storage->install();
