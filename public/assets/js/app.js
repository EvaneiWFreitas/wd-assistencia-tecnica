(function () {
    'use strict';

    window.WD = {
        base: document.body.dataset.base || '',
        csrf: document.querySelector('meta[name="csrf-token"]')?.content || '',

        url: function (path) {
            return this.base + '/' + String(path).replace(/^\/+/, '');
        },

        post: async function (path, data) {
            const body = new FormData();
            Object.keys(data || {}).forEach(k => body.append(k, data[k]));
            body.append('_token', this.csrf);
            const res = await fetch(this.url(path), {
                method: 'POST',
                body: body,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            return res.json();
        }
    };

    // Sidebar
    const body = document.body;
    const mobileToggle = document.getElementById('mobileSidebarToggle');
    const collapseToggle = document.getElementById('sidebarCollapseToggle');
    const backdrop = document.querySelector('.sidebar-backdrop');

    mobileToggle?.addEventListener('click', () => body.classList.toggle('sidebar-open'));
    backdrop?.addEventListener('click', () => body.classList.remove('sidebar-open'));
    collapseToggle?.addEventListener('click', () => {
        body.classList.toggle('sidebar-collapsed');
        localStorage.setItem('wd_sidebar', body.classList.contains('sidebar-collapsed') ? 'collapsed' : 'open');
    });
    if (localStorage.getItem('wd_sidebar') === 'collapsed' && window.innerWidth > 991) {
        body.classList.add('sidebar-collapsed');
    }

    // Tema claro/escuro
    const themeKey = 'wd_theme';
    const applyTheme = (t) => document.documentElement.setAttribute('data-bs-theme', t);
    const saved = localStorage.getItem(themeKey);
    if (saved) applyTheme(saved);
    document.getElementById('themeToggle')?.addEventListener('click', function () {
        const current = document.documentElement.getAttribute('data-bs-theme') === 'dark' ? 'dark' : 'light';
        const next = current === 'dark' ? 'light' : 'dark';
        applyTheme(next);
        localStorage.setItem(themeKey, next);
        this.innerHTML = next === 'dark' ? '<i class="fas fa-sun"></i>' : '<i class="fas fa-moon"></i>';
    });

    // Auto-dismiss alerts
    document.querySelectorAll('.alert[data-autodismiss]').forEach(el => {
        setTimeout(() => {
            const alert = bootstrap.Alert.getOrCreateInstance(el);
            alert.close();
        }, 5000);
    });

    // Confirmação padrão
    document.addEventListener('submit', function (e) {
        const form = e.target;
        if (form.dataset.confirm && !window.confirm(form.dataset.confirm)) {
            e.preventDefault();
        }
    });

    // Máscaras simples
    const mask = (el, fn) => el && el.addEventListener('input', () => { el.value = fn(el.value); });
    mask(document.querySelector('[data-mask="cpf"]'), v => v.replace(/\D/g, '').slice(0, 11).replace(/(\d{3})(\d)/, '$1.$2').replace(/(\d{3})(\d)/, '$1.$2').replace(/(\d{3})(\d{1,2})$/, '$1-$2'));
    mask(document.querySelector('[data-mask="cnpj"]'), v => v.replace(/\D/g, '').slice(0, 14).replace(/^(\d{2})(\d)/, '$1.$2').replace(/^(\d{2})\.(\d{3})(\d)/, '$1.$2.$3').replace(/\.(\d{3})(\d)/, '.$1/$2').replace(/(\d{4})(\d)/, '$1-$2'));
    mask(document.querySelector('[data-mask="phone"]'), v => v.replace(/\D/g, '').slice(0, 11).replace(/(\d{2})(\d)/, '($1) $2').replace(/(\d{4,5})(\d{4})$/, '$1-$2'));
    mask(document.querySelector('[data-mask="cep"]'), v => v.replace(/\D/g, '').slice(0, 8).replace(/(\d{5})(\d)/, '$1-$2'));
    mask(document.querySelector('[data-mask="money"]'), v => {
        v = v.replace(/[^\d,]/g, '');
        return v;
    });

    // Busca CEP via ViaCEP
    document.querySelectorAll('[data-cep]').forEach(function (cepInput) {
        cepInput.addEventListener('blur', async function () {
            const cep = this.value.replace(/\D/g, '');
            if (cep.length !== 8) return;
            try {
                const res = await fetch('https://viacep.com.br/ws/' + cep + '/json/');
                const data = await res.json();
                if (data.erro) return;
                const form = this.closest('form');
                const set = (name, val) => { const f = form.querySelector('[name="' + name + '"]'); if (f && val) f.value = val; };
                set('endereco', data.logradouro);
                set('bairro', data.bairro);
                set('cidade', data.localidade);
                const uf = form.querySelector('[name="estado"]');
                if (uf && data.uf) uf.value = data.uf;
            } catch (err) { /* silencioso */ }
        });
    });

    // Buscar cliente via AJAX para OS
    const clienteSelect = document.getElementById('os_cliente');
    const equipSelect = document.getElementById('os_equipamento');
    if (clienteSelect && equipSelect) {
        clienteSelect.addEventListener('change', async function () {
            equipSelect.innerHTML = '<option value="">Carregando...</option>';
            try {
                const res = await fetch(WD.url('equipamentos?cliente_id=' + this.value + '&json=1'));
                const data = await res.json();
                equipSelect.innerHTML = '<option value="">Selecione o equipamento</option>';
                (data.equipamentos || []).forEach(eq => {
                    const opt = document.createElement('option');
                    opt.value = eq.id;
                    opt.textContent = eq.codigo + ' - ' + (eq.categoria_nome || 'Equipamento') + ' ' + (eq.modelo || '');
                    opt.dataset.acessorios = eq.acessorios_recebidos || '';
                    equipSelect.appendChild(opt);
                });
            } catch (err) {
                equipSelect.innerHTML = '<option value="">Erro ao carregar</option>';
            }
        });
    }
})();
