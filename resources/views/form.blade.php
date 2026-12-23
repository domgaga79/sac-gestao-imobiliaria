@extends('layout')
@section('title', $title)
@section('main')
<div class="page-head">
    <div><a href="{{ route('module.index', $module) }}">← {{ $title }}</a>
        <h1>{{ $row ? ($row->title ?? $row->name ?? 'Registro #'.$row->id) : 'Novo registro' }}</h1>
    </div>
</div>
<div class="split details">
    <section class="panel">
        <h2>Dados do registro</h2>
        @if($module === 'users')
            <p class="field-hint" style="margin-bottom:14px">A conta é global no SAC. Uma conta existente será vinculada sem alterar os dados; ao editar um membro, alterações em nome ou e-mail valem para todos os tenants. Novas contas recebem um link para definir a senha.</p>
        @endif
        @if($guide = config("asc_help.modules.$module"))
            <details class="form-guide">
                <summary><span aria-hidden="true">ⓘ</span> Guia rápido para preencher {{ mb_strtolower($title) }}</summary>
                <div class="guide-content"><p>{{ $guide['intro'] }}</p><ol>@foreach($guide['steps'] as $step)<li>{{ $step }}</li>@endforeach</ol></div>
            </details>
        @endif
        <form method="post" action="{{ route('module.save', [$module, $row?->id]) }}">
            @csrf
            <fieldset @disabled(!$writable || ($module === 'prospects' && $row?->property_id))>
            <div class="form-grid">
            @foreach($fields as $name => $definition)
                @php
                    [$label, $type, $rule, $options] = $definition + [3 => []];
                    $value = $type === 'password' ? '' : old($name, $row->$name ?? ($type === 'relation' ? request($name) : null));
                    if ($module === 'properties' && $name === 'published' && old('purpose', $row->purpose ?? null) === 'interno') $value = '0';
                    if ($type === 'datetime-local' && $value) $value = str_replace(' ', 'T', substr($value, 0, 16));
                    $mandatory = str_starts_with($rule, 'required');
                @endphp
                @if(!($module === 'cases' && $name === 'legaliza_case_id' && $row?->procedure !== 'reurb'))
                <div @if($module === 'cases' && $name === 'legaliza_case_id') id="legaliza-link-field" @endif @class(['form-field' => true, 'wide' => $type === 'textarea'])><div class="field-label"><label for="field-{{ $module }}-{{ $name }}">{{ $label }}</label>
                    @if($help = config("asc_help.fields.$module.$name"))
                        <details class="field-help"><summary aria-label="Ajuda sobre {{ $label }}" title="Ajuda sobre {{ $label }}">?</summary><span>{{ $help }}</span></details>
                    @endif
                </div>
                    @if(in_array($type, ['select','relation'], true))
                        <select id="field-{{ $module }}-{{ $name }}" name="{{ $name }}" @required($mandatory)>
                            <option value="">{{ in_array($module, ['opportunities', 'prospects'], true) && $name === 'assignee_id' ? 'Distribuir por rodízio' : 'Selecione' }}</option>
                            @foreach($options as $key => $text)
                                @if($module !== 'cases' || $name !== 'procedure' || !in_array($key, ['reurb', 'revisar'], true) || $row?->procedure === $key)
                                <option value="{{ $key }}" @selected($value !== null && (string) $value === (string) $key) @disabled($module === 'properties' && $name === 'published' && (string) $key === '1' && old('purpose', $row->purpose ?? null) === 'interno')>{{ $text }}</option>
                                @endif
                            @endforeach
                            @if($name === 'status' && $value === 'converted')<option value="converted" selected>Convertida</option>@endif
                        </select>
                        @if($module === 'properties' && $name === 'published')
                            <p class="form-note" id="property-publication-note" role="status" @if(old('purpose', $row->purpose ?? null) !== 'interno') hidden @endif>Cadastro interno para regularização permanece privado. Para publicar na vitrine, altere a destinação para Venda ou Locação, informe o preço e mantenha a situação como Disponível.</p>
                        @endif
                        @if($module === 'cases' && $name === 'legaliza_case_id' && $row?->legaliza_case_id && in_array(auth()->user()->role, ['admin', 'atendimento'], true) && isset($options[$row->legaliza_case_id]))
                            <a class="field-hint" href="{{ route('legaliza.show', $row->legaliza_case_id) }}">Abrir núcleo correspondente no Regulariza →</a>
                        @endif
                    @elseif($type === 'textarea')
                        <textarea id="field-{{ $module }}-{{ $name }}" name="{{ $name }}" rows="4" @required($mandatory)>{{ $value }}</textarea>
                    @else
                        @if($type === 'password')<div class="password-entry">@endif
                        <input id="field-{{ $module }}-{{ $name }}" type="{{ $type }}" name="{{ $name }}" value="{{ $value }}" @required($mandatory || ($module === 'properties' && $name === 'price'))
                            @if($type === 'number') step="0.01" min="0" @endif @if($type === 'password') autocomplete="new-password" minlength="8" maxlength="72" @endif
                            @if($type === 'tel') inputmode="tel" autocomplete="tel" placeholder="(71) 99999-9999" maxlength="15" data-phone-mask @endif>
                        @if($type === 'password')<button class="secondary password-toggle" type="button" data-password-target="field-{{ $module }}-{{ $name }}" aria-pressed="false">Mostrar</button></div>@endif
                    @endif
                </div>
                @endif
            @endforeach
            </div>
            @if($writable && !($module === 'prospects' && $row?->property_id))<button class="primary">Salvar registro</button>@endif
            </fieldset>
        </form>
    </section>
    @if($row)
    <div class="stack">
        @if(in_array($module, ['opportunities','cases'], true))
            <section class="panel">
                <h2>Registros vinculados</h2>
                @foreach($module === 'cases' ? ['tasks'] : ['visits','proposals'] as $related)
                    @php($key = $module === 'cases' ? 'case_id' : 'opportunity_id')
                    <a class="record" href="{{ route('module.index', [$related, $key => $row->id]) }}">{{ config("asc.$related.0") }} <span aria-hidden="true">→</span></a>
                @endforeach
            </section>
        @endif
        @if($module === 'prospects' && $row->status === 'approved' && auth()->user()->role !== 'corretor')
            <section class="panel">
                <h2>Converter captação</h2>
                <form method="post" action="{{ route('prospect.convert', $row->id) }}">
                    @csrf
                    <label>Imóvel disponível<select name="property_id" required><option value="">Selecione</option>
                    @foreach($propertyChoices as $key => $text)<option value="{{ $key }}">{{ $text }}</option>@endforeach
                    </select></label>
                    <button class="primary">Converter</button>
                </form>
            </section>
        @endif
        @if(in_array($module, ['properties','cases'], true))
            <section class="panel">
                <h2>{{ $module === 'cases' ? 'Documentos privados' : 'Fotos e documentos do imóvel' }}</h2>
                @if($module === 'properties')
                    <p class="field-hint">Fotos anexadas a imóveis com publicação Pública e situação Disponível aparecem no catálogo. Anexe somente imagens autorizadas para divulgação; documentos PDF permanecem privados.</p>
                @endif
                @forelse($documents as $file)
                    <div class="record-row">
                        <a class="record" href="{{ route('document.download', $file->id) }}">{{ $file->name }} <span>v{{ $file->version }}</span></a>
                        @if($writable)
                            <form method="post" action="{{ route('document.delete', $file->id) }}" onsubmit="return confirm('Excluir este anexo? O arquivo deixará de ficar disponível, mas o histórico da remoção será mantido.');">
                                @csrf
                                <button class="danger-link" type="submit">Excluir</button>
                            </form>
                        @endif
                    </div>
                @empty <p class="empty">Nenhum arquivo anexado.</p> @endforelse
                @if($writable)
                    <form class="attachment-upload-form" method="post" enctype="multipart/form-data" action="{{ route('document.upload', [$module, $row->id]) }}" data-upload-progress>
                        @csrf
                        <label>Arquivo de até 10 MB<input type="file" name="file" required accept="{{ $module === 'cases' ? '.pdf,.jpg,.jpeg,.png,.webp' : '.pdf,.jpg,.jpeg,.png,.webp' }}"></label>
                        <p class="attachment-upload-hint">Envie um arquivo por vez. Até 100 anexos por {{ $module === 'cases' ? 'processo' : 'imóvel' }}, com até 10 MB cada. Fotos de imóveis marcados como Público e Disponível aparecem na vitrine; PDFs e fotos de imóveis privados permanecem restritos.</p>
                        <p class="attachment-upload-hint">Depois de selecionar o arquivo, clique em <strong>Anexar</strong> para iniciar o envio.</p>
                        <div class="attachment-upload-actions"><button class="primary attachment-upload-button" type="submit">Anexar</button></div>
                    </form>
                @endif
            </section>
        @endif
        <section class="panel">
            <h2>Histórico</h2>
            @forelse($events as $event)
                <div class="event"><strong>{{ $event->description }}</strong><small>{{ $event->actor }} · {{ \Illuminate\Support\Carbon::parse($event->created_at, 'UTC')->tz(app(\App\Tenancy\CurrentTenant::class)->timezone())->format('d/m/Y H:i') }}</small></div>
            @empty <p class="empty">Nenhum evento registrado.</p> @endforelse
        </section>
    </div>
    @endif
</div>
<script>
document.querySelectorAll('[data-password-target]').forEach((button) => {
    button.addEventListener('click', () => {
        const input = document.getElementById(button.dataset.passwordTarget);
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        button.textContent = show ? 'Ocultar' : 'Mostrar';
        button.setAttribute('aria-pressed', String(show));
    });
});
</script>
@if($module === 'properties')
<script>
(() => {
    const purpose = document.getElementById('field-properties-purpose');
    const price = document.getElementById('field-properties-price');
    const publication = document.getElementById('field-properties-published');
    const publicOption = publication?.querySelector('option[value="1"]');
    const note = document.getElementById('property-publication-note');
    if (!purpose) return;
    const updatePropertyRules = () => {
        const internal = purpose.value === 'interno';
        if (price) price.required = !internal;
        if (publicOption) publicOption.disabled = internal;
        if (internal && publication) publication.value = '0';
        if (note) note.hidden = !internal;
    };
    purpose.addEventListener('change', updatePropertyRules);
    updatePropertyRules();
})();
</script>
@endif
@if($module === 'cases')
<script>
(() => {
    const procedure = document.getElementById('field-cases-procedure');
    const linkField = document.getElementById('legaliza-link-field');
    const linkSelect = document.getElementById('field-cases-legaliza_case_id');
    if (!procedure || !linkField) return;
    const updateLegalizaLink = () => {
        const isReurb = procedure.value === 'reurb';
        linkField.hidden = !isReurb;
        if (!isReurb && linkSelect) linkSelect.value = '';
    };
    procedure.addEventListener('change', updateLegalizaLink);
    updateLegalizaLink();
})();
</script>
@endif
@endsection
