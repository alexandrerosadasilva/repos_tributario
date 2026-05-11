@extends('layouts.app')

@section('title', 'Regime Tributário - ' . $cliente->nome)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0 fw-bold"><i class="bi bi-person-badge me-2 text-primary"></i>{{ $cliente->nome }}</h4>
    <a href="{{ route('clientes.show', $cliente) }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Voltar
    </a>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header fw-semibold">
                <i class="bi bi-gear me-2"></i>Vincular Regime Tributário
            </div>
            <div class="card-body">
                @if($cliente->simplesNacional)
                <div class="alert alert-info mb-4">
                    <strong>Regime Ativo:</strong> Anexo {{ $cliente->simplesNacional->anexo->numero }}
                    <br><small class="text-muted">Receita Anual: R$ {{ number_format($cliente->simplesNacional->receita_anual, 2, ',', '.') }}</small>
                </div>
                @endif

                <form method="POST" action="{{ route('simples-nacional.salvar-cliente-regime', $cliente) }}">
                    @csrf

                    <div class="mb-3">
                        <label for="anexo_id" class="form-label fw-semibold">Selecione o Anexo/Regime <span class="text-danger">*</span></label>
                        <select id="anexo_id" name="anexo_id" class="form-select @error('anexo_id') is-invalid @enderror" required>
                            <option value="">-- Escolher --</option>
                            @foreach($anexos as $anexo)
                                <option value="{{ $anexo->id }}" {{ old('anexo_id') == $anexo->id ? 'selected' : '' }}>
                                    Anexo {{ $anexo->numero }} - {{ $anexo->descricao }}
                                </option>
                            @endforeach
                        </select>
                        @error('anexo_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label for="receita_anual" class="form-label fw-semibold">Receita Anual (R$) <span class="text-danger">*</span></label>
                        <input type="number" id="receita_anual" name="receita_anual"
                               class="form-control @error('receita_anual') is-invalid @enderror"
                               value="{{ old('receita_anual', $cliente->simplesNacional->receita_anual ?? '') }}"
                               step="0.01" min="0" required>
                        @error('receita_anual')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i>Salvar Regime
                        </button>
                        <a href="{{ route('clientes.show', $cliente) }}" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header fw-semibold">Informações do Cliente</div>
            <div class="card-body">
                <dl class="row mb-0" style="font-size:.9rem">
                    <dt class="col-5">Tipo:</dt>
                    <dd class="col-7"><span class="badge bg-info">{{ $cliente->tipo }}</span></dd>

                    <dt class="col-5">Email:</dt>
                    <dd class="col-7">{{ $cliente->email }}</dd>

                    <dt class="col-5">CPF/CNPJ:</dt>
                    <dd class="col-7 font-monospace">{{ $cliente->cpf_cnpj }}</dd>
                </dl>
            </div>
        </div>
    </div>
</div>
@endsection
