/** SVG de prueba local. No llama a un generador de imágenes mediante IA. */
export function buildVisualDataUri(promptText, style = 'dark', company = {}) {
  const clean = value => String(value || '').replace(/[<>&"']/g, '');
  const brand = clean(company.name || 'ContentAI');
  const sector = clean(company.sector || 'PYMES');
  const prompt = clean(promptText);
  // Ajustar por palabras y por ancho, sin cortar el título a mitad de palabra.
  // El ancho útil del SVG va de x=105 a x=695 (590 px).
  const ctx = typeof document !== 'undefined' ? document.createElement('canvas').getContext('2d') : null;
  if (ctx) ctx.font = '42px Georgia';
  const width = text => ctx ? ctx.measureText(text).width : [...text].length * 30;
  const lines = [];
  let current = '';
  for (const word of prompt.trim().split(/\s+/)) {
    const candidate = current ? `${current} ${word}` : word;
    if (width(candidate) <= 575) { current = candidate; continue; }
    if (current) lines.push(current);
    current = word;
  }
  if (current) lines.push(current);
  const titleLines = lines.slice(0, 3);
  if (lines.length > 3) titleLines[2] += '…';
  const palettes = {
    dark: {bg1:'#111317', bg2:'#1f242d', accent:'#d7e86b', text:'#ffffff', sub:'#9ca3af',btnBg:'#ffffff',btnInk:'#111317'},
    editorial: {bg1:'#f5f6f1',bg2:'#e9f0dc',accent:'#3767ec',text:'#111317',sub:'#525866',btnBg:'#111317',btnInk:'#ffffff'},
    Cobalt: {bg1:'#1d4ed8',bg2:'#1e3a8a',accent:'#d7e86b',text:'#ffffff',sub:'#dbeafe',btnBg:'#d7e86b',btnInk:'#111317'}
  };
  const p = palettes[style] || palettes.dark;
  const titleSvg = titleLines.map((line, i) => {
    // textLength se aplica solo cuando una palabra excepcionalmente larga no cabe.
    const fit = width(line) > 575 ? ' textLength="575" lengthAdjust="spacingAndGlyphs"' : '';
    return `<text x="105" y="${325 + i * 56}" fill="${p.text}" font-family="Georgia" font-size="42"${fit}>${line}</text>`;
  });

  const svg = `<svg xmlns="http://www.w3.org/2000/svg" width="800" height="800" viewBox="0 0 800 800">
    <defs><linearGradient id="g" x1="0" y1="0" x2="1" y2="1"><stop offset="0%" stop-color="${p.bg1}"/><stop offset="100%" stop-color="${p.bg2}"/></linearGradient></defs>
    <rect width="800" height="800" fill="url(#g)"/>
    <circle cx="690" cy="120" r="190" fill="${p.accent}" opacity="0.16"/>
    <rect x="64" y="64" width="672" height="672" rx="34" fill="none" stroke="${p.text}" stroke-opacity="0.14" stroke-width="2"/>
    <text x="105" y="145" fill="${p.accent}" font-family="Arial" font-size="21" font-weight="bold" letter-spacing="4">${brand.toUpperCase()}</text>
    ${titleSvg.join('')}
    <text x="105" y="510" fill="${p.sub}" font-family="Arial" font-size="22">${sector} · ${clean(company.city || 'Atención personalizada')}</text>
    <rect x="105" y="605" width="240" height="58" rx="29" fill="${p.btnBg}"/>
    <text x="225" y="641" text-anchor="middle" fill="${p.btnInk}" font-family="Arial" font-size="19" font-weight="bold">Conoce más →</text>
  </svg>`;
  return `data:image/svg+xml;utf8,${encodeURIComponent(svg)}`;
}
