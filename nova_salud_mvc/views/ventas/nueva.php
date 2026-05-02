<?php require_once __DIR__ . '/../layout/header.php'; ?>
<style>
.venta-grid{display:grid;grid-template-columns:1fr 380px;gap:20px}
.prod-res{padding:12px 16px;cursor:pointer;border-bottom:1px solid var(--gray-100);display:flex;justify-content:space-between;align-items:center;transition:background .1s}
.prod-res:hover{background:var(--gray-50)}
.qty-btn{width:28px;height:28px;border:1.5px solid var(--gray-200);border-radius:6px;background:var(--white);cursor:pointer;font-size:16px;display:flex;align-items:center;justify-content:center;transition:all .1s;font-weight:700}
.qty-btn:hover{border-color:var(--green);color:var(--green)}
.total-box{background:var(--green-xl);border-radius:10px;padding:16px;margin-bottom:18px}
.total-row{display:flex;justify-content:space-between;padding:4px 0;font-size:14px;color:var(--gray-600)}
.total-final{display:flex;justify-content:space-between;padding-top:10px;margin-top:8px;border-top:2px solid var(--green);font-size:18px;font-weight:700;color:var(--green)}
</style>
<div class="venta-grid">
  <div>
    <div class="card" style="margin-bottom:16px">
      <div class="card-title">Buscar Producto</div>
      <input type="text" id="buscarProd" class="form-control" placeholder="&#128269; Nombre o código de barras..." autocomplete="off">
      <div id="resultados" style="border:1.5px solid var(--gray-200);border-radius:8px;margin-top:10px;max-height:280px;overflow-y:auto;display:none"></div>
    </div>
    <div class="card">
      <div class="card-title">Carrito de Venta</div>
      <div id="carritoContainer">
        <div class="empty"><div class="empty-icon">&#128717;</div><p>Agrega productos al carrito</p></div>
      </div>
    </div>
  </div>
  <div class="card">
    <div class="card-title">Datos de la Venta</div>
    <form method="POST" action="<?= url('venta','registrar') ?>" id="formVenta">
      <input type="hidden" name="items_json" id="items_json">
      <div class="form-group" style="margin-bottom:14px">
        <label>CLIENTE (BUSCAR POR DNI)</label>
        <div style="display:flex;gap:8px">
          <input type="text" id="dni" class="form-control" placeholder="DNI..." maxlength="8">
          <button type="button" class="btn btn-teal" onclick="buscarCliente()">Buscar</button>
        </div>
        <div id="infoCliente" style="display:none;margin-top:8px;font-size:13px;padding:8px 12px;background:var(--teal-l);border-radius:7px;color:var(--teal)"></div>
        <input type="hidden" name="cliente_id" id="cliente_id">
      </div>
      <div class="form-group" style="margin-bottom:14px">
        <label>MÉTODO DE PAGO</label>
        <select name="metodo_pago_id" class="form-control">
          <?php foreach($metodosPago as $mp): ?>
          <option value="<?= $mp['id'] ?>"><?= htmlspecialchars($mp['nombre']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group" style="margin-bottom:14px">
        <label>DESCUENTO (S/)</label>
        <input type="number" step="0.01" name="descuento" id="descuento" class="form-control" value="0" min="0" oninput="calcularTotal()">
      </div>
      <div class="form-group" style="margin-bottom:18px">
        <label>OBSERVACIONES</label>
        <textarea name="observaciones" class="form-control" rows="2" placeholder="Opcional..."></textarea>
      </div>
      <div class="total-box">
        <div class="total-row"><span>Subtotal</span><strong id="lblSubtotal">S/ 0.00</strong></div>
        <div class="total-row"><span>Descuento</span><strong id="lblDesc" style="color:var(--red)">- S/ 0.00</strong></div>
        <div class="total-row"><span>IGV (18%)</span><strong id="lblIgv">S/ 0.00</strong></div>
        <div class="total-final"><span>TOTAL</span><span id="lblTotal">S/ 0.00</span></div>
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%;padding:12px;font-size:15px" onclick="return prepararEnvio()">
        &#10003; Confirmar Venta
      </button>
    </form>
  </div>
</div>
<script>
const BASE = '<?= BASE_URL ?>';
const prods = <?= json_encode(array_map(fn($p)=>['id'=>$p['id'],'nombre'=>$p['nombre'],'codigo'=>$p['codigo_barras']??'','precio'=>floatval($p['precio_venta']),'stock'=>$p['stock_actual'],'presentacion'=>$p['presentacion']??''], $productos)) ?>;
let carrito = [];
const inpBuscar = document.getElementById('buscarProd');
const divRes    = document.getElementById('resultados');

inpBuscar.addEventListener('input', function(){
  const q = this.value.toLowerCase().trim();
  if(q.length < 2){ divRes.style.display='none'; return; }
  const fil = prods.filter(p=>p.nombre.toLowerCase().includes(q)||(p.codigo||'').includes(q)).slice(0,8);
  if(!fil.length){ divRes.style.display='none'; return; }
  divRes.innerHTML = fil.map(p=>`<div class="prod-res" onclick="agregarProducto(${p.id})">
    <div><div style="font-weight:600;font-size:13.5px">${p.nombre}</div>
    <div style="font-size:11.5px;color:#94a3b8">${p.presentacion} &bull; Stock: ${p.stock}</div></div>
    <strong style="color:#0d6e3f;white-space:nowrap">S/ ${p.precio.toFixed(2)}</strong>
  </div>`).join('');
  divRes.style.display='block';
});
document.addEventListener('click', e=>{ if(!divRes.contains(e.target)&&e.target!==inpBuscar) divRes.style.display='none'; });

function agregarProducto(id){
  const p = prods.find(x=>x.id===id); if(!p) return;
  const ex = carrito.find(x=>x.id===id);
  if(ex){ if(ex.cantidad<ex.stock) ex.cantidad++; } else { carrito.push({...p,cantidad:1}); }
  inpBuscar.value=''; divRes.style.display='none'; renderCarrito();
}
function renderCarrito(){
  const cont = document.getElementById('carritoContainer');
  if(!carrito.length){ cont.innerHTML='<div class="empty"><div class="empty-icon">&#128717;</div><p>Agrega productos al carrito</p></div>'; calcularTotal(); return; }
  cont.innerHTML = carrito.map((item,i)=>`<div style="display:flex;align-items:center;gap:10px;padding:10px 0;border-bottom:1px solid var(--gray-100)">
    <div style="flex:1"><div style="font-weight:600;font-size:13.5px">${item.nombre}</div>
    <div style="font-size:12px;color:#94a3b8">${item.presentacion} &bull; S/ ${item.precio.toFixed(2)}</div></div>
    <div style="display:flex;align-items:center;gap:8px">
      <button class="qty-btn" onclick="cambiarCant(${i},-1)">−</button>
      <span style="font-weight:700;min-width:24px;text-align:center">${item.cantidad}</span>
      <button class="qty-btn" onclick="cambiarCant(${i},1)">+</button>
    </div>
    <div style="min-width:70px;text-align:right;font-weight:700;color:#0d6e3f">S/ ${(item.precio*item.cantidad).toFixed(2)}</div>
    <button onclick="quitarItem(${i})" style="background:none;border:none;color:#ef4444;cursor:pointer;font-size:18px">&times;</button>
  </div>`).join('');
  calcularTotal();
}
function cambiarCant(i,d){ carrito[i].cantidad=Math.max(1,Math.min(carrito[i].stock,carrito[i].cantidad+d)); renderCarrito(); }
function quitarItem(i){ carrito.splice(i,1); renderCarrito(); }
function calcularTotal(){
  const sub  = carrito.reduce((s,i)=>s+i.precio*i.cantidad,0);
  const desc = parseFloat(document.getElementById('descuento').value)||0;
  const base = Math.max(0,sub-desc);
  const igv  = base*0.18;
  document.getElementById('lblSubtotal').textContent='S/ '+sub.toFixed(2);
  document.getElementById('lblDesc').textContent='- S/ '+desc.toFixed(2);
  document.getElementById('lblIgv').textContent='S/ '+igv.toFixed(2);
  document.getElementById('lblTotal').textContent='S/ '+(base+igv).toFixed(2);
}
function prepararEnvio(){
  if(!carrito.length){ alert('Agrega al menos un producto.'); return false; }
  document.getElementById('items_json').value=JSON.stringify(carrito.map(i=>({producto_id:i.id,cantidad:i.cantidad,precio_unitario:i.precio})));
  return true;
}
function buscarCliente(){
  const dni = document.getElementById('dni').value.trim(); if(!dni) return;
  fetch(`${BASE}/index.php?c=cliente&a=buscarDni&dni=${dni}`).then(r=>r.json()).then(d=>{
    const info=document.getElementById('infoCliente');
    if(d.cliente){ info.textContent='✓ '+d.cliente.nombre+' '+d.cliente.apellido; info.style.background='var(--teal-l)'; info.style.color='var(--teal)'; document.getElementById('cliente_id').value=d.cliente.id; }
    else { info.textContent='Cliente no registrado — venta anónima'; info.style.background='#fff7ed'; info.style.color='#b45309'; document.getElementById('cliente_id').value=''; }
    info.style.display='block';
  });
}
</script>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>
