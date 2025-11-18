<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        //Criar o meu schema = banco
        Schema::create('registro', function (Blueprint $table){     //nome e estrutura da tabela do banco
                $table->increments('id');//criar coluna, increment é sempre int e sequencial (inteiro)
                $table->date('dataEvento');
                $table->longText('descricao'); //texto
                $table->timestamps(); //data e hora do registro        
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('registro'); // ou seja, se tiver uma tabela chamada registro apaga e cria uma nova 
    }//fim do down
};
