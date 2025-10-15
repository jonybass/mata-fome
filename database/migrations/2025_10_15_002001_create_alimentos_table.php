<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


class CreateAlimentosTable extends Migration
{
public function up()
{
Schema::create('alimentos', function (Blueprint $table) {
$table->id();
$table->foreignId('vendedor_id')->constrained('vendedores')->onDelete('cascade');
$table->string('nome');
$table->string('tipo'); // ex: salgados, doces, bebidas
$table->text('descricao')->nullable();
$table->string('foto')->nullable(); // caminho da imagem
$table->decimal('preco_minimo', 8, 2);
$table->decimal('preco_maximo', 8, 2);
$table->integer('quantidade');
$table->boolean('ativo')->default(true);
$table->timestamps();
});
}


public function down()
{
Schema::dropIfExists('alimentos');
}
};

