<?php

namespace MxBackup\Processors\Mgr;

/**
 * Права считаются только в контексте mgr и только у того, кто вошёл в
 * менеджер: контекст из запроса их не добавляет.
 */
trait ManagerAccess
{
    protected function managerAllowed($permission): bool
    {
        /** @var \MODX\Revolution\modContext|null $context */
        $context = $this->modx->context;
        /** @var \MODX\Revolution\modUser|null $user */
        $user = $this->modx->user;

        return $context !== null && $context->get('key') === 'mgr'
            && $user !== null && $user->hasSessionContext('mgr')
            && (bool) $this->modx->hasPermission($permission);
    }
}
