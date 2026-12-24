<?php
/**
 * Get documentation navigation.
 *
 * @package mxlocdoc
 * @subpackage processors
 */
if (!defined('MODX_CORE_PATH')) {
    exit;
}
require_once dirname(dirname(dirname(__FILE__))) . '/base.class.php';

class mxLocDocNavigationGetProcessor extends mxLocDocProcessor
{
    public function process()
    {
        $result = $this->mxlocdoc->getNavigationBuilder()->build();
        if (empty($result['success'])) {
            return $this->respond($result);
        }

        $languageContext = $this->mxlocdoc->getPathResolver()->getLanguageContext();
        if (!empty($languageContext['success'])) {
            $result['language'] = $languageContext['language'];
            $result['languages'] = $languageContext['languages'];
            $result['is_multilingual'] = $languageContext['is_multilingual'];
        }

        return $this->respond($result);
    }
}

return 'mxLocDocNavigationGetProcessor';
