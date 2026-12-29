/* Motor de cálculo del Analizador de NPL inmobiliarios.
   Funciones puras: no toca la página, para poder probarlo aparte. */
(function (root) {
'use strict';

/* ---------- Datos de referencia ---------- */
// Tinsa IMIE Mercados Locales, 3T 2026: valor mediano €/m² de vivienda y variación interanual (%).
const PROV = {
  'Almería':['Andalucía',1418,5.0,'04'],'Cádiz':['Andalucía',1981,12.8,'11'],'Córdoba':['Andalucía',1195,4.9,'14'],
  'Granada':['Andalucía',1563,14.4,'18'],'Huelva':['Andalucía',1569,15.9,'21'],'Jaén':['Andalucía',976,9.0,'23'],
  'Málaga':['Andalucía',2784,14.0,'29'],'Sevilla':['Andalucía',1872,13.6,'41'],
  'Huesca':['Aragón',1571,8.3,'22'],'Teruel':['Aragón',1037,10.6,'44'],'Zaragoza':['Aragón',1980,13.0,'50'],
  'Asturias':['Asturias',1794,6.7,'33'],'Illes Balears':['Illes Balears',3885,14.3,'07'],
  'Las Palmas':['Canarias',2011,17.4,'35'],'Santa Cruz de Tenerife':['Canarias',2114,9.9,'38'],
  'Cantabria':['Cantabria',2170,18.7,'39'],
  'Ávila':['Castilla y León',1180,9.9,'05'],'Burgos':['Castilla y León',1499,15.2,'09'],'León':['Castilla y León',1090,14.0,'24'],
  'Palencia':['Castilla y León',1150,9.8,'34'],'Salamanca':['Castilla y León',1577,16.9,'37'],'Segovia':['Castilla y León',1515,15.3,'40'],
  'Soria':['Castilla y León',1168,10.4,'42'],'Valladolid':['Castilla y León',1644,14.0,'47'],'Zamora':['Castilla y León',949,5.7,'49'],
  'Albacete':['Castilla-La Mancha',1309,22.1,'02'],'Ciudad Real':['Castilla-La Mancha',862,13.3,'13'],'Cuenca':['Castilla-La Mancha',900,3.4,'16'],
  'Guadalajara':['Castilla-La Mancha',1657,10.9,'19'],'Toledo':['Castilla-La Mancha',1353,24.2,'45'],
  'Barcelona':['Cataluña',2918,12.4,'08'],'Girona':['Cataluña',2214,13.7,'17'],'Lleida':['Cataluña',1270,6.5,'25'],'Tarragona':['Cataluña',1874,12.3,'43'],
  'Alicante':['Comunitat Valenciana',2050,18.1,'03'],'Castellón':['Comunitat Valenciana',1408,15.0,'12'],'Valencia':['Comunitat Valenciana',1970,23.8,'46'],
  'Badajoz':['Extremadura',1009,3.4,'06'],'Cáceres':['Extremadura',951,2.5,'10'],
  'A Coruña':['Galicia',1535,12.6,'15'],'Lugo':['Galicia',1107,9.1,'27'],'Ourense':['Galicia',1071,11.2,'32'],'Pontevedra':['Galicia',1763,12.7,'36'],
  'Madrid':['Madrid',3693,13.1,'28'],'Murcia':['Región de Murcia',1380,14.8,'30'],'Navarra':['Navarra',2015,9.2,'31'],
  'Álava':['País Vasco',2426,11.5,'01'],'Gipuzkoa':['País Vasco',2942,25.0,'20'],'Bizkaia':['País Vasco',2895,12.4,'48'],
  'La Rioja':['La Rioja',1399,10.4,'26'],'Ceuta':['Ceuta',null,null,'51'],'Melilla':['Melilla',null,null,'52']
};
const ALIAS = {gerona:'Girona',lerida:'Lleida','la coruna':'A Coruña',coruna:'A Coruña',orense:'Ourense',vizcaya:'Bizkaia',guipuzcoa:'Gipuzkoa',
  alava:'Álava',araba:'Álava',baleares:'Illes Balears','islas baleares':'Illes Balears',mallorca:'Illes Balears',tenerife:'Santa Cruz de Tenerife',
  'gran canaria':'Las Palmas',castello:'Castellón',alacant:'Alicante',oviedo:'Asturias',gijon:'Asturias',santander:'Cantabria',logrono:'La Rioja',
  rioja:'La Rioja',pamplona:'Navarra',bilbao:'Bizkaia','san sebastian':'Gipuzkoa',donostia:'Gipuzkoa',vitoria:'Álava',palma:'Illes Balears'};
// idealista, noviembre 2026: alquiler de oferta €/m²/mes. Solo las comunidades verificadas.
const RENTA = {'Madrid':21.5,'Illes Balears':20.8,'Cataluña':16,'Canarias':15.3,'País Vasco':15.2,'Andalucía':14.6,'Comunitat Valenciana':13.2,
  'Aragón':11.3,'Galicia':9.9,'La Rioja':9.5,'Castilla-La Mancha':8.9,'Extremadura':7.7};
// ITP 2026, tipo general. Tramos [hasta, tipo%]; 'total' = el tipo se aplica a todo el valor.
const ITP = {
  'Andalucía':[[Infinity,7]],'Aragón':[[4e5,8],[4.5e5,8.5],[5e5,9],[7.5e5,9.5],[Infinity,10]],
  'Asturias':{total:[[3e5,8],[5e5,9],[Infinity,10]]},'Illes Balears':[[4e5,8],[6e5,9],[1e6,10],[2e6,12],[Infinity,13]],
  'Canarias':[[Infinity,6.5]],'Cantabria':[[Infinity,9]],'Castilla-La Mancha':[[Infinity,9]],'Castilla y León':[[2.5e5,8],[Infinity,10]],
  'Cataluña':[[6e5,10],[9e5,11],[1.5e6,12],[Infinity,13]],'Comunitat Valenciana':{total:[[1e6,9],[Infinity,11]]},
  'Extremadura':[[3.6e5,8],[6e5,10],[Infinity,11]],'Galicia':[[Infinity,8]],'La Rioja':[[Infinity,7]],'Madrid':[[Infinity,6]],
  'Región de Murcia':[[Infinity,7.75]],'Navarra':[[Infinity,6]],'País Vasco':[[Infinity,7]],'Ceuta':[[Infinity,6]],'Melilla':[[Infinity,6]]
};

/* ---------- Criterios por defecto (editables en pantalla) ---------- */
const CFG = {
  comprador:'sociedad', gran:'no', cbp:'no',
  tirC:15, tirM:18, tirL:22,
  dto:10, quita:25, puja:70, venta:60, ocupado:65,
  ajd:1.5, fijo:3000, legal:7000, comision:5, mant:1.2, reforma:600, neto:75, mesesAlq:36,
  mIni:44, mDem:34, mCert:14, mSub:6, pDeu:10, pOku:14
};

const TIPOS = {vivienda:'Vivienda',edificio:'Edificio de viviendas',garaje:'Garaje',trastero:'Trastero',local:'Local comercial',oficina:'Oficina',nave:'Nave industrial',suelo:'Suelo',hotel:'Hotel',otro:'Otro'};
const LIQ = {vivienda:7,edificio:6,garaje:6.5,trastero:5.5,local:5,oficina:5,nave:5.5,suelo:3,hotel:4,otro:4};
const MVENTA = {vivienda:6,edificio:10,garaje:7,trastero:8,local:11,oficina:12,nave:11,suelo:20,hotel:15,otro:14};
const FASES = {sin_iniciar:'Sin demanda',demanda:'Demanda presentada',certificacion:'Pendiente de señalar subasta',subasta:'Subasta señalada',adjudicado:'Adjudicado'};
const OCUP = {vacio:'Vacío',deudor:'Ocupado por el deudor',inquilino:'Alquilado',okupa:'Ocupado sin título'};
const OPER = {NPL:'NPL (crédito)',CDR:'Cesión de remate',REO:'REO (adjudicado)'};

const quitaTildes = s => String(s == null ? '' : s).normalize('NFD').replace(/[\u0300-\u036f]/g,'').toLowerCase().replace(/[^a-z0-9%²]+/g,' ').trim();
const PN = {}; for (const k in PROV) PN[quitaTildes(k)] = k;

function provincia(txt, cp, muni) {
  const c = String(cp == null ? '' : cp).replace(/\D/g,'');
  if (c.length === 5 || c.length === 4) { const p = c.padStart(5,'0').slice(0,2); for (const k in PROV) if (PROV[k][3] === p) return k; }
  for (const t of [txt, muni]) {
    const q = quitaTildes(t); if (!q) continue;
    if (PN[q]) return PN[q]; if (ALIAS[q]) return ALIAS[q];
    for (const parte of String(t).split(/[\/(),-]/)) { const z = quitaTildes(parte); if (PN[z]) return PN[z]; if (ALIAS[z]) return ALIAS[z]; }
  }
  return null;
}

/* ---------- Lectura de valores ---------- */
function numero(v) {
  if (typeof v === 'number') return isFinite(v) ? v : null;
  if (v == null) return null;
  let s = String(v).replace(/[€\s\u00a0]|eur(os)?|m2|m²/gi,'');
  if (!/\d/.test(s)) return null;
  const neg = /^\(.*\)$|^-/.test(s); s = s.replace(/[^0-9.,]/g,'');
  const c = s.lastIndexOf(','), p = s.lastIndexOf('.');
  if (c > -1 && p > -1) s = c > p ? s.replace(/\./g,'').replace(',','.') : s.replace(/,/g,'');
  else if (c > -1) s = /^\d{1,3}(,\d{3}){2,}$/.test(s) ? s.replace(/,/g,'') : s.replace(',','.');
  else if (p > -1 && /^\d{1,3}(\.\d{3})+$/.test(s)) s = s.replace(/\./g,'');
  const n = parseFloat(s); return isFinite(n) ? (neg ? -n : n) : null;
}
function siNo(v) { const q = quitaTildes(v); if (/^(si|s|yes|y|true|1|x|verdadero)$/.test(q)) return 'si'; if (/^(no|n|false|0|falso)$/.test(q)) return 'no'; return ''; }
function leeTipo(v) { const q = quitaTildes(v); if (!q) return '';
  const r = [['edificio',/edificio|bloque/],['garaje',/garaje|parking|plaza|aparcamiento/],['trastero',/trastero/],['local',/local|comercial|retail|tienda/],['oficina',/oficina|despacho/],
    ['nave',/nave|industrial|logistic|almacen/],['suelo',/suelo|solar|terreno|parcela|rustic|finca rust/],['hotel',/hotel|hostal/],
    ['vivienda',/vivienda|piso|casa|chalet|apartamento|atico|duplex|unifamiliar|adosad|residencial|estudio/]];
  for (const [k,x] of r) if (x.test(q)) return k; return 'otro'; }
function leeOcup(v) { const q = quitaTildes(v); if (!q) return '';
  if (/okupa|sin titulo|ilegal|precar|tercero/.test(q)) return 'okupa'; if (/inquil|alquil|arrend/.test(q)) return 'inquilino';
  if (/desocup|vaci|libre|^no$/.test(q)) return 'vacio'; if (/deudor|titular|propiet|ocupad|habitad|^si$/.test(q)) return 'deudor'; return ''; }
function leeFase(v) { const q = quitaTildes(v); if (!q) return '';
  if (/adjudic|testimonio|posesion|lanzamiento|decreto/.test(q)) return 'adjudicado'; if (/sin (iniciar|demanda|judic)|prejudic|extrajud|amistos|no judic|precontenc/.test(q)) return 'sin_iniciar';
  if (/subasta (senal|convoc|public|en curso|abierta|celebr)|^subasta$|edicto/.test(q)) return 'subasta'; if (/certific|pendiente.*subasta|solicit.*subasta|avaluo|edictos/.test(q)) return 'certificacion';
  if (/demanda|despach|requerim|oposicion|ejecuc|judicial|admis|tramit/.test(q)) return 'demanda'; return ''; }
function leeOper(v) { const q = quitaTildes(v); if (/cdr|remate/.test(q)) return 'CDR'; if (/reo|adjudicad|inmueble/.test(q)) return 'REO'; if (/npl|credito|prestamo|deuda|hipotec/.test(q)) return 'NPL'; return ''; }
function leeEstado(v) { const q = quitaTildes(v); if (!q) return ''; if (/reform|mal|deterior|ruin|rehabil/.test(q)) return 'reformar'; if (/buen|nuev|reformado|perfect|correct|habitable/.test(q)) return 'bueno'; return ''; }
function leeRango(v) { const q = quitaTildes(v); if (/prim|^1/.test(q)) return 1; if (/segun|^2/.test(q)) return 2; if (/terc|^3/.test(q)) return 3; const n = numero(v); return n >= 1 && n < 10 ? Math.round(n) : null; }

/* ---------- Columnas: el orden importa, de más específica a más general ---------- */
const CAMPOS = [
  ['ref','Referencia',/^(ref|referencia|id|codigo|cod|n|num|numero|expediente|loan id|id activo|asset id|contrato)\b/,x=>String(x).trim().slice(0,40)],
  ['cp','Código postal',/codigo postal|^cp$|^c p$|postal|zip/,x=>String(x).trim()],
  ['m2','Superficie (m²)',/superficie|^m2|^m²|metros|m2 constr|sqm/,numero],
  ['valorSubasta','Valor de subasta',/(valor|tipo|tasacion|precio).*subasta|subasta.*(valor|tipo)|tasacion.*(escritura|hipoteca)/,numero],
  ['fase','Fase judicial',/fase|judicial|estado (proc|legal)|situacion (proc|legal|jur)|procedimiento|hito/,leeFase],
  ['precioPedido','Precio pedido',/precio|asking|pvp|oferta minima|importe de venta/,numero],
  ['valor','Valor de mercado',/valor.*(mercado|actual|activo|inmueble|garantia)|tasacion|valoracion|omv|market value|^valor$|^bov$/,numero],
  ['principal','Principal pendiente',/principal|capital pend|^upb$|^capital/,numero],
  ['responsabilidad','Responsabilidad hipotecaria',/responsab|garantia hipotecaria|cobertura hipotecaria|^rh$/,numero],
  ['cargas','Cargas previas',/cargas|gravam|deuda previa|hipotecas? (anterior|previa)/,numero],
  ['deuda','Deuda total',/deuda|gbv|saldo|importe reclam|^obligacion|total exig|cuantia/,numero],
  ['rango','Rango de la hipoteca',/rango|^lien|orden hipot|grado/,leeRango],
  ['vulnerable','Deudor vulnerable',/vulnerab|exclusion/,siNo],
  ['habitual','Vivienda habitual',/habitual/,siNo],
  ['ocupacion','Ocupación',/ocupa|posesi|inquil|arrend/,leeOcup],
  ['oper','Operación',/operacion|^npl|npl reo|tipo de (producto|transac|cartera)|producto|estrategia/,leeOper],
  ['tipo','Tipo de activo',/tipo|tipologia|activo|uso|clase/,leeTipo],
  ['estado','Conservación',/conserv|estado|reforma/,leeEstado],
  ['provincia','Provincia',/provincia|province/,x=>String(x).trim()],
  ['municipio','Municipio',/municipio|poblacion|localidad|ciudad|city|plaza/,x=>String(x).trim().slice(0,60)],
];
const PERSONAL = /nombre|deudor$|titular|apellid|dni|nif|nie|telefono|movil|email|correo|iban|cuenta|direccion|domicilio|catastral|avalista/;

function mapaColumnas(cab) {
  const usado = new Set(), m = {};
  for (const [k,,re] of CAMPOS) for (let i = 0; i < cab.length; i++) {
    const q = quitaTildes(cab[i]); if (!q || usado.has(i)) continue;
    if (PERSONAL.test(q) && !/vulnerab|ocupa/.test(q)) continue;
    if (re.test(q)) { m[k] = i; usado.add(i); break; }
  }
  return m;
}
function buscaCabecera(filas) { let mejor = 0, n = -1; for (let i = 0; i < Math.min(filas.length,20); i++) { const c = Object.keys(mapaColumnas((filas[i]||[]).map(x => typeof x === 'number' ? '' : x))).length; if (c > n) { n = c; mejor = i; } } return n >= 2 ? mejor : -1; }
function normaliza(o, i) {
  const a = {}; for (const [k,,,f] of CAMPOS) { const v = o[k]; a[k] = v == null || v === '' ? null : f(v); if (a[k] === '' ) a[k] = null; if (typeof a[k] === 'number' && a[k] < 0) a[k] = null; }
  // valores ya normalizados (p. ej. venidos de la IA o del formulario) se respetan
  if (TIPOS[o.tipo]) a.tipo = o.tipo; if (OCUP[o.ocupacion]) a.ocupacion = o.ocupacion; if (FASES[o.fase]) a.fase = o.fase; if (OPER[o.oper]) a.oper = o.oper; if (o.estado === 'bueno' || o.estado === 'reformar') a.estado = o.estado;
  a.ref = a.ref || 'Activo ' + (i + 1);
  a.provincia = provincia(a.provincia, a.cp, a.municipio) || a.provincia;
  if (!a.oper) a.oper = a.deuda || a.principal ? (a.fase === 'adjudicado' ? 'CDR' : 'NPL') : 'REO';
  if (a.oper === 'NPL' && a.fase === 'adjudicado') a.oper = 'CDR';
  return a;
}
function filasAActivos(filas, fila0, mapa) {
  const out = [];
  for (const f of filas.slice(fila0 + 1)) {
    if (!f || !f.some(x => x != null && x !== '')) continue;
    const o = {}; for (const k in mapa) if (mapa[k] >= 0) o[k] = f[mapa[k]];
    if (/^(total|suma)/i.test(String(f.find(x => x != null && x !== '')))) continue;
    if (['m2','valor','deuda','principal','valorSubasta','precioPedido'].every(k => numero(o[k]) == null)) continue;
    out.push(normaliza(o, out.length));
  }
  return out;
}

/* ---------- Finanzas ---------- */
const van = (fl, r) => fl.reduce((s,[m,v]) => s + v / Math.pow(1 + r, m / 12), 0);
function tir(fl) { // anual; null si no hay cobros
  if (!fl.some(f => f[1] > 0)) return -1; let a = -0.99, b = 10; if (van(fl,b) > 0) return b; if (van(fl,a) < 0) return -1;
  for (let i = 0; i < 90; i++) { const c = (a + b) / 2; van(fl,c) > 0 ? a = c : b = c; } return (a + b) / 2; }
function itp(ccaa, base, tipo, c) {
  if (base <= 0) return 0; const viv = tipo === 'vivienda' || tipo === 'edificio';
  if (ccaa === 'Cataluña' && ((viv && c.gran === 'si') || tipo === 'edificio')) return base * .2;
  if (ccaa === 'País Vasco' && viv) return base * .04;
  const t = ITP[ccaa] || [[Infinity,10]];
  if (t.total) return base * t.total.find(x => base <= x[0])[1] / 100;
  let s = 0, d = 0; for (const [h,p] of t) { if (base > d) s += (Math.min(base,h) - d) * p / 100; d = h; } return s;
}
const mesesHasta = (hoy, y, m) => Math.max(0, (y - hoy.getFullYear()) * 12 + m - hoy.getMonth());
const horizonte = m => m <= 12 ? 'corto' : m <= 36 ? 'medio' : 'largo';
const exigida = (m, c) => (m <= 12 ? c.tirC : m <= 36 ? c.tirM : c.tirL) / 100;

/* ---------- Valoración ---------- */
function valora(a, mk, c) {
  const P = PROV[a.provincia], viv = a.tipo === 'vivienda', fuentes = [];
  const capex = a.estado === 'reformar' && a.m2 ? a.m2 * c.reforma : 0;
  let lo = .85, hi = 1.1, mercado = null, fuente = null, v = null;
  if (mk && mk.ok && a.m2 && mk.medio > 0) {
    const k = mk.cierre ? 1 : 1 - c.dto / 100; mercado = Math.max(a.m2 * mk.medio * k - capex * 1.15, a.m2 * mk.medio * k * .4);
    if (mk.min > 0) lo = Math.min(.95, Math.max(.7, mk.min / mk.medio)); if (mk.max > 0) hi = Math.max(1.03, Math.min(1.15, mk.max / mk.medio));
  }
  if (a.valor && mercado) { v = Math.min(a.valor, mercado); fuente = v === a.valor ? 'Valor del archivo (menor que el de mercado)' : 'Mercado en internet (menor que el del archivo)'; }
  else if (mercado) { v = mercado; fuente = 'Mercado en internet'; }
  else if (a.valor) { v = a.valor; fuente = 'Valor del archivo, sin contrastar'; }
  else if (viv && P && P[1] && a.m2) { v = Math.max(a.m2 * P[1] - capex * 1.15, a.m2 * P[1] * .4); fuente = 'Mediana provincial Tinsa 3T 2026'; }
  let renta = null; const ccaa = P ? P[0] : null;
  if (mk && mk.ok && mk.renta > 0 && a.m2) renta = a.m2 * mk.renta * (1 - c.dto / 100);
  else if (viv && RENTA[ccaa] && a.m2) renta = Math.min(a.m2 * RENTA[ccaa] * (1 - c.dto / 100), v ? v * .075 / 12 : Infinity);
  return { v, lo, hi, fuente, capex, renta, mercado, ccaa, contrastado: !!mercado };
}

/* ---------- Escenarios ---------- */
const CASOS = { prudente:{t:1.25}, medio:{t:1}, optimista:{t:.85} };
function escenarios(a, val, c, caso, hoy) {
  const V = val.v * (caso === 'prudente' ? val.lo : caso === 'optimista' ? val.hi : 1), T = CASOS[caso].t;
  const viv = a.tipo === 'vivienda' || a.tipo === 'edificio', soc = c.comprador === 'sociedad';
  const limite = viv && soc && c.cbp !== 'si';                    // art. 1 RDL 29/2026
  const cargas = a.cargas || 0, G = Math.max(0, V - cargas), Vsub = a.valorSubasta || V;
  const deuda = a.deuda || a.principal || 0, claim = a.responsabilidad ? Math.min(deuda, a.responsabilidad) : deuda;
  const mv = MVENTA[a.tipo] || 12, com = 1 - c.comision / 100, impu = b => itp(val.ccaa, b, a.tipo, c), mant = V * c.mant / 1200;
  const vuln = viv && a.vulnerable === 'si';
  const oc = a.ocupacion || 'deudor';
  const posB = oc === 'vacio' ? 2 : oc === 'deudor' ? c.pDeu : oc === 'okupa' ? c.pOku : 2;
  const freno = vuln ? mesesHasta(hoy, soc ? 2030 : 2028, soc ? 12 : 5) : 0;
  const pos = desde => Math.max(posB * T, freno - desde), costPos = oc === 'okupa' ? 6000 : oc === 'deudor' ? 4000 : 500;
  const E = [], add = (id, n, p, flujos, x) => E.push(Object.assign({ id, n, p, flujos: flujos.map(f => [Math.round(f[0]), f[1]]) }, x));
  const posee = (m0, m1, fl) => { for (let m = Math.round(m0) + 6; m <= m1; m += 6) fl.push([m, -mant * 6]); return fl; };
  const alquiler = (m0, fl) => { // reforma, alquiler y venta
    const cap = val.capex, ini = m0 + (cap ? 5 : 2), fin = ini + c.mesesAlq; if (cap) fl.push([m0 + 1, -cap]);
    for (let m = ini + 6; m <= fin; m += 6) fl.push([m, val.renta * 6 * c.neto / 100]);
    fl.push([fin + mv, (V + cap * 1.15) * com]); return fl; };

  if (a.oper === 'NPL') {
    const jud = ({ sin_iniciar:c.mIni, demanda:c.mDem, certificacion:c.mCert, subasta:c.mSub }[a.fase] ?? c.mDem) * T, cerca = jud < 12;
    const honor = c.legal * (cerca ? .5 : 1);
    add('dpo','Pago acordado con descuento', cerca ? 14 : 22, [[4,-honor * .3],[9 * T, Math.min(deuda, G * (1 - c.quita / 100))]]);
    add('venta','Reventa del crédito', 10, [[8 * T, Math.min(deuda, G * c.venta / 100) * .98]]);
    if (a.fase !== 'subasta') {
      const bloq = limite && deuda < .7 * V, mm = 5 * T;
      add('dacion','Dación en pago y venta', vuln ? 4 : deuda < V ? 3 : 14, posee(mm, mm + mv * T, [[mm, -impu(Math.min(deuda, V)) - 2000 - cargas],[mm + mv * T, V * com]]), { bloq: bloq && 'La deuda cancelada no llega al 70 % del valor (art. 1 RDL 29/2026)' });
    }
    add('subasta','Subasta con venta a un tercero', cerca ? 34 : 24, [[jud * .5, -honor],[jud + 3, Math.min(claim, G * c.puja / 100)]]);
    // puja mínima del ejecutante (art. 670 LEC) y suelo del 70 % del valor (art. 1 RDL 29/2026)
    const hab = viv && a.habitual !== 'no', [q1,q2] = hab ? [.7,.6] : [.5,.4];
    let B = Math.min(q1 * Vsub, Math.max(claim, q2 * Vsub)); const Bley = B; if (limite) B = Math.max(B, .7 * V - cargas);
    const adj = jud + 4, exceso = Math.max(0, B - claim), nota = limite && B > Bley ? 'Puja elevada al 70 % del valor de mercado para cumplir el art. 1 RDL 29/2026' : null;
    const base = m => [[jud * .5, -honor],[adj, -exceso - impu(B) - cargas - 1500],[adj + m, -costPos]];
    const p1 = pos(adj), f1 = adj + p1 + mv * T;
    add('adjventa','Adjudicación y venta', vuln ? 14 : 20, posee(adj, f1, base(p1).concat([[f1, V * com]])), { nota });
    if (val.renta) { const fl = alquiler(adj + p1, base(p1)); add('alquiler','Adjudicación, alquiler y venta', 6, posee(adj, adj + p1, fl), { nota }); }
    const p2 = p1 + 12, f2 = adj + 24 + p2 + mv * T;
    add('litigio','Litigio prolongado', vuln ? 22 : a.fase === 'sin_iniciar' ? 12 : 8, posee(adj + 24, f2, [[jud * .5, -honor * 1.8],[adj + 24, -exceso - impu(B) - cargas - 1500],[f2, V * .85 * com - costPos * 1.5]]), { nota });
  } else {
    const ini = a.oper === 'CDR' ? 5 * T : 0, p1 = ini + pos(ini), f1 = p1 + mv * T, libre = oc === 'vacio';
    const L = [[1, -cargas]];
    if (!libre) add('inversor', oc === 'inquilino' ? 'Venta con inquilino a un inversor' : 'Venta a un inversor sin desalojar', 22, posee(0, ini + 6 * T, L.concat([[ini + 6 * T, V * (oc === 'inquilino' ? .85 : c.ocupado / 100) * com]])));
    add('directa', libre ? 'Venta directa' : 'Recuperar posesión y vender', libre ? 45 : 40, posee(0, f1, L.concat([[p1, -costPos],[f1, V * com]])));
    if (val.capex) { const f = p1 + 5 + mv * T; add('reforma','Reforma y venta', 22, posee(0, f, L.concat([[p1, -costPos - val.capex],[f, (V + val.capex * 1.3) * com]]))); }
    if (val.renta) add('alquiler','Alquiler y venta posterior', 15, posee(0, p1, alquiler(p1, L.concat([[p1, -costPos]]))));
    const f2 = p1 + 18 + mv * T; add('litigio','Litigio o retraso prolongado', vuln ? 25 : libre ? 6 : 12, posee(0, f2, L.concat([[p1, -costPos * 2.5],[f2, V * .85 * com]])));
  }
  for (const e of E) { e.meses = Math.max(...e.flujos.map(f => f[0])); e.h = horizonte(e.meses); if (e.bloq) e.p = 0; }
  const s = E.reduce((x,e) => x + e.p, 0); for (const e of E) e.p /= s;
  return { E, V, G, claim, deuda, limite, cargas };
}
function gastosCompra(a, P, val, c) {
  return a.oper === 'NPL' ? c.fijo + (a.principal || a.deuda || 0) * c.ajd / 100 : c.fijo + P * .01 + itp(val.ccaa, P, a.tipo, c);
}
function precioMax(a, S, val, c) {
  const pv = S.E.reduce((s,e) => s + e.p * van(e.flujos, exigida(e.meses, c)), 0), f = P => pv - P - gastosCompra(a, P, val, c);
  if (f(0) <= 0) return 0; let x = 0, y = Math.max(pv, 1); for (let i = 0; i < 60; i++) { const z = (x + y) / 2; f(z) > 0 ? x = z : y = z; } return x;
}

/* ---------- Análisis completo de un activo ---------- */
const tramo = (x, pts) => { if (x <= pts[0][0]) return pts[0][1]; for (let i = 1; i < pts.length; i++) if (x <= pts[i][0]) { const [a,b] = pts[i-1],[c,d] = pts[i]; return b + (d - b) * (x - a) / (c - a); } return pts[pts.length-1][1]; };
const red = P => P >= 1e5 ? Math.floor(P / 1000) * 1000 : P >= 1e4 ? Math.floor(P / 500) * 500 : Math.floor(P / 100) * 100;

function analiza(a, mk, cfg, hoy) {
  const c = Object.assign({}, CFG, cfg); hoy = hoy || new Date();
  const val = valora(a, mk, c), av = [], R = { a, val, avisos: av, nota: null };
  const g = (t, n) => av.push({ g: t, t: n });
  const falta = []; const viv = a.tipo === 'vivienda' || a.tipo === 'edificio';
  if (!a.tipo) falta.push('tipo de activo'); if (!PROV[a.provincia]) falta.push('provincia');
  if (!val.v) falta.push(a.m2 ? 'valor de mercado' : 'superficie o valor de mercado');
  if (a.oper === 'NPL' && !a.deuda && !a.principal) falta.push('importe de la deuda');
  if (falta.length) { R.falta = falta; R.veredicto = 'Sin valorar'; R.clase = 'nd'; return R; }

  const pend = [];
  if (a.oper === 'NPL') { if (!a.fase) pend.push('fase judicial'); if (!a.rango) pend.push('rango de la hipoteca'); if (!a.responsabilidad) pend.push('responsabilidad hipotecaria'); if (!a.valorSubasta) pend.push('valor de subasta'); if (viv && !a.habitual) pend.push('si es vivienda habitual'); }
  if (a.cargas == null) pend.push('cargas previas'); if (!a.ocupacion) pend.push('ocupación'); if (viv && !a.vulnerable && a.ocupacion !== 'vacio') pend.push('vulnerabilidad del ocupante'); if (!a.estado) pend.push('estado de conservación');
  R.pendientes = pend;
  const pf = pend.length + (val.contrastado ? 0 : 2); R.fiabilidad = pf <= 2 && val.contrastado ? 'alta' : pf <= 5 ? 'media' : 'baja';

  R.casos = {}; for (const k in CASOS) { const S = escenarios(a, val, c, k, hoy); R.casos[k] = { S, max: precioMax(a, S, val, c), V: S.V }; }
  const M = R.casos.medio, S = M.S; R.V = S.V;
  R.optimo = red(M.max); R.apertura = red(Math.min(R.casos.prudente.max, M.max * .85)); 
  if (a.precioPedido && a.precioPedido < R.optimo) R.apertura = Math.min(R.apertura, red(a.precioPedido * .9));
  // Compra directa de vivienda por sociedad: suelo legal del 70 %
  const suelo = S.limite && a.oper !== 'NPL' ? Math.max(0, .7 * S.V - S.cargas) : 0; R.suelo = suelo;
  let P = a.precioPedido || R.optimo; const bloq = suelo > 0 && M.max < suelo;
  if (suelo && !bloq) { if (P < suelo) P = suelo; R.apertura = Math.max(R.apertura, Math.ceil(suelo / 100) * 100); }
  if (bloq && P < suelo) P = suelo;
  R.P = P; R.bloq = bloq;

  const calc = (S, P) => { const G0 = gastosCompra(a, P, val, c); const una = e => { const f = [[0, -P - G0]].concat(e.flujos); const sal = -f.reduce((s,x) => s + Math.min(0, x[1]), 0), en = f.reduce((s,x) => s + Math.max(0, x[1]), 0); return { tir: tir(f), mult: sal ? en / sal : 0, ben: en - sal, inv: sal }; };
    const out = S.E.map(e => Object.assign({}, e, una(e))); const esp = una({ flujos: S.E.flatMap(e => e.flujos.map(f => [f[0], f[1] * e.p])) });
    esp.meses = S.E.reduce((s,e) => s + e.p * e.meses, 0); return { E: out, esp }; };
  const A = calc(S, P); R.E = A.E; R.esp = A.esp; R.inv = P + gastosCompra(a, P, val, c);
  for (const k in CASOS) R.casos[k].esp = calc(R.casos[k].S, P).esp;
  // Salida recomendada: la que más valor aporta, ponderando su probabilidad
  const vale = e => van(e.flujos, exigida(e.meses, c)) - R.inv + e.p * S.V * .5;
  const pos = R.E.filter(e => !e.bloq && e.id !== 'litigio' && e.p > .04).sort((x,y) => vale(y) - vale(x)); R.salida = pos[0];
  R.plazos = {}; for (const h of ['corto','medio','largo']) R.plazos[h] = R.E.filter(e => e.h === h && !e.bloq && e.id !== 'litigio').sort((x,y) => vale(y) - vale(x))[0] || R.E.filter(e => e.h === h && !e.bloq)[0] || null;

  /* Puntuación */
  const ex = exigida(A.esp.meses, c), cg = S.cargas / S.V, Pv = PROV[a.provincia];
  let seg = 10; const r = a.rango || (a.oper === 'NPL' ? null : 1);
  if (r > 1) seg -= 3.5; if (cg > .05) seg -= Math.min(4, 1 + cg * 6);
  if (a.oper === 'NPL') seg -= { sin_iniciar:2.5, demanda:1.8, certificacion:.8, subasta:.3 }[a.fase] ?? 2; else if (a.oper === 'CDR') seg -= .8;
  seg -= { vacio:0, inquilino:1, deudor:1.2, okupa:2.8 }[a.ocupacion] ?? 1.5; if (viv && a.vulnerable === 'si') seg -= 3; if (viv && a.habitual === 'si') seg -= .8;
  if (S.limite) seg -= 1; seg -= Math.min(1.5, pend.length * .25);
  let liq = LIQ[a.tipo] ?? 4; if (mk && mk.ok && mk.demanda) liq = mk.demanda * .7 + liq * .3; else if (Pv && Pv[2] != null) liq += Pv[2] > 15 ? 1.3 : Pv[2] > 11 ? .7 : Pv[2] < 6 ? -1.2 : 0;
  const lim = x => Math.max(0, Math.min(10, x));
  R.pts = [
    ['Rentabilidad ajustada al riesgo', 35, lim(tramo(A.esp.tir / ex, [[0,0],[.5,2.5],[1,6.5],[1.35,8.5],[1.8,10]]))],
    ['Seguridad jurídica', 25, lim(seg)], ['Liquidez y mercado de la zona', 20, lim(liq)],
    ['Descuento sobre el valor real', 10, lim(tramo(1 - (P + S.cargas) / S.V, [[0,0],[.3,5],[.5,8.5],[.6,10]]))],
    ['Plazo de recuperación', 10, lim(tramo(A.esp.meses, [[10,10],[24,7],[36,5],[60,1.5],[75,0]]))]];
  let n = R.pts.reduce((s,x) => s + x[1] * x[2] / 100, 0), tope = 10, motivo = null; const cap = (t, m) => { if (t < tope) { tope = t; motivo = m; } };
  if (R.fiabilidad === 'baja') cap(6.9, 'faltan demasiados datos'); else if (!val.contrastado) cap(8.9, 'valor sin contrastar con el mercado');
  if (a.precioPedido && a.precioPedido > R.optimo) cap(6.9, 'el precio pedido supera el óptimo');
  if (a.oper === 'NPL' && r > 1 && cg > .4) cap(4, 'segundo rango con cargas previas altas');
  if (a.precioPedido && a.precioPedido > M.max * 1.5) cap(4.5, 'el precio pedido está muy por encima del óptimo');
  if (bloq) cap(3, 'una sociedad no puede comprarla a un precio rentable'); if (S.G <= 0 || M.max <= 0) cap(1, 'la garantía no cubre cargas y costes');
  R.bruta = n; if (n > tope) { n = tope; R.tope = motivo; } R.nota = Math.max(1, Math.round(n * 10) / 10);
  const caro = a.precioPedido && a.precioPedido > R.optimo;
  [R.veredicto, R.clase] = bloq ? ['Bloqueada por ley','mal'] : R.nota >= 9 ? ['Prioridad máxima','top'] : R.nota >= 7 ? ['Interesante','bien'] : R.nota >= 5 ? [caro ? 'Solo con rebaja' : 'Con cautela','med'] : ['Descartar','mal'];

  /* Avisos */
  if (bloq) g('grave', `Una sociedad que compra activos con descuento no puede adquirir esta vivienda por menos del 70 % de su valor de mercado. El mínimo legal estimado (${eur(suelo)}) supera el precio rentable (${eur(M.max)}).`);
  else if (suelo) g('ojo', `Mínimo legal estimado de compra para una sociedad: ${eur(suelo)} (70 % del valor de mercado, art. 1 RDL 29/2026). Exige tasación independiente.`);
  if (a.oper === 'NPL' && S.limite) g('ojo', 'Comprar el crédito está permitido, pero adjudicarse la vivienda por menos del 70 % de su valor de mercado, no. Las salidas ya incluyen ese mínimo.');
  if (viv && a.vulnerable === 'si') g('grave', c.comprador === 'sociedad' ? 'Deudor vulnerable: el desalojo puede quedar suspendido hasta el 31/12/2030. El plazo ya lo recoge.' : 'Deudor vulnerable: el desalojo puede quedar suspendido hasta el 15/05/2028. El plazo ya lo recoge.');
  if (a.oper === 'NPL' && viv && a.habitual !== 'no') g('ojo', 'Vivienda habitual: confirme que el deudor no está acogido al RDL 6/2012 (la cesión estaría prohibida). Si lo solicita en los seis meses siguientes, el cedente debe recomprar el crédito al mismo precio.');
  if (r > 1) g('grave', `Hipoteca de rango ${r}: antes cobran los acreedores preferentes${S.cargas ? ` (${eur(S.cargas)})` : ''}.`);
  if (a.oper === 'NPL') g('info', 'La puja del acreedor es imprescindible: si la subasta queda desierta, ya no puede pedir la adjudicación (ejecuciones iniciadas desde el 03/04/2025).');
  if (S.deuda && S.V && a.oper === 'NPL' && S.deuda < S.G * .6) g('info', 'La deuda es muy inferior al valor del inmueble: es probable que el deudor pague o refinancie. La ganancia queda limitada a lo que se debe.');
  if (mk && mk.raro) g('ojo', 'El precio hallado en internet se aleja mucho de la media provincial. Contrástelo antes de decidir.');
  if (a.valor && val.mercado && Math.abs(a.valor / val.mercado - 1) > .25) g('ojo', `El valor del archivo (${eur(a.valor)}) difiere más de un 25 % del estimado en mercado (${eur(val.mercado)}). Se ha usado el menor.`);
  if (R.tope) g('info', `Nota limitada a ${tope.toLocaleString('es-ES')}: ${R.tope}.`);
  return R;
}
const eur = n => Math.round(n).toLocaleString('es-ES', { useGrouping: 'always' }) + '\u00a0€';

const api = { PROV, RENTA, ITP, CFG, TIPOS, FASES, OCUP, OPER, CAMPOS, analiza, normaliza, mapaColumnas, buscaCabecera, filasAActivos, provincia, numero, tir, van, itp, horizonte, quitaTildes, eur };
if (typeof module !== 'undefined' && module.exports) module.exports = api; else root.Motor = api;
})(typeof self !== 'undefined' ? self : this);
