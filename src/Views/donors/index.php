<?php /** @var array $donors */ ?>
<div class="card">
  <div style="display:flex;align-items:flex-end;justify-content:space-between;gap:12px;flex-wrap:wrap;">
    <div>
      <h1 style="margin:0;">Doadores</h1>
      <p class="muted">Pessoas/organizações que doaram livros.</p>
    </div>
    <a href="/donors/create"><button>Novo doador</button></a>
  </div>

  <div style="overflow:auto;margin-top:12px;">
    <table>
      <thead>
        <tr>
          <th>Nome</th>
          <th>Telefone</th>
          <th>Criado em</th>
          <th>Ações</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($donors as $d): ?>
        <tr>
          <td><?= htmlspecialchars($d['name']) ?></td>
          <td><?= htmlspecialchars($d['phone'] ?? '-') ?></td>
          <td><?= htmlspecialchars($d['created_at']) ?></td>
          <td>
            <form method="post" action="/donors/delete" style="display:inline;">
              <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf) ?>">
              <input type="hidden" name="id" value="<?= (int)$d['id'] ?>">
              <button class="danger" onclick="return confirm('Excluir doador?')">Excluir</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
