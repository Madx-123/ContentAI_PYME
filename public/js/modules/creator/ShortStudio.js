/** Video vertical local: tres escenas animadas, con guion IA opcional (BYOK) y fondo de imagen. */
import { ApiClient } from '../../core/ApiClient.js';
import { safeImage } from '../../ui/media.js';
import { notify } from '../../ui/toast.js';

const palettes = {
  dark: ['#111317','#252e36','#d7e86b','#ffffff'],
  editorial: ['#f5f6f1','#e4ebd9','#315bc5','#17202a'],
  Cobalt: ['#1e40af','#172554','#d7e86b','#ffffff']
};
export class ShortStudio {
  constructor(controller) {
    this.c = controller;
    this.frame = 0;
    this.recording = false;
    this.bgUrl = '';
    this.bgImage = null;
  }
  $(s) { return this.c.$(s); }
  bind() {
    this.$('#btn-short-build').addEventListener('click', () => this.build());
    this.$('#btn-short-play').addEventListener('click', () => this.frame ? this.stop() : this.play());
    this.$('#btn-short-export').addEventListener('click', () => this.export());
    ['short-hook','short-benefit','short-cta','short-style','short-duration'].forEach(id => this.$('#'+id).addEventListener('input', () => { if (!this.recording) { this.stop(); this.draw(0); } }));
  }
  parseShortJson(text) {
    const raw = String(text || '').trim();
    const fenced = raw.match(/```(?:json)?\s*([\s\S]*?)```/i);
    const candidate = (fenced ? fenced[1] : raw).trim();
    if (!candidate.startsWith('{') || !candidate.endsWith('}')) return null;
    try {
      const parsed = JSON.parse(candidate);
      return parsed && (parsed.hook || parsed.benefit || parsed.cta) ? parsed : null;
    } catch { return null; }
  }
  async build() {
    this.stop();
    const btn = this.$('#btn-short-build');
    const item = this.c.selectedItem();
    const original = btn.textContent;
    btn.disabled = true;
    btn.textContent = 'Generando guion…';
    try {
      const brief = this.c.brief ? {
        topic: this.$('#input-topic')?.value.trim() || `Mini short promocionando ${item?.nombre || this.c.company.name}`,
        instructions: this.$('#input-instructions')?.value.trim() || '',
        objective: this.$('#input-objective')?.value || 'Aumentar las ventas',
        channel: 'TikTok',
        format: 'short',
        catalogId: this.c.target === 'producto' || this.c.target === 'servicio' ? (this.$('#input-target-item')?.value || '') : '',
        audienceId: this.$('#input-audience')?.value || '',
        campaignId: this.c.target === 'campania' ? (this.$('#input-target-item')?.value || this.$('#input-campaign')?.value || '') : (this.$('#input-campaign')?.value || ''),
        variant: this.c.variant || 0
      } : null;
      const res = await ApiClient.generate(brief);
      const data = this.parseShortJson(res.text);
      if (data) {
        this.$('#short-hook').value = String(data.hook || `Descubre ${item?.nombre || this.c.company.name}`).slice(0, 100);
        this.$('#short-benefit').value = String(data.benefit || item?.beneficios || 'Conoce nuestra propuesta comercial.').slice(0, 120);
        this.$('#short-cta').value = String(data.cta || 'Escríbenos y conoce más').slice(0, 100);
        if (data.style && palettes[data.style]) this.$('#short-style').value = data.style;
        const queryInput = this.$('#media-search-query');
        if (data.imageKeywords && queryInput) queryInput.value = String(data.imageKeywords).slice(0, 120);
        this.status(`Guion creado (${res.mode === 'demo' ? 'Motor Contextual' : String(res.mode).toUpperCase()}). Puedes editar las tres escenas.`);
      } else {
        throw new Error('fallback');
      }
    } catch {
      this.$('#short-hook').value = `Descubre ${item?.nombre || this.c.company.name}`.slice(0,100);
      this.$('#short-benefit').value = String(item?.beneficios || item?.descripcion || 'Conoce nuestra propuesta comercial.').slice(0,120);
      this.$('#short-cta').value = 'Escríbenos y conoce más'.slice(0,100);
      this.status('Guion creado con plantilla local. Puedes editar las tres escenas.');
    } finally {
      btn.disabled = false;
      btn.textContent = original;
    }
    this.draw(0);
  }
  syncBackgroundImage() {
    const url = safeImage(this.c.image || '');
    if (url === this.bgUrl) return;
    this.bgUrl = url;
    this.bgImage = null;
    if (!url) return;
    const img = new Image();
    img.crossOrigin = 'anonymous';
    img.onload = () => {
      if (this.bgUrl === url) {
        this.bgImage = img;
        if (!this.frame && !this.recording) this.draw(0);
      }
    };
    img.src = url;
  }
  status(text) { const status = this.$('#short-status'); if(status) status.textContent = text; }
  duration() { return Number(this.$('#short-duration').value); }
  scenes() { return ['short-hook','short-benefit','short-cta'].map(id => this.$('#'+id).value.trim()); }
  valid() { if (this.scenes().every(Boolean)) return true; notify('Completa las tres escenas o crea un guion.', 'error'); return false; }
  draw(seconds) {
    const canvas = this.$('#short-canvas');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    if (!ctx) return;
    this.syncBackgroundImage();
    const duration = this.duration(), index = Math.min(2, Math.floor(seconds / (duration/3)));
    const progress = Math.min(1, Math.max(0, (seconds % (duration/3)) / .45));
    const [bg, bg2, accent, ink] = palettes[this.$('#short-style').value] || palettes.dark;
    const gradient = ctx.createLinearGradient(0,0,540,960); gradient.addColorStop(0,bg); gradient.addColorStop(1,bg2);
    ctx.fillStyle=gradient; ctx.fillRect(0,0,540,960);
    if (this.bgImage) {
      const ratio = Math.max(540 / this.bgImage.width, 960 / this.bgImage.height);
      const w = this.bgImage.width * ratio;
      const h = this.bgImage.height * ratio;
      ctx.save();
      ctx.globalAlpha = 0.42;
      ctx.drawImage(this.bgImage, (540 - w) / 2, (960 - h) / 2, w, h);
      ctx.restore();
      const scrim = ctx.createLinearGradient(0,0,0,960);
      scrim.addColorStop(0, 'rgba(15,23,42,0.55)');
      scrim.addColorStop(0.5, 'rgba(15,23,42,0.45)');
      scrim.addColorStop(1, 'rgba(15,23,42,0.72)');
      ctx.fillStyle = scrim;
      ctx.fillRect(0,0,540,960);
    }
    ctx.globalAlpha=.15; ctx.fillStyle=accent; ctx.beginPath(); ctx.arc(480,100+seconds*4,180,0,Math.PI*2); ctx.fill(); ctx.globalAlpha=1;
    ctx.strokeStyle=accent; ctx.lineWidth=2; ctx.strokeRect(28,28,484,904);
    ctx.textAlign='center'; ctx.fillStyle=accent; ctx.font='bold 22px Arial'; ctx.fillText(String(this.c.company?.name || 'ContentAI').slice(0,45),270,115,450);
    ctx.font='bold 20px Arial'; ctx.fillText(['01 · GANCHO','02 · BENEFICIO','03 · ACCIÓN'][index],270,270);
    const value = this.scenes()[index] || 'Crea tu guion para comenzar';
    ctx.font='bold 42px Arial';
    let lines=[], line='';
    for(const word of value.split(/\s+/)) { const next = line ? line+' '+word : word; if(line && ctx.measureText(next).width>440) { lines.push(line); line=word; } else line=next; }
    if(line) lines.push(line);
    if(lines.length>7) lines = [...lines.slice(0,6), lines[6]+'…'];
    ctx.fillStyle=this.bgImage ? '#ffffff' : ink; ctx.globalAlpha=seconds===0 ? 1 : Math.max(.1,progress);
    lines.forEach((text,i)=>ctx.fillText(text,270,465-(lines.length-1)*26+i*52+18*(1-progress),440));
    ctx.globalAlpha=1; ctx.fillStyle=accent; ctx.font='20px Arial'; ctx.fillText('CONTENTAI · MINI SHORT',270,850);
    ctx.globalAlpha=.25;ctx.fillRect(52,885,436,6);ctx.globalAlpha=1;ctx.fillRect(52,885,436*Math.min(1,seconds/duration),6);
  }
  stop() { if (this.recording) { if (this.recorder && this.recorder.state !== 'inactive') this.recorder.stop(); return; } cancelAnimationFrame(this.frame); this.frame=0; }
  play() {
    if (this.recording || !this.valid()) return;
    this.stop(); const start=performance.now(); this.status('Reproduciendo vista previa…');
    const tick=now=>{ if(!this.$('#short-canvas')?.isConnected || this.c.tool!=='short') {this.stop();return;} const t=(now-start)/1000; this.draw(Math.min(t,this.duration()-.001)); if(t<this.duration()) this.frame=requestAnimationFrame(tick); else {this.frame=0;this.status('Reproducción terminada.');} };
    this.frame=requestAnimationFrame(tick);
  }
  export() {
    if(this.recording || !this.valid()) return;
    const canvas=this.$('#short-canvas');
    if(!canvas.captureStream || typeof MediaRecorder==='undefined') { notify('Este navegador no admite exportar video. Prueba Chrome o Edge.', 'error');return; }
    this.stop();
    let stream, recorder;
    try { stream=canvas.captureStream(30); const type=['video/webm;codecs=vp9','video/webm;codecs=vp8','video/webm'].find(x=>MediaRecorder.isTypeSupported(x)); if(!type) throw Error('WebM no disponible'); recorder=new MediaRecorder(stream,{mimeType:type}); } catch(e){stream?.getTracks().forEach(t=>t.stop());notify(e.message,'error');return;}
    this.recording=true;this.recorder=recorder;
    const controls=this.c.container.querySelectorAll('[data-tool], [data-tool-view~="short"] button, #short-duration, #short-style, #short-hook, #short-benefit, #short-cta');
    controls.forEach(x=>x.disabled=true);
    const chunks=[];let complete=false, failed=false;
    const cleanup=()=>{cancelAnimationFrame(this.frame);this.frame=0;stream.getTracks().forEach(t=>t.stop());this.recording=false;this.recorder=null;controls.forEach(x=>x.disabled=false);};
    recorder.ondataavailable=e=>{if(e.data.size)chunks.push(e.data);};
    recorder.onerror=()=>{failed=true; if(recorder.state!=='inactive')recorder.stop();else cleanup();this.status('No se pudo exportar el video.');};
    recorder.onstop=()=>{cleanup(); if(!complete||failed){this.status('Exportación cancelada o incompleta.');return;} const url=URL.createObjectURL(new Blob(chunks,{type:'video/webm'}));const a=document.createElement('a');a.href=url;a.download='contentai-mini-short.webm';a.click();setTimeout(()=>URL.revokeObjectURL(url),30000);this.status('Video exportado en formato WebM.');};
    try { this.draw(0);recorder.start(); } catch(e){cleanup();this.status('No se pudo iniciar la exportación.');return;}
    const start=performance.now(),duration=this.duration();
    const tick=now=>{if(!canvas.isConnected){if(recorder.state!=='inactive')recorder.stop();return;}const t=(now-start)/1000;this.draw(Math.min(t,duration-.001));this.status(`Exportando video: ${Math.min(100,Math.round(t/duration*100))}%`);if(t<duration)this.frame=requestAnimationFrame(tick);else{complete=true;if(recorder.state!=='inactive')recorder.stop();}};
    this.frame=requestAnimationFrame(tick);
  }
}
