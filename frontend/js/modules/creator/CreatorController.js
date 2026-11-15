import { appRouter } from '../../app.js';
import { ApiClient } from '../../core/ApiClient.js';
import { escapeHtml as h, toHandle } from '../../core/utils.js';
import { notify } from '../../ui/toast.js';
import { buildCopy } from './engine.js';
import { previewView } from './previews.js';
import { buildVisualDataUri } from './visualBuilder.js';

export default class CreatorController {
  constructor(container) {
    this.container = container;
    this.companyData = null;
    this.currentChannel = 'Facebook';
    this.variantCount = 0;
    this.generationId = null;
    this.generatedVariants = null;
    this.currentImage = '';
    this.currentImagePrompt = '';
    this.currentImageStyle = 'dark';

    this.init();
  }

  async init() {
    try {
      const response = await ApiClient.request('/empresa', 'GET');
      if (!response.company) {
        notify('Primero debes configurar los datos de tu empresa.', 'info');
        appRouter.navigate('/onboarding');
        return;
      }

      this.companyData = response.company;
      this.container.querySelector('#display-tone').textContent = this.companyData.tone;
      await this.loadContextOptions();

      this.bindEvents();
      this.updateCounters();
      this.renderVariantsComparison();
      this.updatePreview();
    } catch (error) {
      console.error('Error al cargar datos del estudio IA:', error);
    }
  }

  async loadContextOptions() {
    const fill = (selector, rows, label) => {
      const select = this.container.querySelector(selector);
      select.replaceChildren(select.options[0]);
      rows.forEach(item => {
        const option = document.createElement('option');
        option.value = item.id;
        option.textContent = label(item);
        select.append(option);
      });
    };
    try {
      const [catalog, audiences, campaigns, mode] = await Promise.all([
        ApiClient.getCatalog(), ApiClient.getAudiences(), ApiClient.getCampaigns(),
        ApiClient.request('/generar/configuracion')
      ]);
      fill('#input-catalog', catalog.items || [], item => `${item.tipo === 'servicio' ? 'Servicio' : 'Producto'} · ${item.nombre}`);
      fill('#input-audience', audiences.items || [], item => item.nombre);
      fill('#input-campaign', campaigns.items || [], item => item.nombre);
      this.container.querySelector('#generator-mode').textContent = mode.provider === 'demo'
        ? 'Modo demostración: se usarán plantillas contextualizadas. Configura OPENAI_API_KEY en el servidor para activar IA real.'
        : 'Generación mediante IA habilitada. Los datos registrados de tu negocio servirán de contexto.';
    } catch (error) { notify('No se pudo cargar todo el contexto: ' + error.message,'error'); }
  }

  currentBrief(variant = 0) {
    const topicInput = this.container.querySelector('#input-topic');
    if (!topicInput.value.trim()) {
      topicInput.value = `Conoce la propuesta de ${this.companyData.name}: ${this.companyData.offer}`;
      this.updateCounters();
    }
    return {
      topic: topicInput.value, objective: this.container.querySelector('#input-objective').value,
      channel: this.currentChannel, format: this.container.querySelector('#input-format').value,
      catalogId: this.container.querySelector('#input-catalog').value,
      audienceId: this.container.querySelector('#input-audience').value,
      campaignId: this.container.querySelector('#input-campaign').value,
      variant
    };
  }

  async requestVariants() {
    const button = this.container.querySelector('#btn-quick-variants');
    const refresh = this.container.querySelector('#btn-refresh-variants');
    button.disabled = refresh.disabled = true;
    try {
      const result = await Promise.all([0, 1, 2].map(i => ApiClient.generate(this.currentBrief(this.variantCount + i))));
      this.generatedVariants = result;
      this.renderVariantsComparison(result);
      this.switchPanel('panel-variants');
      notify('Tres propuestas generadas con el contexto empresarial.', 'success');
    } catch (error) { notify('No se pudieron generar las variantes: ' + error.message, 'error'); }
    finally { button.disabled = refresh.disabled = false; }
  }

  switchPanel(panelId) {
    this.container.querySelectorAll('.ws-tool-btn').forEach(btn => {
      btn.classList.toggle('active', btn.dataset.panelTarget === panelId);
    });
    this.container.querySelectorAll('.ws-panel').forEach(panel => {
      panel.classList.toggle('active', panel.id === panelId);
    });
    if (panelId === 'panel-variants') {
      this.renderVariantsComparison(this.generatedVariants);
    }
  }

  bindEvents() {
    // 1. Menú de navegación izquierdo del Estudio (4 módulos)
    this.container.querySelectorAll('.ws-tool-btn').forEach(btn => {
      btn.addEventListener('click', () => this.switchPanel(btn.dataset.panelTarget));
    });

    // 2. Selector superior de plataforma
    this.container.querySelectorAll('#channel-picker .platform-button').forEach(btn => {
      btn.addEventListener('click', (e) => {
        this.container.querySelectorAll('#channel-picker .platform-button').forEach(b => b.classList.remove('active'));
        e.currentTarget.classList.add('active');
        this.currentChannel = e.currentTarget.dataset.channel;
        this.container.querySelector('#preview-active-channel').textContent = this.currentChannel;
        this.generatedVariants = null;
        this.renderVariantsComparison();
        this.updatePreview();
      });
    });

    // 3. Plantillas rápidas de inspiración
    this.container.querySelectorAll('[data-idea]').forEach(chip => {
      chip.addEventListener('click', () => {
        this.container.querySelector('#input-topic').value = chip.dataset.idea;
        this.updateCounters();
        this.generateText();
      });
    });

    // 4. Generar copy principal y abrir comparador A/B/C
    this.container.querySelector('#btn-generate').addEventListener('click', () => this.generateText());
    this.container.querySelector('#btn-quick-variants').addEventListener('click', () => this.requestVariants());
    this.container.querySelector('#btn-refresh-variants').addEventListener('click', () => {
      this.variantCount += 3;
      this.requestVariants();
    });

    // 5. Utilidades del editor en vivo
    const inputText = this.container.querySelector('#input-text');
    const inputTopic = this.container.querySelector('#input-topic');

    inputText.addEventListener('input', () => {
      this.updateCounters();
      this.updatePreview();
    });

    inputTopic.addEventListener('input', () => this.updateCounters());

    this.container.querySelector('#btn-variant').addEventListener('click', () => {
      this.variantCount++;
      this.generateText();
    });

    this.container.querySelector('#btn-clear').addEventListener('click', () => {
      inputText.value = '';
      this.generationId = null;
      this.updateCounters();
      this.updatePreview();
    });

    this.container.querySelector('#btn-copy').addEventListener('click', async () => {
      const value = inputText.value;
      if (!value.trim()) {
        notify('No hay texto para copiar.', 'error');
        return;
      }
      try {
        await navigator.clipboard.writeText(value);
        notify('Texto copiado al portapapeles.', 'success');
      } catch {
        inputText.select();
        notify('Texto seleccionado; presiona Ctrl+C para copiar.', 'info');
      }
    });

    // 6. Botones de formato funcionales (Negrita, Hashtags, CTA)
    this.container.querySelector('#btn-insert-bold').addEventListener('click', () => {
      const start = inputText.selectionStart;
      const end = inputText.selectionEnd;
      const val = inputText.value;
      if (start !== end) {
        const selected = val.substring(start, end);
        inputText.value = val.substring(0, start) + `**${selected}**` + val.substring(end);
      } else {
        inputText.value = val + (val ? '\n' : '') + '**Texto destacado**';
      }
      this.updateCounters();
      this.updatePreview();
    });

    this.container.querySelector('#btn-insert-tags').addEventListener('click', () => {
      const handle = toHandle(this.companyData?.name || 'MiNegocio');
      const sectorTag = toHandle(this.companyData?.sector || 'PYMES');
      const tags = `\n\n#${handle} #${sectorTag} #Calidad #NegocioLocal`;
      if (!inputText.value.includes(`#${handle}`)) {
        inputText.value = inputText.value.trimEnd() + tags;
        this.updateCounters();
        this.updatePreview();
        notify('Hashtags de marca añadidos.', 'success');
      } else {
        notify('Los hashtags de tu marca ya están en el texto.', 'info');
      }
    });

    this.container.querySelector('#btn-insert-cta').addEventListener('click', () => {
      const cta = `\n\nEscríbenos por mensaje directo para brindarte atención personalizada.`;
      inputText.value = inputText.value.trimEnd() + cta;
      this.updateCounters();
      this.updatePreview();
      notify('Llamada a la acción insertada.', 'success');
    });

    // 7. Estudio de Imagen IA: Estilos, Generador SVG y Subida Local
    this.container.querySelectorAll('[data-img-style]').forEach(btn => {
      btn.addEventListener('click', () => {
        this.container.querySelectorAll('[data-img-style]').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        this.currentImageStyle = btn.dataset.imgStyle;
        if (this.currentImage.startsWith('data:image/svg+xml')) {
          const promptText = this.container.querySelector('#input-image-prompt').value.trim() || this.companyData.name;
          this.currentImage = buildVisualDataUri(promptText, this.currentImageStyle, this.companyData);
          this.updatePreview();
        }
      });
    });

    const promptInput = this.container.querySelector('#input-image-prompt');
    const removeImgBtn = this.container.querySelector('#btn-remove-image');

    this.container.querySelector('#btn-generate-image').addEventListener('click', () => {
      const promptText = promptInput.value.trim() || this.container.querySelector('#input-topic').value.trim() || this.companyData.offer || this.companyData.name;
      this.currentImagePrompt = promptText;
      this.currentImage = buildVisualDataUri(promptText, this.currentImageStyle, this.companyData);
      removeImgBtn.style.display = 'inline-flex';
      this.updatePreview();
      notify('Simulación visual generada (no es una imagen creada por IA).', 'info');
    });

    this.container.querySelectorAll('[data-preset]').forEach(btn => {
      btn.addEventListener('click', () => {
        const preset = btn.dataset.preset;
        if (preset === 'editorial') {
          this.currentImage = './assets/images/cafe-editorial.jpg';
          this.currentImagePrompt = 'Fotografía editorial de producto';
        } else {
          this.currentImage = './assets/images/community.svg';
          this.currentImagePrompt = 'Arte gráfico de comunidad';
        }
        promptInput.value = this.currentImagePrompt;
        removeImgBtn.style.display = 'inline-flex';
        this.updatePreview();
        notify('Imagen aplicada al simulador.', 'success');
      });
    });

    this.container.querySelector('#input-upload-image').addEventListener('change', async (event) => {
      const file = event.target.files?.[0];
      if (!file) return;
      try {
        const response = await ApiClient.request('/posts/imagen','POST',{image:file});
        this.currentImage = response.url;
        this.currentImagePrompt = `Imagen subida: ${file.name}`;
        removeImgBtn.style.display = 'inline-flex';
        this.updatePreview();
        notify('Fotografía almacenada y aplicada a la publicación.','success');
      } catch (error) { notify(error.message,'error'); }
    });

    removeImgBtn.addEventListener('click', () => {
      this.currentImage = '';
      this.currentImagePrompt = '';
      removeImgBtn.style.display = 'none';
      this.updatePreview();
      notify('Imagen removida de la publicación.', 'info');
    });

    // 8. Transformaciones rápidas en el Módulo 04 (Editor Avanzado)
    this.container.querySelectorAll('[data-transform]').forEach(btn => {
      btn.addEventListener('click', () => {
        const mode = btn.dataset.transform;
        const topic = this.container.querySelector('#input-topic').value.trim() || this.companyData.offer;
        const brand = this.companyData.name;
        const handle = toHandle(brand);

        if (mode === 'directo') {
          inputText.value = `**${topic}**\n\nEn ${brand} tenemos todo listo para atenderte con la calidad que buscas.\n\nEscríbenos hoy mismo.\n\n#${handle} #PYMES`;
        } else if (mode === 'storytelling') {
          inputText.value = `Cada detalle cuenta cuando pensamos en nuestros clientes.\n\n**${topic}**\n\nEn ${brand} trabajamos cada día para ofrecerte ${this.companyData.differentiator || 'una experiencia única'}. Cuéntanos en los comentarios qué te parece.\n\n#${handle} #Comunidad`;
        } else {
          inputText.value = `Disponibilidad limitada en ${brand}.\n\n**${topic}**\n\nReserva o solicita más información enviándonos un mensaje directo ahora.\n\n#${handle} #Promocion`;
        }
        this.updateCounters();
        this.updatePreview();
        this.switchPanel('panel-copy');
        notify('Estructura de texto aplicada.', 'success');
      });
    });

    // 9. Guardar en Base de Datos
    this.container.querySelector('#btn-save-draft').addEventListener('click', () => this.savePost('draft'));
    this.container.querySelector('#btn-save-approved').addEventListener('click', () => this.savePost('approved'));
  }

  renderVariantsComparison(generated = null) {
    const container = this.container.querySelector('#variants-list-container');
    if (!container || !this.companyData) return;

    const topic = this.container.querySelector('#input-topic').value.trim() || `Conoce lo mejor de ${this.companyData.name}: ${this.companyData.offer}`;
    const objective = this.container.querySelector('#input-objective').value;

    const labels = [
      { badge: 'VARIANTE A · COMERCIAL', desc: 'Equilibrio entre presentación y llamada a la acción' },
      { badge: 'VARIANTE B · DINÁMICA', desc: 'Enfoque directo para captar la atención rápido' },
      { badge: 'VARIANTE C · CERCANA', desc: 'Centrada en la propuesta de valor de tu negocio' }
    ];

    const localVariants = [
      buildCopy({ channel: this.currentChannel, objective, topic }, this.companyData, this.variantCount),
      buildCopy({ channel: this.currentChannel, objective, topic }, this.companyData, this.variantCount + 1),
      `**${topic}**\n\nEn ${this.companyData.name} nos enfocamos en brindarte ${this.companyData.differentiator || this.companyData.offer}.\n\nContáctanos para asesorarte hoy mismo.\n\n#${toHandle(this.companyData.name)} #PYMES`
    ];

    const variants = generated ? generated.map(item => item.text) : localVariants;
    container.innerHTML = variants.map((vText, idx) => `
      <article class="ws-variant-card">
        <div class="ws-variant-top">
          <span>${labels[idx].badge}</span>
          <small>${labels[idx].desc}</small>
        </div>
        <pre class="ws-variant-body">${h(vText)}</pre>
        <button type="button" class="ws-use-variant-btn" data-variant-index="${idx}">
          Usar esta propuesta en el editor →
        </button>
      </article>
    `).join('');

    container.querySelectorAll('.ws-use-variant-btn').forEach(btn => {
      btn.addEventListener('click', () => {
        const idx = Number(btn.dataset.variantIndex);
        this.container.querySelector('#input-text').value = variants[idx];
        this.generationId = generated?.[idx]?.generationId || null;
        this.updateCounters();
        this.updatePreview();
        this.switchPanel('panel-copy');
        notify(`Variante ${['A', 'B', 'C'][idx]} enviada al editor.`, 'success');
      });
    });
  }

  updateCounters() {
    const topic = this.container.querySelector('#input-topic')?.value || '';
    const text = this.container.querySelector('#input-text')?.value || '';
    const words = text.trim() ? text.trim().split(/\s+/).length : 0;

    const topicCounter = this.container.querySelector('#topic-counter');
    if (topicCounter) topicCounter.textContent = `${topic.length} / 500`;

    const wordCounter = this.container.querySelector('#word-counter');
    if (wordCounter) wordCounter.textContent = `${words} palabras · ${text.length} caracteres`;
  }

  async generateText() {
    const button = this.container.querySelector('#btn-generate');
    button.disabled = true;
    try {
      const response = await ApiClient.generate(this.currentBrief(this.variantCount));
      this.generationId = response.generationId;
      this.container.querySelector('#input-text').value = response.text;
      this.container.querySelector('#generator-mode').textContent = response.mode === 'demo'
        ? 'Resultado de demostración con datos del negocio; no proviene de un modelo de IA.'
        : `Contenido generado mediante ${response.model}. Revisa los datos antes de aprobar.`;
      this.updateCounters();
      this.updatePreview();
      notify(response.mode === 'demo' ? 'Propuesta contextualizada de demostración.' : 'Contenido generado con IA.', 'success');
    } catch (error) { notify('Error al generar: ' + error.message,'error'); }
    finally { button.disabled = false; }
  }

  updatePreview() {
    const text = this.container.querySelector('#input-text').value;
    const previewContainer = this.container.querySelector('#live-preview');
    previewContainer.innerHTML = previewView(this.currentChannel, text, this.companyData, this.currentImage);
  }

  async savePost(status) {
    const text = this.container.querySelector('#input-text').value;
    const topic = this.container.querySelector('#input-topic').value || 'Publicación comercial';
    const objective = this.container.querySelector('#input-objective').value;

    if (!text.trim()) {
      notify('Genera o redacta un texto antes de guardar.', 'error');
      return;
    }

    const payload = {
      channel: this.currentChannel,
      objective,
      topic,
      text,
      image: this.currentImage,
      imagePrompt: this.currentImagePrompt,
      format: this.container.querySelector('#input-format').value,
      catalogId: this.container.querySelector('#input-catalog').value,
      audienceId: this.container.querySelector('#input-audience').value,
      campaignId: this.container.querySelector('#input-campaign').value,
      generationId: this.generationId,
      status
    };

    try {
      await ApiClient.request('/posts', 'POST', payload);
      notify(status === 'approved' ? 'Publicación aprobada y guardada.' : 'Borrador guardado en biblioteca.', 'success');
      appRouter.navigate('/biblioteca');
    } catch (error) {
      notify('Error al guardar: ' + error.message, 'error');
    }
  }
}