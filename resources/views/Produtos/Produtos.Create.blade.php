@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Criar Novo Produto</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('produtos.store') }}">
                        @csrf

                        <div class="form-group">
                            <label for="nome">Nome do Produto</label>
                            <input type="text" class="form-control" id="nome" name="nome" required>
                        </div>

                        <div class="form-group">
                            <label for="descricao">Descrição</label>
                            <textarea class="form-control" id="descricao" name="descricao" rows="3"></textarea>
                        </div>

                        <div class="form-group">
                            <label for="preco">Preço</label>
                            <input type="number" class="form-control" id="preco" name="preco" step="0.01" required>
                        </div>

                        <div class="form-group">
                            <label for="quantidade">Quantidade em Estoque</label>
                            <input type="number" class="form-control" id="quantidade" name="quantidade" required>
                        </div>

                        <button type="submit" class="btn btn-primary mt-3">Salvar Produto</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection