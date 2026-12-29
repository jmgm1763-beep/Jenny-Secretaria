/* Exportaciones: Excel y PDF firmados. Las librerías se cargan solo al usarlas. */
const Informes = (() => {
const M = Motor, FIRMA = ['Josep M Gonzalez','Consultor Inmobiliario','+34 696 94 55 85'];
const LIB = { xlsx:'https://cdn.jsdelivr.net/npm/@e965/xlsx@0.20.3/dist/xlsx.full.min.js', pdfjs:'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js',
  jspdf:'https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js', tabla:'https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js' }, hechas = {};
const carga = k => hechas[k] ||= new Promise((ok, no) => { const s = document.createElement('script'); s.src = LIB[k]; s.onload = ok; s.onerror = () => { delete hechas[k]; no(new Error('No se ha podido cargar un componente. Compruebe la conexión.')); }; document.head.append(s); });
const pc = x => x == null ? '–' : (x * 100).toLocaleString('es-ES', { maximumFractionDigits: 1, minimumFractionDigits: 1 }) + '\u00a0%';
const mu = x => x.toLocaleString('es-ES', { maximumFractionDigits: 2, minimumFractionDigits: 2 }) + 'x';
const lugar = a => [a.municipio, a.provincia].filter((x,i,l) => x && l.indexOf(x) === i).join(', ');
const nota = R => R.nota == null ? '–' : R.nota.toLocaleString('es-ES', { minimumFractionDigits: 1 });
const lim = s => String(s).replace(/[^\u0000-\u00ff€–]/g, ' ');

async function excel(L) {
  await carga('xlsx');
  const seg = v => typeof v === 'string' && /^[=+\-@]/.test(v) ? "'" + v : v;
  const f = [['Puesto','Nota','Veredicto','Referencia','Operación','Tipo','Municipio','Provincia','Valor de mercado','Fuente del valor','Precio pedido','Oferta inicial','Precio óptimo','TIR esperada','Múltiplo','Beneficio esperado','Meses','Mejor salida','Plazo','Salida corto','TIR corto','Salida medio','TIR medio','Salida largo','TIR largo','Fiabilidad','Datos pendientes','Avisos']];
  L.forEach((R,i) => { const a = R.a, p = R.plazos || {}, h = k => p[k] ? [p[k].n, p[k].tir] : ['', '']; f.push([i + 1, R.nota ?? '', R.veredicto, a.ref, M.OPER[a.oper], M.TIPOS[a.tipo] || '', a.municipio || '', a.provincia || '', R.V || '', R.val.fuente || '', a.precioPedido || '', R.apertura ?? '', R.optimo ?? '', R.esp?.tir ?? '', R.esp?.mult ?? '', R.esp?.ben ?? '', R.esp ? Math.round(R.esp.meses) : '', R.salida?.n || '', R.salida?.h || '', ...h('corto'), ...h('medio'), ...h('largo'), R.fiabilidad || '', (R.falta || R.pendientes || []).join('; '), R.avisos.map(x => x.t).join(' | ')].map(seg)); });
  f.push([], [FIRMA.join(' · ')]);
  const w = XLSX.utils.aoa_to_sheet(f); w['!cols'] = f[0].map((x,i) => ({ wch: i > 25 ? 60 : Math.max(12, x.length + 2) }));
  for (let r = 1; r <= L.length; r++) for (const [c,z] of [[8,'#,##0 €'],[10,'#,##0 €'],[11,'#,##0 €'],[12,'#,##0 €'],[15,'#,##0 €'],[13,'0.0%'],[20,'0.0%'],[22,'0.0%'],[24,'0.0%'],[14,'0.00']]) { const q = w[XLSX.utils.encode_cell({ r, c })]; if (q && q.t === 'n') q.z = z; }
  w['!autofilter'] = { ref: XLSX.utils.encode_range({ s: { r: 0, c: 0 }, e: { r: L.length, c: f[0].length - 1 } }) };
  const b = XLSX.utils.book_new(); XLSX.utils.book_append_sheet(b, w, 'Clasificación'); return XLSX.write(b, { type: 'array', bookType: 'xlsx' });
}
async function plantilla() {
  await carga('xlsx');
  const c = ['Referencia','Operación','Tipo de activo','Municipio','Provincia','Código postal','Superficie m2','Valor de mercado','Valor de subasta','Deuda total','Principal pendiente','Responsabilidad hipotecaria','Rango hipoteca','Cargas previas','Fase judicial','Ocupación','Vivienda habitual','Deudor vulnerable','Conservación','Precio pedido'];
  const b = XLSX.utils.book_new(), w = XLSX.utils.aoa_to_sheet([c, ['EJ-01','NPL','Vivienda','Sabadell','Barcelona','08201',82,205000,198000,231000,172000,240000,1,0,'Subasta señalada','Vacío','No','No','Bueno',98000]]); w['!cols'] = c.map(x => ({ wch: x.length + 4 }));
  XLSX.utils.book_append_sheet(b, w, 'Activos');
  XLSX.utils.book_append_sheet(b, XLSX.utils.aoa_to_sheet([['Columna','Valores admitidos'],['Operación','NPL, CDR (cesión de remate), REO'],['Tipo de activo',Object.values(M.TIPOS).join(', ')],['Fase judicial',Object.values(M.FASES).join(', ')],['Ocupación',Object.values(M.OCUP).join(', ')],['Conservación','Bueno, A reformar'],['Vivienda habitual y Deudor vulnerable','Sí, No'],['Importante','No incluya nombres, DNI ni direcciones de deudores. Deje en blanco lo que no sepa.']]), 'Instrucciones');
  return XLSX.write(b, { type: 'array', bookType: 'xlsx' });
}

/* ---------- PDF ---------- */
const V = [0,70,60], LI = [230,245,200], T = [16,32,28], S = [80,98,93];
async function nuevoPdf(o) { await carga('jspdf'); await carga('tabla'); return new jspdf.jsPDF({ unit: 'mm', format: 'a4', orientation: o }); }
function cabecera(d, tit, sub) { const w = d.internal.pageSize.getWidth(); d.setFillColor(...V).rect(0,0,w,34,'F'); d.setTextColor(255).setFont('helvetica','bold').setFontSize(19).text(lim(tit),14,16); d.setFont('helvetica','normal').setFontSize(10.5).setTextColor(211,228,223).text(lim(sub),14,24); return 43; }
function pies(d) { const n = d.getNumberOfPages(), w = d.internal.pageSize.getWidth(), h = d.internal.pageSize.getHeight(); for (let i = 1; i <= n; i++) { d.setPage(i); d.setDrawColor(...V).setLineWidth(.4).line(14,h-17,w-14,h-17); d.setFont('helvetica','bold').setFontSize(9).setTextColor(...V).text(FIRMA[0],14,h-12); d.setFont('helvetica','normal').setTextColor(...S).text(FIRMA[1] + '  |  ' + FIRMA[2],14,h-7.5); d.text(`${i} / ${n}`,w-14,h-7.5,{align:'right'}); } }
const est = { theme:'plain', margin:{left:14,right:14,bottom:22}, styles:{font:'helvetica',fontSize:9,cellPadding:{top:1.9,bottom:1.9,left:1,right:2},textColor:T,lineColor:[213,221,218],lineWidth:{bottom:.2}}, headStyles:{textColor:V,fontStyle:'bold',lineColor:V,lineWidth:{bottom:.5}} };
const hoy = () => new Date().toLocaleDateString('es-ES', { day:'numeric', month:'long', year:'numeric' });
const titulo = (d, y, t) => { if (y > d.internal.pageSize.getHeight() - 45) { d.addPage(); y = 18; } d.setFont('helvetica','bold').setFontSize(12.5).setTextColor(...V).text(lim(t),14,y); return y + 2.5; };
const AVISO = 'Análisis preliminar basado en los datos aportados, fuentes públicas e hipótesis de cálculo. Rentabilidades antes de Impuesto sobre Sociedades. No sustituye la revisión jurídica y registral ni una tasación homologada.';

async function cartera(L, ejemplo) {
  const d = await nuevoPdf('landscape'), v = L.filter(R => R.nota != null), y = cabecera(d, 'Clasificación de operaciones NPL', `${v.length} operaciones valoradas  |  ${hoy()}${ejemplo ? '  |  DATOS FICTICIOS DE DEMOSTRACIÓN' : ''}`);
  d.autoTable({ ...est, startY: y, head: [['Nota','Operación','Ubicación','Valor mercado','Piden','Precio óptimo','TIR','Múltiplo','Meses','Mejor salida','Veredicto']],
    body: L.map(R => R.nota == null ? ['–', lim(R.a.ref), lim(lugar(R.a)), '–','–','–','–','–','–', lim('Falta: ' + R.falta.join(', ')), R.veredicto] : [nota(R), lim(`${R.a.ref}\n${M.OPER[R.a.oper]}, ${M.TIPOS[R.a.tipo]}`), lim(lugar(R.a)), M.eur(R.V), R.a.precioPedido ? M.eur(R.a.precioPedido) : '–', R.bloq ? 'Mín. legal ' + M.eur(R.suelo) : M.eur(R.optimo), pc(R.esp.tir), mu(R.esp.mult), Math.round(R.esp.meses), lim(R.salida ? R.salida.n : '–'), R.veredicto]),
    columnStyles: { 0:{fontStyle:'bold',fontSize:12,textColor:V,halign:'center'}, 3:{halign:'right'},4:{halign:'right'},5:{halign:'right',fontStyle:'bold'},6:{halign:'right'},7:{halign:'right'},8:{halign:'right'},9:{cellWidth:48} } });
  let z = d.lastAutoTable.finalY + 8; if (z > 178) { d.addPage(); z = 18; } d.setFont('helvetica','normal').setFontSize(8.5).setTextColor(...S).text(d.splitTextToSize(AVISO,265),14,z); pies(d); return d.output('arraybuffer');
}
async function ficha(R, mk, ejemplo) {
  const d = await nuevoPdf('portrait'), a = R.a; let y = cabecera(d, `${a.ref}  |  ${M.TIPOS[a.tipo]}`, `${lugar(a)}  |  ${M.OPER[a.oper]}  |  ${hoy()}${ejemplo ? '  |  DATOS FICTICIOS' : ''}`);
  d.setFillColor(...LI).roundedRect(14,y,182,25,2,2,'F'); d.setTextColor(...V).setFont('helvetica','bold').setFontSize(28).text(nota(R),20,y+17); d.setFontSize(14).text(R.veredicto,46,y+11); d.setFont('helvetica','normal').setFontSize(10).text(lim(d.splitTextToSize(R.salida ? `Salida recomendada: ${R.salida.n.toLowerCase()}, en ${R.salida.meses} meses.` : '',140).join('\n')),46,y+18); y += 33;
  d.autoTable({ ...est, startY: y, head: [['Valor de mercado','Precio pedido','Oferta inicial','Precio óptimo','TIR esperada','Múltiplo','Beneficio']], body: [[M.eur(R.V), a.precioPedido ? M.eur(a.precioPedido) : 'Sin dato', R.bloq ? '–' : M.eur(R.apertura), M.eur(R.optimo), pc(R.esp.tir), mu(R.esp.mult), M.eur(R.esp.ben)]], bodyStyles:{fontStyle:'bold',fontSize:10.5} });
  d.setFont('helvetica','normal').setFontSize(8.5).setTextColor(...S).text(`Rentabilidad calculada comprando a ${M.eur(R.P)}. Inversión inicial con gastos: ${M.eur(R.inv)}.`,14,d.lastAutoTable.finalY+5);
  y = titulo(d, d.lastAutoTable.finalY + 14, 'Salidas posibles');
  d.autoTable({ ...est, startY: y, head: [['Salida','Plazo','Meses','Probabilidad','TIR','Múltiplo','Beneficio']], body: R.E.map(e => [lim(e.n + (e.bloq ? ' (no permitida)' : '')), e.h[0].toUpperCase() + e.h.slice(1), e.meses, e.bloq ? '–' : pc(e.p), pc(e.tir), mu(e.mult), M.eur(e.ben)]), columnStyles:{0:{cellWidth:62}} });
  y = titulo(d, d.lastAutoTable.finalY + 9, 'Sensibilidad');
  d.autoTable({ ...est, startY: y, head: [['Caso','Valor de mercado','Precio óptimo','TIR al precio analizado']], body: ['prudente','medio','optimista'].map(k => [k[0].toUpperCase() + k.slice(1), M.eur(R.casos[k].V), M.eur(R.casos[k].max), pc(R.casos[k].esp.tir)]) });
  y = titulo(d, d.lastAutoTable.finalY + 9, 'Puntuación');
  d.autoTable({ ...est, startY: y, head: [['Criterio','Peso','Nota']], body: R.pts.map(p => [p[0], p[1] + ' %', p[2].toLocaleString('es-ES',{maximumFractionDigits:1})]) });
  y = titulo(d, d.lastAutoTable.finalY + 9, 'Avisos y datos pendientes');
  const av = R.avisos.map(x => [{ grave:'Grave', ojo:'Atención', info:'Nota' }[x.g], lim(x.t)]); if (R.pendientes.length) av.push(['Pendiente', lim('Confirmar: ' + R.pendientes.join(', ') + '.')]); av.push(['Fiabilidad', `${R.fiabilidad[0].toUpperCase() + R.fiabilidad.slice(1)}. Valor según: ${lim(R.val.fuente)}.`]);
  d.autoTable({ ...est, startY: y, body: av, columnStyles:{0:{fontStyle:'bold',cellWidth:24}} });
  if (mk && mk.ok) { y = titulo(d, d.lastAutoTable.finalY + 9, 'Mercado de la zona'); d.autoTable({ ...est, startY: y, body: [['Venta', `${Math.round(mk.min)} a ${Math.round(mk.max)} €/m², medio ${Math.round(mk.medio)} €/m²`], ...(mk.renta ? [['Alquiler', `${mk.renta.toLocaleString('es-ES')} €/m² al mes`]] : []), ['Resumen', lim(mk.resumen || '')], ['Fuentes', lim(mk.fuentes.map(f => f.url).join('\n'))]], columnStyles:{0:{fontStyle:'bold',cellWidth:24}} }); }
  y = d.lastAutoTable.finalY + 8; if (y > 262) { d.addPage(); y = 18; } d.setFont('helvetica','normal').setFontSize(8.5).setTextColor(...S).text(d.splitTextToSize(AVISO,182),14,y); pies(d); return d.output('arraybuffer');
}
return { carga, excel, plantilla, cartera, ficha, pc, mu, lugar, nota };
})();
