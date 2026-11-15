import { appRouter } from '../../app.js';
import { icon } from '../../ui/icons.js';

/** Comportamiento visual compartido entre login y registro. */
export class AuthUi {
  constructor(container) {
    this.container = container;
    const destinations = [
      ['#btn-go-register','/registro'], ['#btn-go-login','/login'],['#btn-back-home','/']
    ];
    destinations.forEach(([selector, route]) => container.querySelector(selector)?.addEventListener('click', () => appRouter.navigate(route)));
    container.querySelectorAll('[data-password-toggle]').forEach(button => {
      button.addEventListener('click', () => {
        const input = container.querySelector(`#${button.dataset.passwordToggle}`);
        if (!input) return;
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        button.innerHTML = icon(show ? 'eyeoff' : 'eye', 18);
        button.setAttribute('aria-label', show ? 'Ocultar contraseña' : 'Mostrar contraseña');
        button.setAttribute('aria-pressed', String(show));
      });
    });
  }
  loading(button, busy, label) {
    if (!button) return;
    button.disabled = busy;
    button.classList.toggle('is-loading',busy);
    button.setAttribute('aria-busy',String(busy));
    const target = button.querySelector('.auth-submit-label');
    if (target) target.textContent = label;
    button.querySelector('.auth-spinner')?.remove();
    if (busy) {
      const spinner = document.createElement('span');
      spinner.className = 'auth-spinner';
      spinner.setAttribute('aria-hidden','true');
      button.append(spinner);
    }
  }
}
