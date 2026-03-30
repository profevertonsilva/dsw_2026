<h1>Cadastro de Alunos Dentro da Dashboard </h1>
<form action="/dashboard/alunos/cadastrar" method="POST">
    <label>Nome</label>
    <input type="text" id="name" name="name" />
    <label>mensagem</label>
    <textarea type="text" id="msg" name="msg" ></textarea>
    <label>Senha</label>
    <input type="password" name="senha" id="senha" />
    <br />
    <input type="submit" value="cadastrar">
</form>