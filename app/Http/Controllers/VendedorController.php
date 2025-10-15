<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vendedor;
use Illuminate\Support\Facades\Hash;

class VendedorController extends Controller
{
    // Exibe formulário de cadastro
    public function mostrarFormCadastro()
    {
        return view('vendedores.cadastrar');
    }

    // Cadastra novo vendedor
    public function cadastrar(Request $r)
    {
        $r->validate([
            'nome' => 'required',
            'email' => 'required|email|unique:vendedores,email',
            'senha' => 'required|min:6'
        ]);

        $v = Vendedor::create([
            'nome' => $r->nome,
            'email' => $r->email,
            'senha' => bcrypt($r->senha),
            'telefone' => $r->telefone
        ]);

        return redirect()->route('vendedor.login')->with('sucesso', 'Cadastro feito, faça login');
    }

    // Exibe formulário de login
    public function mostrarFormLogin()
    {
        return view('vendedores.login');
    }

    // Autentica vendedor
    public function login(Request $r)
    {
        $r->validate(['email' => 'required|email', 'senha' => 'required']);

        $v = Vendedor::where('email', $r->email)->first();
        if (!$v || !Hash::check($r->senha, $v->senha)) {
            return back()->withErrors(['msg' => 'Credenciais inválidas']);
        }

        // sessão simples
        session(['vendedor_id' => $v->id]);
        return redirect()->route('painel.vendedor');
    }

    // Logout do vendedor
    public function logout()
    {
        session()->forget('vendedor_id');
        return redirect()->route('home');
    }

    // Painel do vendedor
    public function painel()
    {
        $vendedor = Vendedor::find(session('vendedor_id'));
        if (!$vendedor) return redirect()->route('vendedor.login');
        return view('vendedores.painel', compact('vendedor'));
    }
}
