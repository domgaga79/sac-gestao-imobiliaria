<?php

namespace App\Tenancy;

use LogicException;

class CurrentTenant
{
    public function set(int $tenantId, string $timezone = 'America/Sao_Paulo'): void
    {
        request()->attributes->set('current_tenant_id', $tenantId);
        request()->attributes->set('current_tenant_timezone', $timezone);
    }

    public function id(): int
    {
        $tenantId = request()->attributes->get('current_tenant_id');
        return $tenantId ? (int) $tenantId : throw new LogicException('Nenhum tenant foi definido nesta requisição.');
    }

    public function timezone(): string
    {
        return (string) request()->attributes->get('current_tenant_timezone', 'America/Sao_Paulo');
    }
}
