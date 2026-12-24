<?php
/**
 * Common part of every mxLocDoc processor: access check and service loading.
 *
 * @package mxlocdoc
 * @subpackage processors
 */
if (!defined('MODX_CORE_PATH')) {
    exit;
}
require_once dirname(dirname(__FILE__)) . '/model/mxlocdoc/access.class.php';

abstract class mxLocDocProcessor extends modProcessor
{
    /** @var mxLocDoc */
    protected $mxlocdoc;

    public $languageTopics = array('mxlocdoc:default');

    public function checkPermissions()
    {
        return mxLocDocAccess::check($this->modx);
    }

    public function initialize()
    {
        $corePath = dirname(dirname(__FILE__)) . '/';
        $this->mxlocdoc = $this->modx->getService(
            'mxlocdoc',
            'mxLocDoc',
            $corePath . 'model/mxlocdoc/',
            array('core_path' => $corePath)
        );

        if (!$this->mxlocdoc) {
            return $this->modx->lexicon('mxlocdoc_error_service_unavailable');
        }
        $this->mxlocdoc->setLanguage($this->getProperty('language', ''));

        return parent::initialize();
    }

    /**
     * Turn a service result into a processor response.
     *
     * @param array $result
     * @return array|string
     */
    protected function respond(array $result)
    {
        return empty($result['success'])
            ? $this->failure($result['message'], array('code' => $result['code']))
            : $this->success('', $result);
    }
}
