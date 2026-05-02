<?php $flash = getFlash(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Nova Salud — Acceso</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Sora:wght@700&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:'Plus Jakarta Sans',sans-serif;min-height:100vh;display:flex;background:#f0fdf4}
.left{
  flex:1;background:linear-gradient(160deg,#0d6e3f 0%,#065f46 50%,#047857 100%);
  display:flex;flex-direction:column;align-items:center;justify-content:center;
  padding:60px;position:relative;overflow:hidden;
}
.left::before{
  content:'';position:absolute;top:-80px;right:-80px;
  width:320px;height:320px;border-radius:50%;
  background:rgba(255,255,255,.06);
}
.left::after{
  content:'';position:absolute;bottom:-60px;left:-60px;
  width:240px;height:240px;border-radius:50%;
  background:rgba(255,255,255,.04);
}
.left-content{position:relative;z-index:1;color:#fff;max-width:380px}
.brand{display:flex;align-items:center;gap:12px;margin-bottom:48px}
.brand-icon{
  width:48px;height:48px;background:rgba(255,255,255,.15);border-radius:12px;
  display:flex;align-items:center;justify-content:center;font-size:22px;
  backdrop-filter:blur(10px);
}
.brand-name{font-family:'Sora',sans-serif;font-size:24px;font-weight:700}
.hero-text h1{font-family:'Sora',sans-serif;font-size:36px;font-weight:700;line-height:1.2;margin-bottom:16px}
.hero-text p{font-size:15px;color:rgba(255,255,255,.75);line-height:1.6}
.features{margin-top:48px;display:flex;flex-direction:column;gap:16px}
.feature{display:flex;align-items:center;gap:12px;color:rgba(255,255,255,.85);font-size:14px}
.feature-dot{width:8px;height:8px;background:#86efac;border-radius:50%;flex-shrink:0}

.right{
  width:440px;display:flex;align-items:center;justify-content:center;
  padding:40px;background:#fff;
}
.box{width:100%}
.box h2{font-family:'Sora',sans-serif;font-size:26px;font-weight:700;color:#1e293b;margin-bottom:6px}
.box .subtitle{font-size:14px;color:#64748b;margin-bottom:32px}
.form-group{margin-bottom:18px}
label{display:block;font-size:12.5px;font-weight:700;color:#374151;margin-bottom:6px;letter-spacing:.03em}
input{
  width:100%;padding:11px 14px;border:1.5px solid #e2e8f0;
  border-radius:10px;font-family:'Plus Jakarta Sans',sans-serif;
  font-size:14px;color:#1e293b;transition:border-color .15s;
}
input:focus{outline:none;border-color:#0d6e3f;box-shadow:0 0 0 3px rgba(13,110,63,.08)}
button{
  width:100%;padding:12px;background:#0d6e3f;color:#fff;border:none;
  border-radius:10px;font-family:'Plus Jakarta Sans',sans-serif;
  font-size:15px;font-weight:700;cursor:pointer;margin-top:6px;
  transition:all .15s;
}
button:hover{background:#065f46;transform:translateY(-1px);box-shadow:0 4px 16px rgba(13,110,63,.3)}
.flash-err{
  background:#fef2f2;color:#991b1b;border:1.5px solid #fecaca;
  border-radius:10px;padding:11px 14px;font-size:13px;margin-bottom:20px;
}
.hint{text-align:center;font-size:12px;color:#94a3b8;margin-top:20px}
</style>
</head>
<body>
<div class="left">
  <div class="left-content">
    <div class="brand">
      <div class="brand-icon">&#x2695;</div>
      <span class="brand-name">Nova Salud</span>
    </div>
    <div class="hero-text">
      <h1>Gestión farmacéutica inteligente</h1>
      <p>Controla tu inventario, ventas y alertas de stock desde un solo lugar.</p>
    </div>
    <div class="features">
      <div class="feature"><div class="feature-dot"></div>Control de inventario en tiempo real</div>
      <div class="feature"><div class="feature-dot"></div>Alertas automáticas de reposición</div>
      <div class="feature"><div class="feature-dot"></div>Registro de ventas con boleta</div>
      <div class="feature"><div class="feature-dot"></div>Panel de estadísticas del día</div>
    </div>
  </div>
</div>
<div class="right">
  <div class="box">
    <h2>Bienvenido</h2>
    <p class="subtitle">Ingresa tus credenciales para continuar</p>
    <?php if($flash): ?><div class="flash-err"><?= htmlspecialchars($flash['mensaje']) ?></div><?php endif; ?>
    <form method="POST">
      <div class="form-group">
        <label>CORREO ELECTRÓNICO</label>
        <input type="email" name="email" required placeholder="admin@novasalud.com" autofocus>
      </div>
      <div class="form-group">
        <label>CONTRASEÑA</label>
        <input type="password" name="password" required placeholder="••••••••">
      </div>
      <button type="submit">Ingresar al sistema</button>
    </form>
    <p class="hint">Nova Salud &copy; <?= date('Y') ?> — Sistema de Gestión Farmacéutica</p>
  </div>
</div>
</body>
</html>
