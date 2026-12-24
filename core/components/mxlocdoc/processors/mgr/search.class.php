<?php
/**
 * Search Markdown documentation.
 *
 * @package mxlocdoc
 * @subpackage processors
 */
if (!defined('MODX_CORE_PATH')) {
    exit;
}
require_once dirname(dirname(__FILE__)) . '/base.class.php';

class mxLocDocSearchProcessor extends mxLocDocProcessor
{
    public function process()
    {
        return $this->respond($this->mxlocdoc->getSearchIndex()->search(
            $this->getProperty('query', ''),
            $this->getProperty('limit', 20)
        ));
    }
}

return 'mxLocDocSearchProcessor';
