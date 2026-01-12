<?php
/** @var string $viewFile */
/** @var string $title */
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= htmlspecialchars($title ?? 'Community Library') ?></title>
  <style>
    :root{ --bg:#0b1220; --card:#101a31; --text:#e6edf3; --muted:#9fb0c0; --b:rgba(255,255,255,.1); --r:16px; }
    body{ margin:0; font-family:system-ui,Segoe UI,Roboto,Arial; background:var(--bg); color:var(--text); }
    a{ color:#6ee7ff; text-decoration:none; }
    .wrap{ width:min(100% - 32px, 980px); margin:0 auto; padding:28px 0; }
    .nav{ display:flex; gap:14px; flex-wrap:wrap; align-items:center; justify-content:space-between; padding:18px 0; border-bottom:1px solid var(--b); }
    .nav a{ font-weight:800; }
    .card{ background:rgba(16,26,49,.85); border:1px solid var(--b); border-radius:var(--r); padding:16px; margin-top:16px; }
    .muted{ color:var(--muted); }
    input,select{ width:100%; padding:10px 12px; border-radius:12px; border:1px solid var(--b); background:rgba(255,255,255,.04); color:var(--text); }
    button{ padding:10px 12px; border-radius:12px; border:1px solid var(--b); background:rgba(255,255,255,.06); color:var(--text); cursor:pointer; font-weight:700; }
    button.danger{ border-color: rgba(255,107,107,.35); color: rgba(255,107,107,.95); }
    .grid{ display:grid; gap:12px; grid-template-columns: 1fr 1fr; }
    @media(max-width:720px){ .grid{ grid-template-columns:1fr; } }
    table{ width:100%; border-collapse: collapse; }
    th,td{ padding:10px; border-bottom:1px solid var(--b); text-align:left; vertical-align:top; }
    .pill{ display:inline-block; padding:4px 10px; border:1px solid var(--b); border-radius:999px; font-size:12px; color:var(--muted); }
  </style>
</head>
<body>
  <div class="wrap">
    <div class="nav">
      <div>
        <div style="font-size:18px;font-weight:900;">Community Library 📚</div>
        <div class="muted" style="font-size:13px;">Organize doações e acesso à leitura</div>
      </div>
      <div style="display:flex;gap:12px;flex-wrap:wrap;">
        <a href="/">Início</a>
        <a href="/books">Livros</a>
        <a href="/donors">Doadores</a>
      </div>
    </div>

    <?php require $viewFile; ?>

    <p class="muted" style="margin-top:22px;font-size:13px;">
      Projeto de portfólio (MVC simples) — dados de demo.
    </p>
  </div>
</body>
</html>
