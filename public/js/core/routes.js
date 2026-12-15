export const routes = {
  '/': {
    template: './vistas/landing/landing',
    controller: '../modules/landing/LandingController.js'
  },
  '/login': {
    template: './vistas/auth/login',
    controller: '../modules/auth/LoginController.js'
  },
  '/registro': {
    template: './vistas/auth/registro',
    controller: '../modules/auth/RegisterController.js'
  },
  '/setup-perfil': {
    template: './vistas/auth/setup',
    controller: '../modules/auth/SetupController.js',
    requiresLayout: false
  },
  '/onboarding': {
    template: './vistas/onboarding/onboarding',
    controller: '../modules/onboarding/OnboardingController.js'
  },
  '/dashboard': {
    template: './vistas/dashboard/dashboard',
    controller: '../modules/dashboard/DashboardController.js',
    requiresLayout: true
  },
  '/crear': {
    template: './vistas/creator/creator',
    controller: '../modules/creator/CreatorController.js',
    requiresLayout: true
  },
  '/biblioteca': {
    template: './vistas/library/library',
    controller: '../modules/library/LibraryController.js',
    requiresLayout: true
  },
  '/perfil': {
    template: './vistas/profile/profile',
    controller: '../modules/profile/ProfileController.js',
    requiresLayout: true
  },
  '/equipo': {
    template: './vistas/equipo/equipo',
    controller: '../modules/equipo/EquipoController.js',
    requiresLayout: true
  },
  '/catalogo': {
    template: './vistas/catalogo/catalogo',
    controller: '../modules/catalogo/CatalogoController.js', requiresLayout: true
  },
  '/publicos': {
    template: './vistas/publicos/publicos',
    controller: '../modules/publicos/PublicosController.js', requiresLayout: true
  },
  '/marca': {
    template: './vistas/marca/marca',
    controller: '../modules/marca/MarcaController.js', requiresLayout: true
  },
  '/campanias': {
    template: './vistas/campanias/campanias',
    controller: '../modules/campanias/CampaniasController.js', requiresLayout: true
  },
  '/evaluaciones': {
    template: './vistas/evaluaciones/evaluaciones',
    controller: '../modules/evaluaciones/EvaluacionesController.js', requiresLayout: true
  },
  '/admin-negocio': {
    template: './vistas/admin/negocio', 
    controller: '../modules/admin/AdminController.js', requiresLayout: true, module: 'negocio' },
  '/admin-configuracion': {
    template: './vistas/admin/configuracion', 
    controller: '../modules/admin/AdminController.js', requiresLayout: true, module: 'configuracion' },
  '/admin-facturacion': { 
    template: './vistas/admin/facturacion', 
    controller: '../modules/admin/AdminController.js', requiresLayout: true, module: 'facturacion' }

};