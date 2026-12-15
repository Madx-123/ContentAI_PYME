import assert from 'node:assert/strict';
import test from 'node:test';
import { execFileSync, spawn } from 'node:child_process';
import { randomBytes } from 'node:crypto';
import { createServer } from 'node:net';
import { once } from 'node:events';
import { existsSync, unlinkSync } from 'node:fs';
import { resolve } from 'node:path';
import { setTimeout as delay } from 'node:timers/promises';

// Solo se usa una base local creada por esta ejecución.
test('API Laravel y persistencia en MariaDB', async t => {
  const database = 'contentai_test_' + randomBytes(8).toString('hex');
  const mysql = process.env.TEST_MYSQL_BIN || (process.platform === 'win32' ? 'C:/xampp/mysql/bin/mysql.exe' : 'mysql');
  const env = { ...process.env, DB_HOST: '127.0.0.1', DB_DATABASE: database,
    DB_PORT: process.env.TEST_DB_PORT || '3307', DB_USERNAME: process.env.TEST_DB_USER || 'root',
    DB_PASSWORD: process.env.TEST_DB_PASSWORD || '', DB_URL: '', DB_SOCKET: '',
    APP_CONFIG_CACHE: resolve('storage/framework/' + database + '.php'),
    APP_KEY: 'base64:' + randomBytes(32).toString('base64'), APP_ENV: 'local',
    SESSION_DRIVER: 'file', CACHE_STORE: 'file', AI_PROVIDER: 'demo', OPENAI_API_KEY: '', GEMINI_API_KEY: '' };
  function sql(statement, useDatabase = true) {
    const args = ['--no-defaults', '--protocol=TCP', '-h', env.DB_HOST, '-P', env.DB_PORT, '-u', env.DB_USERNAME,
      '--batch', '--skip-column-names', '--raw', '--default-character-set=utf8mb4'];
    if (useDatabase) args.push(database);
    return execFileSync(mysql, args, { input: statement, encoding: 'utf8', env: { ...env, MYSQL_PWD: env.DB_PASSWORD } }).trimEnd();
  }
  sql('CREATE DATABASE ' + database + ' CHARACTER SET utf8mb4', false);
  t.after(() => sql('DROP DATABASE ' + database, false));
  execFileSync('php', ['artisan', 'migrate', '--force'], { env });
  const listener = createServer().listen(0, '127.0.0.1');
  await once(listener, 'listening');
  const port = listener.address().port;
  await new Promise(resolve => listener.close(resolve));
  const server = spawn('php', ['-d', 'upload_tmp_dir=' + resolve('storage/framework/testing'), '-S', '127.0.0.1:' + port,
    resolve('vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php')], { cwd: 'public', env, stdio: 'ignore' });
  t.after(() => server.kill());
  const base = 'http://127.0.0.1:' + port;
  for (let n = 0; n < 50; n++) {
    try { if ((await fetch(base + '/up')).ok) break; } catch {}
    await delay(100);
  }
  const cookies = new Map();
  const seen = new Set();
  async function call(path, fields, code = 200, csrf = true) {
    const headers = { Accept: 'application/json' };
    if (fields && csrf) headers['X-CSRF-TOKEN'] = (await call('csrf-token')).token;
    headers.Cookie = [...cookies.values()].join('; ');
    const method = fields ? 'POST' : 'GET';
    const res = await fetch(base + '/api/' + path, { method, headers,
      body: fields instanceof FormData ? fields : fields ? new URLSearchParams(fields) : undefined });
    for (const line of res.headers.getSetCookie()) {
      const pair = line.split(';')[0];
      cookies.set(pair.split('=')[0], pair);
    }
    assert.match(res.headers.get('content-type') || '', /application\/json/, path);
    const body = await res.json();
    assert.equal(res.status, code, method + ' ' + path + ' ' + (body.message || ''));
    if (code >= 400) {
      assert.equal(body.status, 'error');
      assert.ok(body.message);
    } else {
      assert.ok(['success', 'none', 'force_password_change'].includes(body.status), path);
      seen.add(method + ' api/' + path.split('?')[0]);
    }
    return body;
  }
  const owner = { correo: 'owner@example.test', password: 'Test-owner-123' };
  const company = { nombre: 'Café QA', sector: 'Café', productos: 'Café', clientes: 'Familias', tono: 'Cercano', canales: 'Facebook' };
  const resources = [
    ['catalogo', 'catalogo_items', { tipo: 'producto' }],
    ['publicos', 'publicos_objetivo', { descripcion: 'Clientes' }],
    ['campanias', 'campanias', { objetivo: 'Ventas' }]
  ];
  const ids = {};
  let postId;
  await t.test('Sesión, CSRF, errores y registro único', async () => {
    assert.equal((await call('session')).status, 'none');
    await call('empresa', null, 401);
    await call('inexistente', null, 404);
    await call('login', null, 405);
    await call('registro', {}, 419, false);
    await call('registro', {}, 422);
    await call('registro', { ...owner, nombre: 'QA' });
    await call('registro', { ...owner, nombre: 'QA' }, 409);
    assert.equal(sql('SELECT COUNT(*) FROM usuarios'), '1');
    assert.equal((await call('session')).user.email, owner.correo);
  });
  await t.test('Empresa, catálogo, públicos, campañas y marca', async () => {
    await call('empresa', company);
    assert.equal(sql('SELECT nombre_comercial FROM empresas'), company.nombre);
    assert.equal((await call('empresa')).company.name, company.nombre);
    for (const [path, table, data] of resources) {
      const { id } = await call(path, { ...data, nombre: 'Inicial' });
      assert.ok(Number.isInteger(id));
      ids[path] = id;
      await call(path, { ...data, id, nombre: 'Editado' });
      assert.equal(sql('SELECT nombre FROM ' + table + ' WHERE id=' + id), 'Editado');
      assert.equal((await call(path)).items[0].nombre, 'Editado');
    }
    await call('marca', { tono: 'Formal' });
    assert.equal((await call('marca')).marca.tono, sql('SELECT tono FROM identidades_marca'));
  });
  const uploads = [];
  t.after(() => { for (const file of uploads) if (existsSync(file)) unlinkSync(file); });
  async function upload(path, field) {
    const form = new FormData();
    form.set(field, new Blob([Buffer.from('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+Yc2kAAAAASUVORK5CYII=', 'base64')], { type: 'image/png' }), 'test.png');
    const { url } = await call(path, form);
    assert.match(url, /^\.\/assets\/uploads\/[a-f0-9]{32}\.png$/);
    uploads.push(resolve('public', url));
    assert.equal((await fetch(new URL(url, base))).status, 200);
    return url;
  }
  await t.test('Avatar, logo, generación, publicación, versión y evaluación', async () => {
    assert.equal(await upload('perfil/avatar', 'avatar'), sql('SELECT avatar_url FROM usuarios'));
    assert.equal(await upload('empresa/logo', 'logo'), sql('SELECT logo_url FROM empresas'));
    assert.equal((await call('generar/configuracion')).provider, 'demo');
    const brief = { topic: 'Oferta QA', channel: 'Facebook', catalogId: ids.catalogo, audienceId: ids.publicos, campaignId: ids.campanias };
    const gen = await call('generar', brief);
    assert.equal(gen.mode, 'demo');
    assert.equal(sql('SELECT HEX(respuesta) FROM generaciones'), Buffer.from(gen.text).toString('hex').toUpperCase());
    const image = await upload('posts/imagen', 'image');
    const post = await call('posts', { ...brief, image, text: gen.text, generationId: gen.generationId }, 201);
    postId = post.postId;
    assert.equal(sql('SELECT imagen_url FROM posts'), image);
    assert.equal(Number(sql('SELECT id_generacion FROM posts')), gen.generationId);
    assert.equal((await call('posts/editar', { id: postId, text: 'Texto editado' })).version, 2);
    assert.equal(sql('SELECT texto FROM posts'), 'Texto editado');
    assert.equal(sql('SELECT COUNT(*) FROM versiones_post'), '2');
    assert.equal((await call('posts/versiones?id=' + postId)).versions.length, 2);
    await call('posts/estado', { id: postId, status: 'approved' });
    assert.equal(sql('SELECT estado FROM posts'), 'approved');
    assert.equal((await call('posts')).posts[0].status, 'approved');
    await call('evaluaciones', { postId, impresiones: 100, interacciones: 9, clics: 3, conversiones: 1 });
    assert.equal(sql('SELECT numero_version,impresiones,interacciones,clics,conversiones FROM evaluaciones'), '2\t100\t9\t3\t1');
    assert.equal((await call('evaluaciones')).items.length, 1);
  });
  await t.test('Equipo, contraseña temporal y permisos', async () => {
    const correo = 'member@example.test';
    const invite = await call('equipo', { nombre: 'Miembro', correo }, 201);
    const id = Number(sql("SELECT id_usuario FROM usuarios WHERE rol='empleado'"));
    await call('equipo/rol', { id, rol_equipo: 'analista' });
    assert.equal(sql("SELECT rol_equipo FROM usuarios WHERE rol='empleado'"), 'analista');
    await call('equipo');
    const renewed = await call('equipo/reenviar', { id });
    await call('logout', {});
    await call('login', { correo, password: invite.temporaryPassword }, 401);
    assert.equal((await call('login', { correo, password: renewed.temporaryPassword })).status, 'force_password_change');
    await call('setup-perfil', { nombre: 'Miembro listo', password: 'Team-ready-123' });
    assert.equal(sql("SELECT forzar_cambio_pass FROM usuarios WHERE rol='empleado'"), '0');
    await call('admin/configuracion', null, 403);
    await call('logout', {});
    await call('login', owner);
    await call('equipo/eliminar', { id });
    assert.equal(sql("SELECT COUNT(*) FROM usuarios WHERE rol='empleado'"), '0');
  });
  await t.test('Archivo lógico, facturación, preferencias y cuenta', async () => {
    for (const [path, table] of resources) {
      await call(path + '/archivar', { id: ids[path] });
      assert.equal(sql('SELECT activo FROM ' + table), '0');
      assert.equal((await call(path)).items.length, 0);
    }
    await call('admin/resumen-negocio');
    await call('admin/facturacion');
    const invoices = Number(sql('SELECT COUNT(*) FROM facturas_empresa'));
    await call('admin/facturacion/plan', { plan: 'empresarial', ciclo: 'anual' });
    assert.equal(sql('SELECT plan,ciclo FROM suscripciones_empresa'), 'empresarial\tanual');
    assert.equal(Number(sql('SELECT COUNT(*) FROM facturas_empresa')), invoices + 1);
    await call('admin/facturacion/pago', { titular: 'Equipo QA', ultimos4: '1234', correo_facturacion: owner.correo });
    assert.equal(sql('SELECT titular_pago FROM suscripciones_empresa'), 'Equipo QA');
    await call('admin/configuracion', { nombre_espacio: 'Espacio QA', proveedor_ia: 'demo' });
    assert.equal(sql('SELECT nombre_espacio FROM configuraciones_empresa'), 'Espacio QA');
    await call('admin/configuracion');
    await call('admin/cuenta', { nombre: 'QA actualizado', correo: owner.correo });
    assert.equal(sql('SELECT nombre FROM usuarios'), 'QA actualizado');
    await call('admin/seguridad/password', { password_actual: owner.password, password_nueva: 'Another-password-123' });
    await call('logout', {});
    await call('login', owner, 401);
    await call('login', { ...owner, password: 'Another-password-123' });
    await call('logout', {});
  });
  await t.test('Cobertura de las operaciones API registradas', () => {
    const routes = JSON.parse(execFileSync('php', ['artisan', 'route:list', '--path=api', '--json'], { env, encoding: 'utf8' }));
    for (const route of routes) assert.ok(seen.has(route.method.split('|')[0] + ' ' + route.uri), route.uri);
  });
});
