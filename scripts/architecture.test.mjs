import assert from 'node:assert/strict';
import test from 'node:test';
import { existsSync, readFileSync, readdirSync } from 'node:fs';
import { join, resolve, dirname } from 'node:path';
import { createHash } from 'node:crypto';
import { fileURLToPath } from 'node:url';
import { routes } from '../public/js/core/routes.js';

const root = fileURLToPath(new URL('../', import.meta.url));
const front = join(root, 'public');
const scripts = join(front, 'js');
const views = join(root, 'resources/views');
const sha256 = data => createHash('sha256').update(data).digest('hex');
const walk = dir => readdirSync(dir, { withFileTypes: true }).flatMap(x => x.isDirectory() ? walk(join(dir,x.name)) : [join(dir,x.name)]);

test('todas las rutas privadas y públicas tienen HTML y controlador propios', () => {
  for (const [url, entry] of Object.entries(routes)) {
    assert.ok(existsSync(join(views, entry.template.replace('./vistas/', 'modules/') + '.blade.php')), `Falta vista de ruta ${url}: ${entry.template}`);
    if (entry.controller) assert.ok(existsSync(resolve(join(scripts, 'core'), entry.controller)), `Falta controlador de ruta ${url}: ${entry.controller}`);
  }
  assert.ok(Object.keys(routes).length >= 14);
});

test('la hoja de entrada y todas las importaciones CSS son válidas', () => {
  const html = readFileSync(join(views, 'app.blade.php'), 'utf8');
  assert.match(html, /asset\('css\/app\.css'\)/);
  const cssPath = join(front,'css','app.css');
  assert.ok(existsSync(cssPath));
  const css = readFileSync(cssPath, 'utf8');
  const imports = [...css.matchAll(/@import url\("\.\/([^"?#]+\.css)"\);/g)].map(x=>x[1]);
  assert.ok(imports.length >= 14, 'La estructura CSS modular debe contener los estilos de cada vista');
  for (const resource of imports) {
    assert.ok(existsSync(join(front, 'css', resource)), `Falta el CSS ${resource}`);
  }
  assert.equal(imports.at(-1), 'layout/sidebar.css', 'Las reglas del menú móvil deben resolver la cascada al final');
});

test('imports JavaScript relativos son archivos existentes', () => {
  for (const file of walk(scripts).filter(f=>f.endsWith('.js'))) {
    const content = readFileSync(file, 'utf8');
    for (const match of content.matchAll(/(?:from\s*|import\s*\()['"](\.{1,2}\/[^'"]+\.js)['"]/g)) {
      assert.ok(existsSync(resolve(dirname(file),match[1])), `Import roto en ${file}: ${match[1]}`);
    }
  }
});

test('landing enlaza el artículo público y conserva su controlador', () => {
  const landing = readFileSync(join(views,'modules/landing/landing.blade.php'), 'utf8');
  assert.ok(landing.includes("asset('documentos/Articulo_ContentAI-PYMES.pdf')"));
  assert.equal(readFileSync(join(front,'documentos/Articulo_ContentAI-PYMES.pdf')).subarray(0, 5).toString(), '%PDF-');
  assert.equal(sha256(readFileSync(join(front,'js/modules/landing/LandingController.js'))), '73617a4a81696efa00da614a76b87ece4f7ec28d5dea61375608cf0ea2885f57');
  const landingCss = readFileSync(join(front,'css/modules/landing/styles.css'), 'utf8');
  assert.match(landingCss, /\.lpv-hero/);
  assert.match(landingCss, /\.lpv-header/);
});

test('CSS separado por módulo y sidebar móvil sin superposiciones antiguas', () => {
  for (const name of ['landing','auth','onboarding','dashboard','studio','library','profile','evaluaciones']) {
    assert.ok(existsSync(join(front,`css/modules/${name}/styles.css`)), `Falta el módulo ${name}`);
  }
  for (const legacy of ['layout.css','enhancements.css','responsive.css','landing-redesign.css','auth-redesign.css','onboarding-redesign.css','workspace/base-dashboard.css']) {
    assert.ok(!existsSync(join(front,'css',legacy)), `Sobra la hoja antigua ${legacy}`);
  }
  const sidebar = readFileSync(join(front,'css/layout/sidebar.css'), 'utf8');
  const controller = readFileSync(join(front,'js/modules/layout/LayoutController.js'), 'utf8');
  assert.match(sidebar, /\.app-sidebar\.mobile-open/);
  assert.match(sidebar, /max-width: 800px/);
  assert.match(sidebar, /\.sidebar-backdrop\.show/);
  assert.match(controller, /event\.key === 'Escape'/);
  assert.match(controller, /aria-expanded/);
  assert.match(controller, /sidebar\.classList\.add\('mobile-open'\)/);
  assert.match(controller, /this\.closeSidebar\(\)/);
});
