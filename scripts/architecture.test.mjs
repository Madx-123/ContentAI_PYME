import assert from 'node:assert/strict';
import test from 'node:test';
import { existsSync, readFileSync, readdirSync } from 'node:fs';
import { join, resolve, dirname } from 'node:path';
import { createHash } from 'node:crypto';
import { fileURLToPath } from 'node:url';
import { routes } from '../frontend/js/core/routes.js';

const root = fileURLToPath(new URL('../', import.meta.url));
const front = join(root, 'frontend');
const scripts = join(front, 'js');
const sha256 = data => createHash('sha256').update(data).digest('hex');
const walk = dir => readdirSync(dir, { withFileTypes: true }).flatMap(x => x.isDirectory() ? walk(join(dir,x.name)) : [join(dir,x.name)]);

test('todas las rutas privadas y públicas tienen HTML y controlador propios', () => {
  for (const [url, entry] of Object.entries(routes)) {
    assert.ok(existsSync(join(front, entry.template)), `Falta vista de ruta ${url}: ${entry.template}`);
    if (entry.controller) assert.ok(existsSync(resolve(join(scripts, 'core'), entry.controller)), `Falta controlador de ruta ${url}: ${entry.controller}`);
  }
  assert.ok(Object.keys(routes).length >= 14);
});

test('todas las hojas CSS y módulos JS vinculados desde index.html existen', () => {
  const html = readFileSync(join(front, 'index.html'), 'utf8');
  const refs = [...html.matchAll(/<(?:link|script)\b[^>]*?(?:href|src)="(\.\/[^"?#]+)"/g)].map(m=>m[1]);
  assert.ok(refs.length > 9);
  for (const ref of refs) assert.ok(existsSync(join(front, ref)), `Falta recurso ${ref}`);
});

test('imports JavaScript relativos son archivos existentes', () => {
  for (const file of walk(scripts).filter(f=>f.endsWith('.js'))) {
    const content = readFileSync(file, 'utf8');
    for (const match of content.matchAll(/(?:from\s*|import\s*\()['"](\.{1,2}\/[^'"]+\.js)['"]/g)) {
      assert.ok(existsSync(resolve(dirname(file),match[1])), `Import roto en ${file}: ${match[1]}`);
    }
  }
});

test('landing y estilos exclusivos conservan sus versiones actuales', () => {
  assert.equal(sha256(readFileSync(join(front,'js/modules/landing/landing.html'))), 'adfb84680f92b71d25b15a8a09438c839ee4c091792dd6c56d1a7daaf1d669cc');
  assert.equal(sha256(readFileSync(join(front,'css/landing-redesign.css'))), '5a64d885b8de1f98d633e06dc3fb2534590092254210c5d53f67084344aa5737');
  assert.equal(sha256(readFileSync(join(front,'js/modules/landing/LandingController.js'))), '73617a4a81696efa00da614a76b87ece4f7ec28d5dea61375608cf0ea2885f57');
});

test('CSS del antiguo workspace mantiene 100% sus bytes en orden original', () => {
  const files = ['base-dashboard.css','profile.css','studio.css','library.css'];
  const concat = Buffer.concat(files.map(f=>readFileSync(join(front,'css/workspace',f))));
  assert.equal(sha256(concat), 'df0836994af945cc2f9ba308ce0924e5271b1e03d18631d3dfe89280e8db3a18');
});
