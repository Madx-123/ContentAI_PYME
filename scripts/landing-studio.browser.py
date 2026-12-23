"""Prueba del Estudio sobre Apache local con API simulada; no modifica la BD."""
import json
import os
from urllib.parse import urlparse
from playwright.sync_api import sync_playwright, expect

BASE = os.environ.get('CONTENTAI_TEST_URL', 'http://localhost/ContentAI-PYMES/public/')

with sync_playwright() as p:
    browser = p.chromium.launch(headless=True)
    page = browser.new_page(viewport={'width': 1440, 'height': 1000})
    errors = []
    modules = []
    page.on('pageerror', lambda error: errors.append(str(error)))
    page.on('request', lambda request: modules.append(request.url) if '.js' in urlparse(request.url).path else None)

    def mock_api(route):
        path = urlparse(route.request.url).path.split('/api/')[-1]
        result = {'status': 'success', 'items': [], 'versions': []}
        if path == 'session':
            result['user'] = {'name': 'Prueba', 'nombre': 'Prueba', 'rol': 'admin', 'email': 'test@example.invalid'}
        elif path == 'empresa':
            result['company'] = {'name': 'Empresa de prueba', 'sector': 'Servicios', 'tone': 'Profesional'}
        elif path == 'generar/configuracion':
            result.update(provider='demo', model='prueba')
        elif path == 'csrf-token':
            result['token'] = 'test'
        elif path == 'generar':
            result.update(text='**Headline:** Mi landing\n**Subheadline:** Una propuesta clara\n### Beneficios\nAtención personalizada', visualHeadline='Mi landing', generationId=1)
        route.fulfill(content_type='application/json', body=json.dumps(result))

    page.route('**/api/**', mock_api)
    page.goto(BASE + '#/crear')
    expect(page.locator('#tool-title')).to_have_text('Generador de textos')
    page.locator('[data-tool="landing"]').click()
    expect(page.locator('#tool-title')).to_have_text('Creador de landing page')
    expect(page.locator('#input-topic')).to_be_visible()
    expect(page.locator('#input-text')).to_be_visible()
    expect(page.locator('.st-landing')).to_be_visible()
    expect(page.locator('#channel-picker')).to_be_hidden()
    page.locator('#input-topic').fill('Promocionar mis servicios')
    page.locator('#btn-generate').click()
    expect(page.locator('.st-landing h2')).to_have_text('Mi landing')
    expect(page.locator('[data-tool="landing"]')).to_have_attribute('aria-pressed', 'true')
    expect(page.locator('#landing-preview-controls')).to_have_count(0)
    expect(page.locator('#landing-preview-dialog')).to_have_count(0)
    splitter = page.locator('#studio-splitter')
    expect(splitter).to_be_visible()
    right = page.locator('.st-right')
    landing = page.locator('.st-landing')
    initial_right = right.bounding_box()['width']
    initial_landing = landing.bounding_box()['width']
    box = splitter.bounding_box()
    cx = box['x'] + box['width'] / 2
    cy = box['y'] + box['height'] / 2
    page.mouse.move(cx, cy)
    page.mouse.down()
    page.mouse.move(cx - 220, cy, steps=5)
    page.mouse.up()
    resized_right = right.bounding_box()['width']
    resized_landing = landing.bounding_box()['width']
    assert resized_right > initial_right + 180, f'El panel derecho debe crecer al arrastrar: {initial_right} -> {resized_right}'
    assert resized_landing > initial_landing + 180, f'La landing debe ensancharse con el panel: {initial_landing} -> {resized_landing}'
    splitter.dblclick()
    reset_right = right.bounding_box()['width']
    assert abs(reset_right - initial_right) <= 4, f'Doble clic debe restablecer ancho: {initial_right} vs {reset_right}'
    splitter.focus()
    splitter.press('Shift+ArrowLeft')
    assert right.bounding_box()['width'] > reset_right + 40
    splitter.press('Enter')
    assert abs(right.bounding_box()['width'] - initial_right) <= 4
    page.locator('[data-tool="text"]').click()
    expect(page.locator('#format-grid')).to_be_visible()
    page.set_viewport_size({'width': 390, 'height': 844})
    expect(splitter).to_be_hidden()
    page.locator('[data-tool="landing"]').click()
    expect(page.locator('#input-text')).to_be_visible()
    assert any('CreatorController.js?v=' in url for url in modules), 'El controlador debe cargar su versión actual'
    app_modules = [url for url in modules if urlparse(url).path.endswith('/js/app.js')]
    assert len(app_modules) == 1, 'La entrada debe ejecutarse una sola vez'
    assert not errors, errors
    print('OK: Landing genera, el divisor redimensiona con arrastre/teclado, restablece con doble clic/Enter y se oculta en movil.')
    browser.close()
