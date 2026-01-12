<?php /** @var array $book */ ?>
<div class="card">
  <h1 style="margin:0;">Editar livro</h1>

  <form method="post" action="/books/update" style="margin-top:12px;">
    <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf) ?>">
    <input type="hidden" name="id" value="<?= (int)$book['id'] ?>">

    <div class="grid">
      <div>
        <label class="muted" style="font-size:12px;font-weight:800;">Título *</label>
        <input name="title" required minlength="2" maxlength="160" value="<?= htmlspecialchars($book['title']) ?>">
      </div>
      <div>
        <label class="muted" style="font-size:12px;font-weight:800;">Autor</label>
        <input name="author" maxlength="160" value="<?= htmlspecialchars($book['author'] ?? '') ?>">
      </div>
      <div>
        <label class="muted" style="font-size:12px;font-weight:800;">Status</label>
        <select name="status">
          <?php foreach (['available','loaned','maintenance'] as $s): ?>
            <option value="<?= $s ?>" <?= ($book['status'] === $s) ? 'selected' : '' ?>>
              <?= htmlspecialchars($s) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div>
        <label class="muted" style="font-size:12px;font-weight:800;">Doador</label>
        <select name="donor_id">
          <option value="">—</option>
          <?php foreach ($donors as $d): ?>
            <option value="<?= (int)$d['id'] ?>" <?= ((int)($book['donor_id'] ?? 0) === (int)$d['id']) ? 'selected' : '' ?>>
              <?= htmlspecialchars($d['name']) ?>
            </option>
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
