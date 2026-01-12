<?php /** @var array $donors */ ?>
<div class="card">
  <h1 style="margin:0;">Novo livro</h1>
  <p class="muted">Registre um livro doado.</p>

  <form method="post" action="/books/store" style="margin-top:12px;">
    <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf) ?>">

    <div class="grid">
      <div>
        <label class="muted" style="font-size:12px;font-weight:800;">Título *</label>
        <input name="title" required minlength="2" maxlength="160">
      </div>
      <div>
        <label class="muted" style="font-size:12px;font-weight:800;">Autor</label>
        <input name="author" maxlength="160">
      </div>
      <div>
        <label class="muted" style="font-size:12px;font-weight:800;">Doador (opcional)</label>
        <select name="donor_id">
          <option value="">—</option>
          <?php foreach ($donors as $d): ?>
            <option value="<?= (int)$d['id'] ?>"><?= htmlspecialchars($d['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <div style="margin-top:12px;display:flex;gap:10px;">
      <a href="/books"><button type="button">Voltar</button></a>
      <button>Salvar</button>
    </div>
  </form>
</div>
