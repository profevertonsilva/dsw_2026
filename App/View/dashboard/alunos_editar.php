<h1>Cadastro de Alunos Dentro da Dashboard </h1>

<form action="/dashboard/alunos/atualizar" method="POST">
    <label>Nome</label>
    <input type="text" id="name" name="name" value="<?= $this->getView()->aluno->__get('nome');?>"/>
    <label>mensagem</label>
    <textarea type="text" id="msg" name="msg"  ></textarea>
    <label>Senha</label>
    <input type="password" name="senha" id="senha"  value="<?= $this->getView()->aluno->__get('senha');?> "/>
    <br />
    <input type="submit" value="cadastrar">
</form>