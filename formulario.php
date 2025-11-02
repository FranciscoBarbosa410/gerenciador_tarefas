<form>
    <div class="form-check-label">
        <input type="hidden" name="id" value="<?php echo $tarefa['id']; ?>" />
    
        <fieldset>
            <legend>Nova tarefa</legend>
            <label class="form-label">
                Tarefa:
                <input type="text" name="nome" value="<?php echo $tarefa['nome']; ?>" />
            </label>
            <label class="form-label">
                Descrição (Opicional):
                <textarea name="descricao">
                    <?php echo $tarefa['descricao']; ?>
                </textarea>
            </label>
            <label class="form-label">
                Prazo (Opicional):
                <input type="text" name="prazo" value="<?php echo traduz_data_para_exibir($tarefa['prazo']); ?>" />
            </label>
            <fieldset>
                <div class="form-check">
                    <legend>Prioridade</legend>
                    <label class="form-check-label">
                        <input type="radio" name="prioridade" value="1" <?php echo ($tarefa['prioridade'] == 1) ? 'checked' : '';?> />Baixa
        
                        <input type="radio" name="prioridade" value="2" <?php echo ($tarefa['prioridade'] == 2) ? 'checked' : '';?> />Média
        
                        <input type="radio" name="prioridade" value="3" <?php echo ($tarefa['prioridade'] == 3) ? 'checked' : '';?> />Alta
                    </label>
                </div>
            </fieldset>
    
            <div class="form-check">
                <label class="form-check-label">
                    Tarefa concluída:
                    <input type="checkbox" name="concluida" value="1" <?php echo ($tarefa['concluida'] == 1) ? 'checked' : ''; ?>/>
                </label>
            </div>
    
            <input type="submit" class="btn btn-primary" value="<?php echo ($tarefa['id'] > 0) ? 'Atualizar' : 'Cadastrar'; ?> " />
        </fieldset>
    </div>
</form>