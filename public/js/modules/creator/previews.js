import { safeImage } from '../../ui/media.js';
import { icon } from '../../ui/icons.js';
import { escapeHtml as h, initials, toHandle, textHtml } from '../../core/utils.js';

function mediaImage(image, className='social-uploaded-image') { 
  return `<img class="${className}" src="${h(image)}" alt="Imagen de la publicación">`; 
}

function fb(text, company, image) {
  return `<article class="preview-facebook" aria-label="Simulación de publicación de Facebook"><header class="social-head"><div class="facebook-avatar">${h(initials(company.name))}</div><div><b>${h(company.name)}</b><small>Ahora · Público</small></div><span class="social-more">${icon('more',20)}</span></header>
  <div class="social-copy">${textHtml(text)}</div>${image?`<div class="facebook-image has-uploaded-image">${mediaImage(image)}</div>`:`<div class="facebook-image"><div class="facebook-image-art">${icon('sparkles',36)}<strong>${h(company.name)}</strong><span>${h(company.sector)}</span></div></div>`}
  <div class="fb-metrics"><span>${icon('heart',13)} 128</span><span>12 comentarios · 5 compartidos</span></div><footer class="social-actions"><span>${icon('heart',16)} Me gusta</span><span>${icon('message',16)} Comentar</span><span>${icon('arrow',16)} Compartir</span></footer></article>`;
}

function ig(text, company, image) {
  return `<article class="preview-instagram" aria-label="Simulación de publicación de Instagram"><header class="ig-top"><span class="ig-avatar"><span>${h(initials(company.name))}</span></span><b>${h(toHandle(company.name))}</b><span class="social-more">${icon('more',20)}</span></header>
  ${image?`<div class="ig-image has-uploaded-image">${mediaImage(image)}</div>`:`<div class="ig-image"><div class="ig-image-ornament">${icon('sparkles',42)}</div><span>HISTORIA DE MARCA</span><h3>${h(company.name)}</h3><p>${h(company.sector)}</p></div>`}
  <div class="ig-controls"><span>${icon('heart',21)} ${icon('message',21)} ${icon('arrow',21)}</span>${icon('library',20)}</div>
  <div class="ig-body"><b>128 Me gusta</b><div class="ig-caption"><strong>${h(toHandle(company.name))}</strong> ${textHtml(text)}</div><small>VISTA PREVIA · CONTENTAI STUDIO</small></div></article>`;
}

function tt(text, company, image) {
  return `<article class="preview-tiktok ${image?'has-uploaded-image':''}" aria-label="Simulación de video TikTok"><div class="tt-top"><span>Siguiendo</span><strong>Para ti</strong>${icon('search',17)}</div>${image?mediaImage(image,'tt-uploaded-image'):`<div class="tt-visual"><div class="tt-big-symbol">${icon('video',52)}</div><p>${h(company.name)}</p><b>Guion visual en pantalla</b></div>`}<div class="tt-actions"><span class="tt-avatar">${h(initials(company.name))}</span><span>${icon('heart',24)}<small>1.2K</small></span><span>${icon('messagecircle',24)}<small>64</small></span><span>${icon('arrow',24)}<small>Compartir</small></span></div><div class="tt-bottom"><strong>@${h(toHandle(company.name))}</strong><div class="tt-caption">${textHtml(text)}</div><small>Audio original - ${h(company.name)}</small></div><div class="tt-bar"></div></article>`;
}

function wa(text, company, image) {
  return `<article class="preview-whatsapp" aria-label="Simulación de conversación de WhatsApp"><header class="wa-head"><span>${icon('back',17)}</span><span class="wa-avatar">${h(initials(company.name))}</span><span class="wa-contact"><strong>${h(company.name)}</strong><small>Cuenta de empresa</small></span>${icon('video',18)} ${icon('more',18)}</header>
  <div class="wa-background"><div class="wa-date">HOY</div><div class="wa-bubble">${image?mediaImage(image):''}${textHtml(text)}<small>10:42</small></div></div><footer class="wa-footer"><span>${icon('plus',18)}</span><span>Escribe un mensaje...</span><span class="wa-send">${icon('arrow',15)}</span></footer></article>`;
}

function email(text, company, image) {
  return `<article class="preview-email" aria-label="Simulación de correo electrónico"><header class="email-toolbar"><span>${icon('back',16)}</span><b>Bandeja de entrada</b><span class="social-more">${icon('more',19)}</span></header><div class="email-details"><h4>Comunicado de ${h(company.name)}</h4><span>Recibidos · Hoy</span><div class="email-sender"><span class="email-avatar">${h(initials(company.name))}</span><div><b>${h(company.name)}</b><small>contacto@${h(toHandle(company.name))}.com</small></div></div></div><div class="email-template"><div class="email-brand">${icon('mail',20)}<strong>${h(company.name)}</strong></div>${image?mediaImage(image):''}<div class="email-message">${textHtml(text)}</div><div class="email-button">Conoce más</div><small>Simulación de boletín corporativo.</small></div></article>`;
}

function adView(text, company, image, headline) {
  const art = image
    ? `<img class="social-uploaded-image" src="${h(image)}" alt="Imagen del anuncio">`
    : `<div class="st-ad-art"><strong>${h(company.name)}</strong><span>${h(company.sector)}</span></div>`;
  return `<article class="st-ad" aria-label="Simulación de anuncio publicitario"><header class="st-ad-top"><span class="facebook-avatar">${h(initials(company.name))}</span><div><b>${h(company.name)}</b><small>Patrocinado · Anuncio</small></div></header><div class="st-ad-copy">${textHtml(text)}</div>${art}<footer class="st-ad-foot"><div><small>${h(toHandle(company.name))}.com</small><b>${h(headline || company.name)}</b></div><span class="st-ad-btn">Más información</span></footer></article>`;
}

function webView(text, company, image, headline, landing) {
  const hero = image ? `<img class="social-uploaded-image" src="${h(image)}" alt="Imagen principal">` : '';
  return `<article class="st-web" aria-label="Simulación de ${landing ? 'landing page' : 'página web'}"><div class="st-web-bar"><i></i><i></i><i></i><span>${h(toHandle(company.name))}.com${landing ? '/promo' : ''}</span></div><div class="st-web-nav"><b>${h(company.name)}</b><span>Inicio · Servicios · Contacto</span></div><div class="st-web-body">${hero}<div class="st-web-text">${textHtml(text)}</div><span class="st-ad-btn">${landing ? 'Quiero información ahora' : 'Contáctanos'}</span></div></article>`;
}

/** Extrae y valida JSON estructurado de landing page (admite bloques ```json). */
export function parseLandingJson(text) {
  const raw = String(text || '').trim();
  if (!raw) return null;
  const fenced = raw.match(/```(?:json)?\s*([\s\S]*?)```/i);
  const candidate = (fenced ? fenced[1] : raw).trim();
  if (!candidate.startsWith('{') || !candidate.endsWith('}')) return null;
  try {
    const parsed = JSON.parse(candidate);
    if (!parsed || typeof parsed !== 'object' || Array.isArray(parsed)) return null;
    if (!parsed.headline && !parsed.benefits && !parsed.subheadline) return null;
    return parsed;
  } catch {
    return null;
  }
}

function safeAccent(color) {
  return /^#[0-9a-f]{6}$/i.test(String(color || '').trim()) ? String(color).trim() : '';
}

function landingFromStructured(data, company, image, headline, options = {}) {
  const themes = ['modern', 'editorial', 'corporate'];
  const requestedTheme = options.theme && options.theme !== 'auto' ? options.theme : data.theme;
  const theme = themes.includes(requestedTheme) ? requestedTheme : 'modern';
  const accent = safeAccent(options.accent);
  const styleAttr = accent ? ` style="--lp-accent:${accent}"` : '';

  const brand = company.name || 'Tu empresa';
  const sector = company.sector || '';
  const eyebrow = data.eyebrow || brand;
  const title = data.headline || headline || brand;
  const subtitle = data.subheadline || '';
  const cta = data.cta || 'Solicitar información';
  const ctaNote = data.ctaNote || '';
  const benefits = Array.isArray(data.benefits) ? data.benefits.filter(b => b && (b.title || b.description)).slice(0, 6) : [];
  const steps = Array.isArray(data.steps) ? data.steps.filter(s => s && (s.title || s.description)).slice(0, 4) : [];
  const testimonials = Array.isArray(data.testimonials) ? data.testimonials.filter(t => t && t.quote).slice(0, 3) : [];
  const faq = Array.isArray(data.faq) ? data.faq.filter(f => f && f.question && f.answer).slice(0, 6) : [];

  const heroMedia = image
    ? `<div class="lp-hero-media"><img src="${h(image)}" alt="Imagen de ${h(brand)}"></div>`
    : `<div class="lp-hero-media lp-hero-placeholder"><div><span>${h(brand)}</span><strong>${h(sector || 'Propuesta destacada')}</strong></div></div>`;

  const problemHtml = (data.problem || data.problemTitle)
    ? `<section class="lp-section lp-problem"><span class="lp-kicker">Propuesta</span>${data.problemTitle ? `<h3>${h(data.problemTitle)}</h3>` : ''}${data.problem ? `<p>${h(data.problem)}</p>` : ''}</section>`
    : '';

  const benefitsHtml = benefits.length
    ? `<section class="lp-section"><span class="lp-kicker">Beneficios clave</span><h3>Por qué elegir ${h(brand)}</h3><div class="lp-grid">${benefits.map((b, i) => `<article class="lp-card"><span class="lp-card-num">0${i + 1}</span><h4>${h(b.title || 'Beneficio')}</h4><p>${h(b.description || '')}</p></article>`).join('')}</div></section>`
    : '';

  const stepsHtml = steps.length
    ? `<section class="lp-section lp-section-alt"><span class="lp-kicker">Cómo funciona</span><h3>Empieza en ${steps.length} pasos</h3><div class="lp-steps">${steps.map((s, i) => `<div class="lp-step"><span class="lp-step-badge">${h(s.step || String(i + 1))}</span><div><h4>${h(s.title || `Paso ${i + 1}`)}</h4><p>${h(s.description || '')}</p></div></div>`).join('')}</div></section>`
    : '';

  const testimonialsHtml = testimonials.length
    ? `<section class="lp-section"><span class="lp-kicker">Confianza</span><h3>Lo que dicen nuestros clientes</h3><div class="lp-testimonials">${testimonials.map(t => `<blockquote class="lp-quote"><p>“${h(t.quote)}”</p><footer><strong>${h(t.author || 'Cliente')}</strong>${t.role ? `<span>${h(t.role)}</span>` : ''}</footer></blockquote>`).join('')}</div></section>`
    : '';

  const faqHtml = faq.length
    ? `<section class="lp-section lp-section-alt"><span class="lp-kicker">Preguntas frecuentes</span><h3>Resolvemos tus dudas</h3><div class="lp-faq">${faq.map(f => `<details><summary>${h(f.question)}</summary><p>${h(f.answer)}</p></details>`).join('')}</div></section>`
    : '';

  const closingHtml = (data.closingTitle || data.closingText)
    ? `<section class="lp-closing"><h3>${h(data.closingTitle || `Conversa con ${brand}`)}</h3>${data.closingText ? `<p>${h(data.closingText)}</p>` : ''}<button type="button" class="st-landing-cta lp-cta-light" disabled>${h(cta)}</button></section>`
    : '';

  return `<article class="st-web st-landing lp-theme-${h(theme)}"${styleAttr} aria-label="Vista previa de landing page">
    <div class="st-web-bar"><i></i><i></i><i></i><span>Vista previa · ${h(brand)} (${h(theme)})</span></div>
    <header class="st-web-nav"><b>${h(brand)}</b><nav class="lp-nav-links"><span>Beneficios</span><span>Proceso</span><span>Contacto</span></nav></header>
    <section class="lp-hero">
      <div class="lp-hero-copy">
        <span class="st-landing-eyebrow">${h(eyebrow)}</span>
        <h2>${h(title)}</h2>
        ${subtitle ? `<p class="lp-lead">${h(subtitle)}</p>` : ''}
        <div class="lp-hero-actions"><button type="button" class="st-landing-cta" disabled>${h(cta)}</button>${ctaNote ? `<small class="lp-cta-note">${h(ctaNote)}</small>` : ''}</div>
      </div>
      ${heroMedia}
    </section>
    ${problemHtml}
    ${benefitsHtml}
    ${stepsHtml}
    ${testimonialsHtml}
    ${faqHtml}
    ${closingHtml}
    <footer class="st-landing-footer"><strong>${h(brand)}</strong><small>Vista previa del diseño (${h(theme)}). Los botones no envían solicitudes.</small></footer>
  </article>`;
}

/** Vista previa según el tipo de contenido (anuncio, web, landing, correo) o canal social. */
function landingView(text, company, image, headline, options = {}) {
  const structured = parseLandingJson(text);
  if (structured) return landingFromStructured(structured, company, image, headline, options);

  const clean = value => value.replace(/\*\*/g, '').trim();
  const sections = [];
  let title = headline || company.name || 'Tu propuesta';
  let subtitle = '';
  let cta = 'Solicitar información';
  let section = { title: '', lines: [] };
  for (const raw of text.split(/\r?\n/)) {
    const line = clean(raw);
    if (!line) continue;
    const field = line.match(/^(Headline|Titular|Subheadline|Subtítulo|Botón Principal|CTA):\s*(.+)$/i);
    if (field) {
      if (/^(Headline|Titular)$/i.test(field[1])) title = field[2];
      else if (/^(Subheadline|Subtítulo)$/i.test(field[1])) subtitle = field[2];
      else cta = field[2];
      continue;
    }
    if (/^#\s+/.test(line)) { title = line.replace(/^#\s+/, ''); continue; }
    if (/^#{2,6}\s+/.test(line)) {
      if (section.title || section.lines.length) sections.push(section);
      const heading = line.replace(/^#{2,6}\s+/, '').replace(/^\[|\]$/g, '');
      section = { title: /^hero\b/i.test(heading) ? '' : heading, lines: [] };
    } else section.lines.push(line);
  }
  if (section.title || section.lines.length) sections.push(section);
  const theme = ['modern', 'editorial', 'corporate'].includes(options.theme) ? options.theme : 'modern';
  const accent = safeAccent(options.accent);
  const styleAttr = accent ? ` style="--lp-accent:${accent}"` : '';
  const body = sections.map(block => `<section class="st-landing-section">${block.title ? `<h3>${h(block.title)}</h3>` : ''}${block.lines.map(line => `<p>${h(line)}</p>`).join('')}</section>`).join('');
  return `<article class="st-web st-landing lp-theme-${h(theme)}"${styleAttr} aria-label="Vista previa de landing page">
    <div class="st-web-bar"><i></i><i></i><i></i><span>Vista previa · Landing page</span></div>
    <header class="st-web-nav"><b>${h(company.name)}</b><span>${h(company.sector || '')}</span></header>
    <section class="st-landing-hero"><span class="st-landing-eyebrow">${h(company.name)}</span><h2>${h(title)}</h2>${subtitle ? `<p>${h(subtitle)}</p>` : ''}
    <button type="button" class="st-landing-cta" disabled>${h(cta)}</button>
    ${image ? `<img src="${h(image)}" alt="Imagen de la propuesta comercial">` : ''}</section>
    ${body || '<section class="st-landing-section"><p>Escribe o genera el contenido para ver aquí tu propuesta.</p></section>'}
    <footer class="st-landing-footer"><strong>${h(company.name)}</strong><small>Vista previa del diseño. Los botones no envían solicitudes.</small></footer>
  </article>`;
}

export function previewForFormat(format, channel, text, company, imageValue = '', headline = '', options = {}) {
  const image = safeImage(imageValue);
  const data = company || { name: 'Tu empresa', sector: 'Mi negocio' };
  text = String(text || '');
  if (format === 'landing') return landingView(text, data, image, headline, options);
  if (!text.trim() && !image) return previewView(channel, text, company, imageValue);
  if (format === 'anuncio') return adView(text, data, image, headline);
  if (format === 'web' || format === 'articulo') return webView(text, data, image, headline, false);
  if (format === 'correo') return email(text, data, image);
  return previewView(channel, text, company, imageValue);
}

export function previewView(channel, text, company, imageValue='') {
  const image = safeImage(imageValue);
  text = String(text || '');
  
  if (!text.trim() && !image) {
    return `<div class="preview-empty">${icon('eye',36)}<h3>Simulador listo</h3><p>Configura tu mensaje o añade una imagen a la izquierda para previsualizar el diseño en ${h(channel)}.</p></div>`;
  }
  
  const data = company || {name:'Tu empresa', sector:'Mi negocio'};
  switch(channel) { 
    case 'Instagram': return ig(text, data, image); 
    case 'TikTok': return tt(text, data, image); 
    case 'WhatsApp': return wa(text, data, image); 
    case 'Email': return email(text, data, image); 
    default: return fb(text, data, image); 
  }
}
