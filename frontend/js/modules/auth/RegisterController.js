import { appRouter } from '../../app.js';
import { ApiClient } from '../../core/ApiClient.js';
import { notify } from '../../ui/toast.js';
import { AuthUi } from './AuthUi.js';

export default class RegisterController extends AuthUi {
  constructor(container) {
    super(container);
    container.querySelector('#register-form')?.addEventListener('submit',event=>this.submit(event));
  }
  async submit(event) {
    event.preventDefault();
    const name = this.container.querySelector('#reg-name').value.trim();
    const email = this.container.querySelector('#reg-email').value.trim();
    const password = this.container.querySelector('#reg-password').value;
    const button = this.container.querySelector('#btn-submit-reg');
    if (name.length < 2) { notify('El nombre debe tener al menos 2 caracteres.','error'); return; }
    if (!email) { notify('Ingresa un correo electrónico válido.','error'); return; }
    if (password.length < 6) { notify('La contraseña debe tener al menos 6 caracteres.','error'); return; }
    this.loading(button,true,'Creando tu cuenta...');
    try {
      await ApiClient.register(name,email,password);
      notify('Cuenta creada correctamente. ¡Configuremos tu negocio!','success');
      appRouter.navigate('/onboarding');
    } catch (error) { notify(error.message || 'No se pudo completar el registro.','error'); }
    finally { this.loading(button,false,'Crear mi cuenta'); }
  }
}
