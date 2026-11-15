import { Router } from './core/Router.js';
import { routes } from './core/routes.js';

const appRouter = new Router(routes);
appRouter.loadRoute();

export { appRouter };
