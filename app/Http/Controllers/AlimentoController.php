<?php

namespace App\Http\Controllers;

use App\Models\Alimento;
use Illuminate\Http\Request;

class AlimentoController extends Controller
{
    // Lista pública de alimentos
  public function listarPublico(Request $r)
{
    // NÃO LIMPAR O CARRINHO AQUI
    $tipo = $r->query('tipo'); // filtro opcional
    $query = Alimento::where('ativo', true);
    if ($tipo) $query->where('tipo', $tipo);
    $alimentos = $query->get();

    return view('alimentos.index', compact('alimentos'));
}



    // Mostra formulário para criar alimento
    public function criar()
    {
        if (!session('vendedor_id')) return redirect()->route('vendedor.login');

        return view('alimentos.criar');
    }

    // Armazena alimento no banco
    public function armazenar(Request $r)
    {
        if (!session('vendedor_id')) return redirect()->route('vendedor.login');

        $r->validate([
            'nome' => 'required',
            'tipo' => 'required',
            'foto' => 'required|image',
            'preco_minimo' => 'required|numeric',
            'preco_maximo' => 'required|numeric',
            'quantidade' => 'required|integer|min:1'
        ]);

        // salvar foto simples
        $caminho = $r->file('foto')->store('public/fotos');

        Alimento::create([
            'vendedor_id' => session('vendedor_id'),
            'nome' => $r->nome,
            'tipo' => $r->tipo,
            'descricao' => $r->descricao,
            'foto' => $caminho,
            'preco_minimo' => $r->preco_minimo,
            'preco_maximo' => $r->preco_maximo,
            'quantidade' => $r->quantidade,
            'ativo' => true
        ]);

        return redirect()->route('painel.vendedor')->with('sucesso', 'Alimento cadastrado');
    }

    // Excluir alimento
    public function excluir($id)
    {
        $al = Alimento::findOrFail($id);
        if ($al->vendedor_id != session('vendedor_id')) abort(403);

        $al->delete();

        return back()->with('sucesso', 'Alimento excluído');
    }
}
