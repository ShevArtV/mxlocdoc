<?php
/**
 * Stream a protected documentation asset.
 *
 * @package mxlocdoc
 * @subpackage processors
 */
if (!defined('MODX_CORE_PATH')) {
    exit;
}
require_once dirname(dirname(dirname(__FILE__))) . '/base.class.php';

class mxLocDocAssetGetProcessor extends mxLocDocProcessor
{
    public function process()
    {
        $result = $this->mxlocdoc->getAssetRepository()->get($this->getProperty('path', ''));
        if (empty($result['success'])) {
            return $this->respond($result);
        }

        @session_write_close();
        header('Content-Type: ' . $result['mime']);
        header('Content-Length: ' . $result['size']);
        header("Content-Disposition: inline; filename*=UTF-8''" . rawurlencode($result['name']));
        header('X-Content-Type-Options: nosniff');
        if (isset($result['content'])) {
            // SVG is a document: even the cleaned one is opened without scripts and page origin.
            header("Content-Security-Policy: default-src 'none'; style-src 'unsafe-inline'; img-src data:; sandbox");
            echo $result['content'];
        } else {
            readfile($result['path']);
        }
        exit;
    }
}

return 'mxLocDocAssetGetProcessor';
