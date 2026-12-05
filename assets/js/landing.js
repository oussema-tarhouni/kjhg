import { boot } from './eos-runtime.js';
class LandingComponent {
    // Handles data-action/data-arg clicks (replaces original inline onclick="" attributes,
    // which Angular's template compiler disallows for security reasons)
    __run(event) {
        const el = event.currentTarget;
        const action = el.dataset['action'];
        const arg = el.dataset['arg'];
        if (action === 'toggleParentOpen') {
            el.parentElement?.classList.toggle('open');
            return;
        }
        if (action && typeof window[action] === 'function') {
            window[action](arg, el);
        }
    }
    ngAfterViewInit() {
        document.documentElement.setAttribute('data-theme', 'dark');
        const nav = document.getElementById('nav');
        window.addEventListener('scroll', () => {
            nav.classList.toggle('is-scrolled', window.scrollY > 20);
        });
        function switchPlan(tab, btn) {
            document.querySelectorAll('.plans__tab').forEach(b => b.classList.remove('is-active'));
            btn.classList.add('is-active');
            document.querySelectorAll('.plans__panel').forEach(p => p.classList.remove('is-active'));
            document.getElementById('panel-' + tab).classList.add('is-active');
        }
        const burger = document.getElementById('nav-burger');
        const mobileMenu = document.getElementById('mobile-menu');
        burger.addEventListener('click', () => {
            burger.classList.toggle('open');
            mobileMenu.classList.toggle('open');
        });
        mobileMenu.querySelectorAll('a').forEach(a => a.addEventListener('click', () => {
            burger.classList.remove('open');
            mobileMenu.classList.remove('open');
        }));
        // expose functions referenced by data-action bindings in the template
        window['switchPlan'] = switchPlan;
    }
}

boot(LandingComponent, []);
