<?php

namespace App\Controller;

use FW\Controller\Action;
use App\DAO\AlunosDAO;
use App\Model\AlunosModel;


class AlunosController extends Action{

    public function listar(){
        $title = "alunos";
        $title_pagina = "Listagem de Alunos";
        $this->getView()->title = $title;
        $this->getView()->title_pagina = $title_pagina;

        $alunosDAO = new AlunosDAO();
        $alunos = $alunosDAO->listar();

        $this->getView()->alunos = $alunos;

        /*  var_dump($this->getView()->alunos);
        exit;  */



        $this->render('../dashboard/alunos_listar', 'dashboard');
    }
    public function cadastro(){
        $title = "alunos";
        $title_pagina = "Cadastro de Alunos";

        

        $this->getView()->title = $title;
        $this->getView()->title_pagina = $title_pagina;

        $this->render('../dashboard/alunos_cadastro', 'dashboard');
    }

    public function cadastrar(){

        $nome = $_POST['name'];
        $senha = $_POST['senha'];

        $alunosModel = new AlunosModel();
        $alunosModel->__set("nome", $nome);
        $alunosModel->__set("senha", hash('sha256',$senha));


        $alunosDAO = new AlunosDAO();
        $alunosDAO->inserir($alunosModel);



        

    }


    public function editar(){

        $title = "alunos";
        $title_pagina = "Edição de Alunos";      

        $this->getView()->title = $title;
        $this->getView()->title_pagina = $title_pagina;


        $id = $this->getParams()[0];

        $alunosDAO = new AlunosDAO();
        $aluno = $alunosDAO->buscarPorId($id);


        $this->getView()->aluno = $aluno;

        
        $this->render('../dashboard/alunos_editar', 'dashboard');


    }
    
    
    

    public function validaAutenticacao() {

        
    }
}
