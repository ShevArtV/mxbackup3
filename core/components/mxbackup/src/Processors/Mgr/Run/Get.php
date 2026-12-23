<?php

namespace MxBackup\Processors\Mgr\Run;

use MODX\Revolution\Processors\Model\GetProcessor;
use MxBackup\Model\MxBackupRun;
use MxBackup\Processors\Mgr\ManagerAccess;

class Get extends GetProcessor
{
    use ManagerAccess;

    public $classKey = MxBackupRun::class;
    public $languageTopics = ['mxbackup:default'];
    public $objectType = 'mxbackup_run';

    public function checkPermissions()
    {
        return $this->managerAllowed('mxbackup_view');
    }
}
