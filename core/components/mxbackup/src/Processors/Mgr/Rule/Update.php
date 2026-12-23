<?php

namespace MxBackup\Processors\Mgr\Rule;

use MxBackup\Service;
use MxBackup\Processors\Mgr\Base;

class Update extends Base
{
    public $permission = 'mxbackup_manage';

    public function process()
    {
        try {
            $store = $this->store();
            $profileName = trim((string) $this->getProperty('profile_id'));
            $ruleId = (int) $this->getProperty('id');
            if (!$store->findRule($profileName, $ruleId)) {
                return $this->failure($this->modx->lexicon('mxbackup_rule_not_found'));
            }
            $rule = Validator::data($this, $store, $profileName, $ruleId);
            $rule = $store->updateRule($profileName, $ruleId, $rule);

            return $this->success('', $rule);
        } catch (\Throwable $e) {
            return $this->failure(Service::fromModx($this->modx)->withoutPaths($e->getMessage()));
        }
    }
}
