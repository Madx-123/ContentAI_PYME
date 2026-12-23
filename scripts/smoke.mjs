import assert from 'node:assert/strict';
import test from 'node:test';
import { buildCopy } from '../public/js/modules/creator/engine.js';
import { previewView, previewForFormat, parseLandingJson } from '../public/js/modules/creator/previews.js';
import { escapeHtml } from '../public/js/core/utils.js';
import { ApiClient } from '../public/js/core/ApiClient.js';

const company = { name: 'Café Santa', sector: 'Cafetería', tone: 'Cercano y amigable' };

test('landing interpreta contenido estructurado y muestra el diseño vacío', () => {
  const text = '### [HERO DE LANDING PAGE]\n**Headline:** Oferta de café\n**Subheadline:** Tu pausa diaria\n**Botón Principal:** Consultar\n\n### [BENEFICIOS CLAVE]\nCafé recién tostado';
  const html = previewForFormat('landing', 'Facebook', text, company);
  assert.ok(html.includes('<h2>Oferta de café</h2>'));
  assert.ok(html.includes('<h3>BENEFICIOS CLAVE</h3>'));
  assert.ok(html.includes('Café recién tostado'));
  assert.ok(html.includes('disabled>Consultar</button>'));
  assert.ok(!html.includes('**Headline:**'));
  assert.match(previewForFormat('landing', 'Instagram', '', company), /st-landing-hero/);
});

test('landing escapa HTML y rechaza imágenes con URL de script', () => {
  const html = previewForFormat('landing', 'Facebook', '# <script>alert(1)</script>\n<img src=x onerror=alert(1)>', { name: '<b>Marca</b>' }, 'javascript:alert(1)');
  assert.ok(!html.includes('<script>'));
  assert.ok(!html.includes('<img'));
  assert.ok(html.includes('&lt;script&gt;'));
  assert.ok(html.includes('&lt;b&gt;Marca&lt;/b&gt;'));
});

test('landing renderiza JSON estructurado con temas, FAQ y escapa XSS', () => {
  const payload = JSON.stringify({
    theme: 'corporate',
    eyebrow: 'Servicios',
    headline: 'Aumenta tus ventas <script>x</script>',
    subheadline: 'Propuesta clara para PYMEs',
    cta: 'Cotizar ahora',
    benefits: [{ title: 'Rápido', description: 'Entrega el mismo día' }],
    steps: [{ step: '1', title: 'Escribe', description: 'Cuéntanos tu meta' }],
    testimonials: [{ quote: 'Excelente atención', author: 'Cliente', role: 'Comercio' }],
    faq: [{ question: '¿Tiene garantía?', answer: 'Sí, total.' }],
    closingTitle: 'Hablemos hoy',
    imageKeywords: 'office coffee team'
  });
  const fenced = '```json\n' + payload + '\n```';
  const parsed = parseLandingJson(fenced);
  assert.equal(parsed.imageKeywords, 'office coffee team');
  const html = previewForFormat('landing', 'Web', fenced, company, '', '', { theme: 'editorial', accent: '#ff5500' });
  assert.ok(html.includes('lp-theme-editorial'));
  assert.ok(html.includes('--lp-accent:#ff5500'));
  assert.ok(html.includes('&lt;script&gt;x&lt;/script&gt;'));
  assert.ok(!html.includes('<script>'));
  assert.ok(html.includes('<details><summary>¿Tiene garantía?</summary>'));
  assert.ok(html.includes('Entrega el mismo día'));
});

test('motor genera contenido contextual por plataforma', () => {
  const data = { channel: 'Facebook', objective: 'Aumentar las ventas', topic: 'Café de hoy' };
  const a = buildCopy(data, company, 0);
  const b = buildCopy(data, company, 1);
  assert.match(a, /Café de hoy/);
  assert.match(a, /Café Santa/);
  assert.notEqual(a, b);
});

test('vista previa escapa entrada HTML de usuario', () => {
  const html = previewView('Facebook', '<script>alert(1)</script>', company);
  assert.ok(!html.includes('<script>'));
  assert.ok(html.includes('&lt;script&gt;'));
  assert.equal(escapeHtml('<b>hola</b>'), '&lt;b&gt;hola&lt;/b&gt;');
});

test('cliente API construye ruta relativa y envía datos', async () => {
  const previousFetch = globalThis.fetch;
  const requests = [];
  try {
    globalThis.fetch = async (url, options) => {
      requests.push({ url, options });
      if (url.endsWith('/api/csrf-token')) {
        return { ok: true, status: 200, text: async () => '{"token":"test-token"}' };
      }
      return { ok: true, status: 200, text: async () => '{"status":"success"}' };
    };
    const result = await ApiClient.register('Ana', 'ana@example.com', 'pass123');
    assert.equal(result.status, 'success');
    const [csrf, registration] = requests;
    assert.match(csrf.url, /\/api\/csrf-token$/);
    assert.match(registration.url, /\/api\/registro$/);
    assert.equal(registration.options.credentials, 'same-origin');
    assert.equal(registration.options.headers['X-CSRF-TOKEN'], 'test-token');
    assert.equal(registration.options.body.get('correo'), 'ana@example.com');
  } finally {
    globalThis.fetch = previousFetch;
  }
});

test('cliente API reporta fallo HTTP con JSON del backend', async () => {
  const previousFetch = globalThis.fetch;
  try {
    globalThis.fetch = async () => ({ ok: false, status: 401, text: async () => '{"status":"error","message":"Sesión expirada"}' });
    await assert.rejects(() => ApiClient.getCompany(), /Sesión expirada/);
  } finally {
    globalThis.fetch = previousFetch;
  }
});
