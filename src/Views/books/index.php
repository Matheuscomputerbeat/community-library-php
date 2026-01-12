<?php /** @var array $books */ ?>
<div class="card">
  <div style="display:flex;align-items:flex-end;justify-content:space-between;gap:12px;flex-wrap:wrap;">
    <div>
      <h1 style="margin:0;">Livros</h1>
      <p class="muted">Inventário básico de livros doados.</p>
    </div>
    <a href="/books/create"><button>Novo livro</button></a>
  </div>

  <form method="get" action="/books" style="margin-top:12px;">
    <div class="grid">
      <div>
        <label class="muted" style="font-size:12px;font-weight:800;">Buscar</label>
        <input name="q" value="<?= htmlspecialchars($q ?? '') ?>" placeholder="Título ou autor..." />
      </div>
      <div style="display:flex;align-items:end;">
        <button style="width:100%;">Filtrar</button>
      </div>
    </div>
  </form>

  <div style="overflow:auto;margin-top:12px;">
    <table>
      <thead>
        <tr>
          <th>Título</th>
          <th>Autor</th>
          <th>Status</th>
          <th>Doador</th>
          <th>Ações</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($books as $b): ?>
        <tr>
          <td><?= htmlspecialchars($b['title']) ?></td>
          <td><?= htmlspecialchars($b['author'] ?? '-') ?></td>
          <td><span class="pill"><?= htmlspecialchars($b['status']) ?></span></td>
          <td><?= htmlspecialchars($b['donor_name'] ?? '-') ?></td>
          <td>
            <a href="/books/edit?id=<?= (int)$b['id'] ?>"><button>Editar</button></a>
            <form method="post" action="/books/delete" style="display:inline;">
              <input type="hidden" name="_csrf" value="<?= htmlspecialchars(App\Core\Csrf::token()) ?>">
              <input type="hidden" name="id" value="<?= (int)$b['id'] ?>">
              <button class="danger" onclick="return confirm('Excluir este livro?')">Excluir</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
