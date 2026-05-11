@extends('layouts.app')
@section('title', 'Editar CNAE')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0 fw-bold"><i class="bi bi-pencil-square me-2 text-warning"></i>Editar CNAE</h4>
    <a href="{{ route('cnaes.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Voltar
    </a>
</div>
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('cnaes.update', $cnae) }}">
            @csrf @method('PUT')
            @include('cnaes._form')
            <hr>
            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('cnaes.show', $cnae) }}" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-warning">
                    <i class="bi bi-check-lg me-1"></i>Atualizar CNAE
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
