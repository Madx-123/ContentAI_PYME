export const routes = {
  '/': {
    template: './js/modules/landing/landing.html',
    controller: '../modules/landing/LandingController.js'
  },
  '/login': {
    template: './js/modules/auth/login.html',
    controller: '../modules/auth/LoginController.js'
  },
  '/registro': {
    template: './js/modules/auth/registro.html',
    controller: '../modules/auth/RegisterController.js'
  },
  '/setup-perfil': {
    template: './js/modules/auth/setup.html',
    controller: '../modules/auth/SetupController.js',
    requiresLayout: false
  },
  '/onboarding': {
    template: './js/modules/onboarding/onboarding.html',
    controller: '../modules/onboarding/OnboardingController.js'
  },
  '/dashboard': {
    template: './js/modules/dashboard/dashboard.html',
    controller: '../modules/dashboard/DashboardController.js',
    requiresLayout: true
  },
  '/crear': {
    template: './js/modules/creator/creator.html',
    controller: '../modules/creator/CreatorController.js',
    requiresLayout: true
  },
  '/biblioteca': {
    template: './js/modules/library/library.html',
    controller: '../modules/library/LibraryController.js',
    requiresLayout: true
  },
  '/perfil': {
    template: './js/modules/profile/profile.html',
    controller: '../modules/profile/ProfileController.js',
    requiresLayout: true
  },
  '/equipo': {
    template: './js/modules/equipo/equipo.html',
    controller: '../modules/equipo/EquipoController.js',
    requiresLayout: true
  },
  '/catalogo': {
    template: './js/modules/catalogo/catalogo.html',
    controller: '../modules/catalogo/CatalogoController.js', requiresLayout: true
  },
  '/publicos': {
    template: './js/modules/publicos/publicos.html',
    controller: '../modules/publicos/PublicosController.js', requiresLayout: true
  },
  '/marca': {
    template: './js/modules/marca/marca.html',
    controller: '../modules/marca/MarcaController.js', requiresLayout: true
  },
  '/campanias': {
    template: './js/modules/campanias/campanias.html',
    controller: '../modules/campanias/CampaniasController.js', requiresLayout: true
  },
  '/evaluaciones': {
    template: './js/modules/evaluaciones/evaluaciones.html',
    controller: '../modules/evaluaciones/EvaluacionesController.js', requiresLayout: true
  },
  '/admin-negocio': {
    template: './js/modules/admin/negocio.html', 
    controller: '../modules/admin/AdminController.js', requiresLayout: true, module: 'negocio' },
  '/admin-configuracion': {
    template: './js/modules/admin/configuracion.html', 
    controller: '../modules/admin/AdminController.js', requiresLayout: true, module: 'configuracion' },
  '/admin-facturacion': { 
    template: './js/modules/admin/facturacion.html', 
    controller: '../modules/admin/AdminController.js', requiresLayout: true, module: 'facturacion' }

};