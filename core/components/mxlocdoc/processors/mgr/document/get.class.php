<?php
/**
 * Get Markdown document content.
 *
 * @package mxlocdoc
 * @subpackage processors
 */
if (!defined('MODX_CORE_PATH')) {
    exit;
}
require_once dirname(dirname(dirname(__FILE__))) . '/base.class.php';

class mxLocDocDocumentGetProcessor extends mxLocDocProcessor
{
    public function process()
    {
        $result = $this->mxlocdoc->getDocumentRepository()->get($this->getProperty('path', ''));
        if (empty($result['success'])) {
            return $this->respond($result);
        }

        $rendered = $this->mxlocdoc->getMarkdownRenderer()->render($result);
        if (empty($rendered['success'])) {
            return $this->respond($rendered);
        }

        $rendered['warnings'] = array_merge($result['warnings'], $rendered['warnings']);

        return $this->respond(array_merge($result, $rendered));
    }
}

return 'mxLocDocDocumentGetProcessor';
