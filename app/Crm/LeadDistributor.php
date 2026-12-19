<?php

namespace App\Crm;

use App\Models\User;
use App\Tenancy\CurrentTenant;
use Illuminate\Support\Facades\DB;

class LeadDistributor
{
    /**
     * Select the next active broker for a channel. Call inside the transaction
     * that creates the lead so the cursor and assignment commit together.
     */
    public function next(string $channel, User $actor): ?User
    {
        if ($actor->role === 'corretor') {
            return $actor;
        }

        if (!in_array($channel, ['opportunities', 'prospects'], true)) {
            throw new \InvalidArgumentException('Canal de distribuição inválido.');
        }

        $tenantId = app(CurrentTenant::class)->id();
        // New tenants have no cursor rows until their first use. The composite
        // primary key makes initialization idempotent without resetting the rotation.
        DB::table('lead_assignment_cursors')->insertOrIgnore([
            'tenant_id' => $tenantId,
            'channel' => $channel,
            'last_user_id' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $cursor = DB::table('lead_assignment_cursors')
            ->where('tenant_id', $tenantId)
            ->where('channel', $channel)
            ->lockForUpdate()
            ->first();

        if (!$cursor) {
            throw new \LogicException('Cursor de distribuição não inicializado.');
        }

        $eligible = DB::table('tenant_user')->join('users', 'users.id', '=', 'tenant_user.user_id')
            ->where('tenant_user.tenant_id', $tenantId)->where('tenant_user.role', 'corretor')
            ->where('tenant_user.active', true)->where('users.active', true)
            ->select('users.*', 'tenant_user.role as tenant_role');
        $nextRow = (clone $eligible)->where('users.id', '>', (int) ($cursor->last_user_id ?? 0))
            ->orderBy('users.id')->first();
        $nextRow ??= (clone $eligible)->orderBy('users.id')->first();

        if (!$nextRow) {
            return null;
        }
        // Hydrate the database row without mass assignment dropping the primary key.
        $next = (new User())->newFromBuilder((array) $nextRow);
        $next->setAttribute('role', $nextRow->tenant_role);

        DB::table('lead_assignment_cursors')->where('tenant_id', $tenantId)->where('channel', $channel)->update([
            'last_user_id' => $next->id,
            'updated_at' => now(),
        ]);

        return $next;
    }
}
