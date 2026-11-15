import { CrudPageController } from '../../shared/CrudPageController.js';
export default class CatalogoController extends CrudPageController {
  constructor(container) {
    super(container, {
      endpoint: '/catalogo', newLabel: 'Registrar producto o servicio',
      fields: [
        {name:'tipo',label:'Tipo'}, {name:'nombre',label:'Nombre'},
        {name:'descripcion',label:'Descripción'}, {name:'caracteristicas',label:'Características'},
        {name:'beneficios',label:'Beneficios'}, {name:'precio_referencia',label:'Precio orientativo'}
      ],
      previewFields:['descripcion','caracteristicas','beneficios','precio_referencia']
    });
  }
}
