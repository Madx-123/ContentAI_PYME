import { CrudPageController } from '../../shared/CrudPageController.js';
export default class CampaniasController extends CrudPageController {
  constructor(container) {
    super(container, {
      endpoint:'/campanias', newLabel:'Registrar campaña comercial',
      fields:[{name:'nombre',label:'Nombre'}, {name:'objetivo',label:'Objetivo'},
        {name:'descripcion',label:'Descripción'}, {name:'canal',label:'Canal'},
        {name:'fecha_inicio',label:'Inicio'}, {name:'fecha_fin',label:'Finalización'},
        {name:'estado',label:'Estado'}],
      previewFields:['objetivo','descripcion','canal','fecha_inicio','fecha_fin']
    });
  }
}
