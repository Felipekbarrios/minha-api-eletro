<?php

namespace App\Http\Controllers;

use App\Models\Estoque;
use Illuminate\Http\Request;

class EstoqueController extends Controller
{
    // Listar todos os produtos
    public function index()
    {
        $estoques = Estoque::all();
        return response()->json($estoques);
    }

    // Exibir formulário de criação (se for usar com Blade)
    public function create()
    {
        // return view('estoques.create');
    }

    // Armazenar novo produto
    public function store(Request $request)
    {
        $request->validate([
            'nomeprod' => 'required|string',
            'marcaprod' => 'required|string',
            'descprod' => 'required|string',
            'qtdprod' => 'required|integer',
            'dtentradaprod' => 'required|date',
            'dtsaidaprod' => 'required|date',
        ]);

        $estoque = Estoque::create($request->all());

        return response()->json($estoque, 201);
    }

    // Mostrar produto específico
    public function show($id)
    {
        $estoque = Estoque::findOrFail($id);
        return response()->json($estoque);
    }

    // Exibir formulário de edição (se for usar com Blade)
    public function edit($id)
    {
        // $estoque = Estoque::findOrFail($id);
        // return view('estoques.edit', compact('estoque'));
    }

    // Atualizar produto
    public function update(Request $request, $id)
    {
        $request->validate([
            'nomeprod' => 'required|string',
            'marcaprod' => 'required|string',
            'descprod' => 'required|string',
            'qtdprod' => 'required|integer',
            'dtentradaprod' => 'required|date',
            'dtsaidaprod' => 'required|date',
        ]);

        $estoque = Estoque::findOrFail($id);
        $estoque->update($request->all());

        return response()->json($estoque);
    }

    // Deletar produto
    public function destroy($id)
    {
        $estoque = Estoque::findOrFail($id);
        $estoque->delete();

        return response()->json(['message' => 'Produto deletado com sucesso']);
    }
}

