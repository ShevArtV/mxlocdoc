<?php
/**
 * Runs before the package files are deleted.
 *
 * @var xPDOObject $object
 * @var array $options
 */
if (!$object->xpdo || $options[xPDOTransport::PACKAGE_ACTION] !== xPDOTransport::ACTION_UNINSTALL) {
    return true;
}

$install = MODX_CORE_PATH . 'components/mxlocdoc/install/';
if (!is_file($install . 'storage.class.php') || !is_file($install . 'permission.class.php')) {
    $object->xpdo->log(xPDO::LOG_LEVEL_ERROR, '[mxLocDoc] installer files are missing, documents were not checked');
    return true;
}
require_once $install . 'storage.class.php';
require_once $install . 'permission.class.php';

$permission = new mxLocDocPermission($object->xpdo);
$permission->revoke();
$storage = new mxLocDocStorage($object->xpdo);

return $storage->rescue();
