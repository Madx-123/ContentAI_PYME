import { appRouter } from '../../app.js';
import { ApiClient } from '../../core/ApiClient.js';
import { notify } from '../../ui/toast.js';
import { AuthUi } from './AuthUi.js';

export default class LoginController extends AuthUi {
  constructor(container) {
    super(container);
    container.querySelector('#login-form')?.addEventListener('submit',event=>this.submit(event));
  }
  async submit(event) {
    event.preventDefault();
    const email = this.container.querySelector('#auth-email').value.trim();
    const password = this.container.querySelector('#auth-password').value;
    const button = this.container.querySelector('#btn-submit');
    if (!email || !password) { notify('Completa tu correo y contraseña.','error'); return; }
    this.loading(button,true,'Verificando tus datos...');
    try {
      const response = await ApiClient.login(email,password);
      if (response.status === 'force_password_change') {
        notify('Debes configurar tu perfil en el primer ingreso.','info');
        appRouter.navigate('/setup-perfil');
        return;
      }
      notify(`¡Bienvenido, ${response.user.name.split(' ')[0]}!`,'success');
      const company = await ApiClient.getCompany();
      appRouter.navigate(company.company ? '/dashboard' : '/onboarding');
    } catch (error) { notify(error.message || 'Error al iniciar sesión.','error'); }
    finally { this.loading(button,false,'Entrar a mi espacio'); }
  }
}
