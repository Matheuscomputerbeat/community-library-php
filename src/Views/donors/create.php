<div class="card">
  <h1 style="margin:0;">Novo doador</h1>

  <form method="post" action="/donors/store" style="margin-top:12px;">
    <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf) ?>">

    <div class="grid">
      <div>
        <label class="muted" style="font-size:12px;font-weight:800;">Nome *</label>
        <input name="name" required minlength="2" maxlength="120">
      </div>
      <div>
        <label class="muted" style="font-size:12px;font-weight:800;">Telefone</label>
        <input name="phone" maxlength="40">
      </div>
    </div>

    <div style="margin-top:12px;display:flex;gap:10px;">
      <a href="/donors"><button type="button">Voltar</button></a>
      <button>Salvar</button>
    </div>
  </form>
</div>
