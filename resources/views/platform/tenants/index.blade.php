@extends('layout')

@section('title', 'Empresas SAC')

@section('main')
<div class="page-head">
    <div>
        <span class="eyebrow">Administração da plataforma</span>
        <h1>Empresas</h1>
        <p>Gerencie os tenants e suas contas administradoras.</p>
    </div>
    <a class="primary" href="{{ route('platform.tenants.create') }}">Nova empresa</a>
</div>

<section class="panel">
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Empresa</th><th>Identificador</th><th>Status</th><th>Membros</th><th>Ação</th></tr>
            </thead>
            <tbody>
                @forelse ($tenants as $tenant)
                    <tr class="record-card tenant-record-card">
                        <td class="record-field record-field-title" data-label="Empresa">{{ $tenant->name }}</td>
                        <td class="record-field" data-label="Identificador"><code>{{ $tenant->slug }}</code></td>
                        <td class="record-field" data-label="Status"><span class="pill {{ $tenant->status === 'active' ? 'available' : 'cancelled' }}">{{ $tenant->status === 'active' ? 'Ativa' : 'Suspensa' }}</span></td>
                        <td class="record-field" data-label="Membros">{{ $tenant->members_count }}</td>
                        <td class="record-action" data-label="Ação">
                            <form method="post" action="{{ route('platform.tenants.status', $tenant->id) }}" onsubmit="return confirm('Confirma esta alteração de status?')">
                                @csrf
                                <input type="hidden" name="status" value="{{ $tenant->status === 'active' ? 'suspended' : 'active' }}">
                                <button class="secondary" type="submit">{{ $tenant->status === 'active' ? 'Suspender' : 'Reativar' }}</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td class="empty" colspan="5">Nenhuma empresa cadastrada.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
