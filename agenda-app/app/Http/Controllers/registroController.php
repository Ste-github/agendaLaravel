<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\registroModel;

class registroController extends Controller
{
    public function paginaInicial(){
        return view('paginas.index'); //o view é a pasta, retorna a pagina que esta dentro da view /paginas
    }//fim da pagina inical 

    public function cad(){
        return view('paginas.cadastrar'); //
    }//fim do metodo que direciona para a pagina cadastrar

    public function inserir(Request $request)
    { 
        $data = $request->input('dataEvento');//coletando a data 
        $descricao = $request->input('descricao');//coletando a descricao 
        //chamar a model = inserir os dados no banco = mandar o comando 
        $model = new registroModel();
        $model->dataEvento = $data;
        $model->descricao = $descricao;
        //efetivar a inserção no banco 
        $model->save();
        //Depois de cadastrar permanece na pagina vazia ouuuuuu vai para outra
        return redirect('/cadastrar');
    }// fim do metodo inserir

    public function consultar(){
        $ids = registroModel::all();
        return view('paginas.consultar', compact('ids'));
    }// fim do consultar










}// fim da classe
