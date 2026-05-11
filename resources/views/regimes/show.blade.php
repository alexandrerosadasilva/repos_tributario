@extends('layouts.app')
@section('title', $regime->descricao)
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0 fw-bold"><i class="bi bi-receipt-cutoff me-2 text-primary"></i>{{ $regime->descricao }}</h4>
    <div class="d-flex gap-2">
        <a href="{{ route('regimes.edit', $regime) }}" class="btn btn-warning btn-sm">
            <i class="bi bi-pencil me-1"></i>Editar
        </a>
        <a href="{{ route('regimes.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Voltar
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header fw-semibold"><i class="bi bi-info-circle me-2"></i>Dados do Regime</div>
    <div class="card-body">
        <dl class="row mb-0">
            <dt class="col-sm-3 text-muted">ID</dt>
            <dd class="col-sm-9">{{ $regime->Id_Regime }}</dd>

            <dt class="col-sm-3 text-muted">Descrição</dt>
            <dd class="col-sm-9 fw-semibold">{{ $regime->descricao }}</dd>

            <dt class="col-sm-3 text-muted">Status</dt>
            <dd class="col-sm-9">
                @if($regime->Ativo)
                    <span class="badge bg-success">Ativo</span>
                @else
                    <span class="badge bg-secondary">Inativo</span>
                @endif
            </dd>

            <dt class="col-sm-3 text-muted">Cadastrado em</dt>
            <dd class="col-sm-9">{{ $regime->data_create?->format('d/m/Y H:i') }}</dd>
        </dl>
    </div>
    <div class="card-footer border-0">
        <form method="POST" action="{{ route('regimes.destroy', $regime) }}"
              onsubmit="return confirm('Confirma a exclusão do regime {{ addslashes($regime->descricao) }}?')">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-outline-danger btn-sm">
                <i class="bi bi-trash me-1"></i>Excluir
            </button>
        </form>
    </div>
</div>
@endsection
