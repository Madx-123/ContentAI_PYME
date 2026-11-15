import { CrudPageController } from '../../shared/CrudPageController.js';
export default class PublicosController extends CrudPageController {
  constructor(container) {
    super(container, {
      endpoint:'/publicos', newLabel:'Registrar segmento de clientes',
      fields:[{name:'nombre',label:'Segmento'}, {name:'descripcion',label:'Descripción'},
        {name:'necesidades',label:'Necesidades'}, {name:'canales',label:'Canales'}],
      previewFields:['descripcion','necesidades','canales']
    });
  }
}
