<table class="table table-bordered">
        <tr>
            <th>Tarefas</th>
            <th>Descrição</th>
            <th>Prazo</th>
            <th>Prioridade</th>
            <th>Concluída</th>
            <th>Opções</th>
        </tr>

        <?php foreach ($lista_tarefas as $tarefa) : ?>
            <tr>
                <td><?php echo $tarefa['nome']; ?></td>
                <td><?php echo $tarefa['descricao']; ?></td>
                <td>
                    <?php echo traduz_data_para_exibir($tarefa['prazo']); ?>
                </td>
                <td>
                    <?php echo traduz_prioridade($tarefa['prioridade']); ?>
                </td>
                <td>
                    <?php echo traduz_concluida($tarefa['concluida']); ?>
                </td>
                <td>
                    <a class="btn btn-success" href="editar.php?id=<?php echo $tarefa['id'];?>">
                        Editar
                    </a>
                    <a class="btn btn-danger" href="remover.php?id=<?php echo $tarefa['id'];?>">
                        Remover
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>

    </table>