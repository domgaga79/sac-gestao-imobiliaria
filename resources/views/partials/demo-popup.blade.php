@if(auth()->check() && strtolower((string) auth()->user()->email) === 'demo@sac.example')
<style>
#sac-demo-banner {
    padding: 10px 16px;
    background: #eff6ff;
    color: #1e40af;
    border-bottom: 1px solid #bfdbfe;
    font-size: 13px;
    text-align: center;
}
#sac-demo-dialog {
    width: min(440px, calc(100% - 32px));
    max-height: calc(100% - 32px);
    overflow: auto;
    border: 0;
    border-radius: 18px;
    padding: 28px;
    background: #fff;
    color: #172033;
    box-shadow: 0 24px 80px #0004;
    text-align: center;
}
#sac-demo-dialog::backdrop {
    background: rgba(15,23,42,.65);
}
#sac-demo-dialog h2 {
    margin: 14px 0 8px;
    font-size: 21px;
}
#sac-demo-dialog p {
    line-height: 1.6;
    font-size: 14px;
}
#sac-demo-dialog .demo-icon {
    width: 56px;
    height: 56px;
    margin: auto;
    border-radius: 50%;
    background: #eff6ff;
    color: #1e40af;
    display: grid;
    place-items: center;
}
#sac-demo-dialog button,
#sac-demo-dialog .demo-contact {
    display: block;
    box-sizing: border-box;
    width: 100%;
    padding: 12px;
    margin-top: 10px;
    border-radius: 9px;
    font-size: 14px;
    cursor: pointer;
    text-decoration: none;
}
#sac-demo-dialog button {
    background: #1e40af;
    color: white;
    border: 0;
}
#sac-demo-dialog .demo-contact {
    border: 1px solid #cbd5e1;
    color: #1e40af;
}
</style>

<dialog id="sac-demo-dialog" aria-labelledby="sac-demo-title">
    <div class="demo-icon" aria-hidden="true">
        <svg width="28" height="28" viewBox="0 0 24 24"
             fill="none" stroke="currentColor" stroke-width="1.7">
            <rect x="5" y="10" width="14" height="11" rx="2"/>
            <path d="M8 10V7a4 4 0 0 1 8 0v3"/>
            <path d="M12 14v3"/>
        </svg>
    </div>

    <h2 id="sac-demo-title">Ambiente demonstrativo</h2>

    <p>Explore o SAC - Sistema Auxiliar do Corretor.</p>

    <p>As consultas estão disponíveis. Cadastros,
       alterações e exclusões estão desabilitados
       nesta demonstração.</p>

    <button type="button" id="sac-demo-close">
        Continuar explorando
    </button>

    <a class="demo-contact"
       href="https://bacuridigital.com/"
       target="_blank" rel="noopener noreferrer">
        Conhecer a versão completa
    </a>
</dialog>

<script>
(() => {
    'use strict';

    const dialog = document.getElementById('sac-demo-dialog');

    if (!dialog) return;

    const show = () => {
        if (typeof dialog.showModal === 'function') {
            if (!dialog.open) dialog.showModal();
        } else {
            alert('Ambiente demonstrativo: alterações desabilitadas.');
        }
    };

    document.getElementById('sac-demo-close')
        .addEventListener('click', () => dialog.close());

    const banner = document.createElement('div');
    banner.id = 'sac-demo-banner';
    banner.setAttribute('role', 'status');
    banner.textContent =
        'Ambiente demonstrativo · Dados fictícios · Somente consulta';

    document.body.prepend(banner);

    const logout = new URL(
        @json(route('logout')), location.href
    ).pathname;

    document.addEventListener('submit', event => {
        const form = event.target;

        if (!(form instanceof HTMLFormElement)) return;

        const method = (form.method || 'GET').toUpperCase();
        const action = new URL(form.action, location.href);

        if (method === 'GET') return;

        if (action.origin === location.origin &&
            action.pathname === logout) return;

        event.preventDefault();
        event.stopImmediatePropagation();
        show();
    }, true);

    document.addEventListener('click', event => {
        const target = event.target;

        if (!(target instanceof Element)) return;

        const control = target.closest(
            'button, input[type="submit"], input[type="image"]'
        );

        if (control && control.form && !control.disabled) {
            const type = (control.type || '').toLowerCase();

            if (type === 'submit' || type === 'image') {
                const form = control.form;

                const method = (
                    control.getAttribute('formmethod') ||
                    form.method || 'GET'
                ).toUpperCase();

                const action = new URL(
                    control.getAttribute('formaction') ||
                    form.action,
                    location.href
                );

                const isLogout =
                    action.origin === location.origin &&
                    action.pathname === logout;

                if (method !== 'GET' && !isLogout) {
                    event.preventDefault();
                    event.stopImmediatePropagation();
                    show();
                    return;
                }
            }
        }

        const link = target.closest('a[href]');

        if (!link) return;

        const url = new URL(link.href, location.href);

        if (url.origin !== location.origin) return;

        const blockedLink = [
            /\/painel\/[^/]+\/novo\/?$/,
            /\/regulariza\/\d+\/registros\/[^/]+\/?$/,
            /\/regulariza\/\d+\/exportar\/[^/]+\/?$/,
            /\/plataforma\/empresas(?:\/.*)?$/,
            /\/empresas\/?$/
        ].some(pattern => pattern.test(url.pathname));

        if (blockedLink) {
            event.preventDefault();
            event.stopImmediatePropagation();
            show();
        }
    }, true);
})();
</script>
@endif
