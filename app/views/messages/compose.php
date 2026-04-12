
<div class="page-header">
    <h1 class="page-title">Nova Mensagem</h1>
    <a href="/messages" class="btn btn-outline">← Voltar</a>
</div>

<div class="card" style="max-width:700px">
    <form method="POST" action="/messages/send" novalidate>
        <?= csrf_input() ?>
        <div class="card-body">
            <div class="form-group">
                <label class="form-label required">Para</label>
                <select name="receiver_id" class="form-control" required>
                    <option value="">Selecione o destinatário...</option>
                    <?php foreach ($contacts as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= $toId===$c['id']?'selected':''?>>
                        <?= h($c['name']) ?> (<?= match($c['role']??''){
                            'admin'=>'Admin','owner'=>'Proprietário','tenant'=>'Inquilino',default=>''
                        } ?>)
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label required">Assunto</label>
                <input type="text" name="subject" class="form-control" required maxlength="255"
                       placeholder="Assunto da mensagem...">
            </div>
            <div class="form-group">
                <label class="form-label required">Mensagem</label>
                <textarea name="body" class="form-control" rows="8" required
                          placeholder="Escreva sua mensagem..."></textarea>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Enviar Mensagem</button>
            <a href="/messages" class="btn btn-outline ml-2">Cancelar</a>
        </div>
    </form>
</div>
