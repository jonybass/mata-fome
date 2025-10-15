<?php 
namespace App\Models;
use App\Models\Vendedor;
use App\Http\Controllers\AlimentoController;
use App\Http\Controllers\VendedorController;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Alimento extends Model
{
use HasFactory;


protected $table = 'alimentos';


protected $fillable = [
'vendedor_id','nome','tipo','descricao','foto','preco_minimo','preco_maximo','quantidade','ativo'
];


public function vendedor()
{
return $this->belongsTo(Vendedor::class);
}
}

?>