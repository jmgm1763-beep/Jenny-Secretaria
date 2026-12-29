const M=require('./motor.js'),E=require('./ejemplos.js'),assert=require('assert');
const hoy=new Date(2026,11,29);
// unidades
assert.equal(M.numero('1.234.567,89 €'),1234567.89);assert.equal(M.numero('125.000'),125000);assert.equal(M.numero('125,000.50'),125000.5);assert.equal(M.numero('82,5 m2'),82.5);assert.equal(M.numero('n/d'),null);
assert.equal(M.provincia('', '08201',''),'Barcelona');assert.equal(M.provincia('Lérida'),'Lleida');assert.equal(M.provincia('València/Valencia'),'Valencia');
assert(Math.abs(M.tir([[0,-100],[12,115]])-.15)<1e-6);assert(Math.abs(M.tir([[0,-100],[24,132.25]])-.15)<1e-6);
assert.equal(M.itp('Cataluña',700000,'vivienda',{}),71000);assert.equal(M.itp('Cataluña',100000,'vivienda',{gran:'si'}),20000);
const cab=['Ref. Activo','Nombre deudor','DNI','Tipología','Municipio','Provincia','Superficie construida','Valor de tasación','Valor de subasta','Deuda total','Principal pendiente','Rango','Cargas previas','Fase judicial','Situación ocupacional','Vivienda habitual','Precio venta'];
const m=M.mapaColumnas(cab);assert.equal(m.ref,0);assert(!Object.values(m).includes(1)&&!Object.values(m).includes(2));for(const k of['tipo','municipio','provincia','m2','valor','valorSubasta','deuda','principal','rango','cargas','fase','ocupacion','habitual','precioPedido'])assert(k in m,k);
const act=M.filasAActivos([['Cartera X'],cab,['A1','Pepe','1X','Piso','Reus','Tarragona','90','150.000','160.000','170.000','120.000','1ª','0','Subasta señalada','Desocupado','No','60.000']],M.buscaCabecera([['Cartera X'],cab]),m);
assert.equal(act.length,1);assert.equal(act[0].fase,'subasta');assert.equal(act[0].ocupacion,'vacio');assert(!JSON.stringify(act).includes('Pepe'));
const pc=x=>(x*100).toFixed(1)+'%';
for(const a of E){const n=M.normaliza(a,0),R=M.analiza(n,null,{},hoy);
 console.log('\n'+a.ref,a.oper,a.tipo,'V',R.V,'pedido',a.precioPedido,'optimo',R.optimo,'ap',R.apertura,'suelo',Math.round(R.suelo),'nota',R.nota,R.veredicto,'TIR',pc(R.esp.tir),'x',R.esp.mult.toFixed(2),'m',R.esp.meses.toFixed(0),'ben',Math.round(R.esp.ben),'fiab',R.fiabilidad,R.tope||'','salida',R.salida?.n);
 console.log('  ',R.pts.map(p=>p[2].toFixed(1)).join(' '));
 for(const e of R.E)console.log('   ',e.n.padEnd(44),pc(e.p).padStart(6),String(e.meses).padStart(4),e.h.padEnd(6),pc(e.tir).padStart(8),e.mult.toFixed(2),Math.round(e.ben),e.bloq||'');
 // al precio óptimo sin redondear, el VAN ponderado es cero
 const s={...n,precioPedido:null},Q=M.analiza(s,null,{},hoy);if(Q.optimo>0&&!Q.suelo){const c=M.CFG;const f=Q.E.reduce((t,e)=>t+e.p*M.van(e.flujos,(e.meses<=12?c.tirC:e.meses<=36?c.tirM:c.tirL)/100),0)-Q.inv;assert(Math.abs(f)<2500,a.ref+' '+f);}
 assert(R.casos.prudente.max<=R.casos.medio.max&&R.casos.medio.max<=R.casos.optimista.max);
}
const sin=M.analiza(M.normaliza({ref:'x',tipo:'local',provincia:'Soria',m2:'90'},0),null,{},hoy);assert.equal(sin.veredicto,'Sin valorar');
console.log('\nOK');
