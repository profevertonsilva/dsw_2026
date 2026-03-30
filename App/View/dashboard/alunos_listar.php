
<table>
    <tr>
        <td>ID</td>
        <td>NOME</td>
        <td>SENHA</td>
        <td>AÇÕES</td>
</tr>
<?php

    foreach($this->getView()->alunos as $aluno){
?>
    <tr>
        <td><?=($aluno->__get('id'));?></td>
        <td><?=($aluno->__get('nome'));?></td>
        <td><?=($aluno->__get('senha'));?></td>
        <td>
            <a href="/dashboard/alunos/editar/<?=($aluno->__get('id'));?>">Editar</a>
            <a href="/dashboard/alunos/excluir/<?=($aluno->__get('id'));?>">Excluir</a>
        </td>
    <tr>

<?php
    }

?>
</table>

