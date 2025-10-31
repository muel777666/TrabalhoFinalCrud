<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    // Ajuste de nomes de views para 'Categorias.*'
    public function index()
    {
        $categorias = Categoria::all();
        return view('Categorias.index', compact('categorias'));
    }

    public function create()
    {
        return view('Categorias.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required',
            'descricao' => 'nullable'
        ]);

        Categoria::create($request->all());
        return redirect()->route('categorias.index')
            ->with('success', 'Categoria criada com sucesso.');
    }

    public function show(Categoria $categoria)
    {
        $categoria->load('produtos');
        return view('Categorias.show', compact('categoria'));
    }

    public function edit(Categoria $categoria)
    {
        return view('Categorias.edit', compact('categoria'));
    }

    public function update(Request $request, Categoria $categoria)
    {
        $request->validate([
            'nome' => 'required',
            'descricao' => 'nullable'
        ]);

        $categoria->update($request->all());
        return redirect()->route('categorias.index')
            ->with('success', 'Categoria atualizada com sucesso.');
    }

    public function destroy(Categoria $categoria)
    {
        $categoria->delete();
        return redirect()->route('categorias.index')
            ->with('success', 'Categoria excluída com sucesso.');
    }
}
