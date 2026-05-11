@extends('layouts.app')
@section('title', 'DRE #' . $dreCliente->Id_Dre)
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0 fw-bold"><i class="bi bi-file-earmark-bar-graph me-2 text-primary"></i>DRE #{{ $dreCliente->Id_Dre }}</h4>
    <div class="d-flex gap-2">
        <a href="{{ route('dre-clientes.edit', $dreCliente) }}" class="btn btn-warning btn-sm">
            <i class="bi bi-pencil me-1"></i>Editar
        </a>
        <a href="{{ route('dre-clientes.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Voltar
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header fw-semibold"><i class="bi bi-info-circle me-2"></i>Dados do Vínculo</div>
    <div class="card-body">
        <dl class="row mb-0">
            <dt class="col-sm-3 text-muted">ID DRE</dt>
            <dd class="col-sm-9">{{ $dreCliente->Id_Dre }}</dd>

            <dt class="col-sm-3 text-muted">Cliente</dt>
            <dd class="col-sm-9 fw-semibold">{{ $dreCliente->cliente->nome ?? '—' }}</dd>

            <dt class="col-sm-3 text-muted">CPF / CNPJ</dt>
            <dd class="col-sm-9 font-monospace">{{ $dreCliente->cliente->cpf_cnpj ?? '—' }}</dd>

            <dt class="col-sm-3 text-muted">E-mail</dt>
            <dd class="col-sm-9">{{ $dreCliente->cliente->email ?? '—' }}</dd>

            <dt class="col-sm-3 text-muted">Tipo</dt>
            <dd class="col-sm-9">
                @if($dreCliente->cliente)
                    <span class="badge {{ $dreCliente->cliente->tipo === 'PF' ? 'bg-info' : 'bg-purple' }}"
                          style="{{ $dreCliente->cliente->tipo === 'PJ' ? 'background:#6f42c1!important' : '' }}">
                        {{ $dreCliente->cliente->tipo === 'PF' ? 'Pessoa Física' : 'Pessoa Jurídica' }}
                    </span>
                @endif
            </dd>

            <dt class="col-sm-3 text-muted">Cadastrado em</dt>
            <dd class="col-sm-9">{{ $dreCliente->created_at->format('d/m/Y H:i') }}</dd>
        </dl>
    </div>
    <div class="card-footer border-0">
        <form method="POST" action="{{ route('dre-clientes.destroy', $dreCliente) }}"
              onsubmit="return confirm('Confirma a exclusão deste vínculo DRE?')">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-outline-danger btn-sm">
                <i class="bi bi-trash me-1"></i>Excluir
            </button>
        </form>
    </div>
</div>
@endsection
