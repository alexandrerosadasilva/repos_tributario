@extends('layouts.app')

@section('title', $cliente->nome)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0 fw-bold"><i class="bi bi-person-badge me-2 text-primary"></i>{{ $cliente->nome }}</h4>
    <div class="d-flex gap-2">
        <a href="{{ route('clientes.edit', $cliente) }}" class="btn btn-warning btn-sm">
            <i class="bi bi-pencil me-1"></i>Editar
        </a>
        <a href="{{ route('clientes.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Voltar
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-8">
        <div class="card h-100">
            <div class="card-header fw-semibold">
                <i class="bi bi-info-circle me-2"></i>Dados do Cliente
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4 text-muted">Nome</dt>
                    <dd class="col-sm-8 fw-semibold">{{ $cliente->nome }}</dd>

                    <dt class="col-sm-4 text-muted">E-mail</dt>
                    <dd class="col-sm-8">{{ $cliente->email }}</dd>

                    <dt class="col-sm-4 text-muted">CPF/CNPJ</dt>
                    <dd class="col-sm-8 font-monospace">{{ $cliente->cpf_cnpj }}</dd>

                    <dt class="col-sm-4 text-muted">Telefone</dt>
                    <dd class="col-sm-8">{{ $cliente->telefone ?? '—' }}</dd>

                    <dt class="col-sm-4 text-muted">Endereço</dt>
                    <dd class="col-sm-8">{{ $cliente->endereco ?? '—' }}</dd>

                    <dt class="col-sm-4 text-muted">Cidade / UF</dt>
                    <dd class="col-sm-8">
                        {{ $cliente->cidade ? $cliente->cidade . ' / ' . $cliente->uf : '—' }}
                    </dd>

                    <dt class="col-sm-4 text-muted">CEP</dt>
                    <dd class="col-sm-8">{{ $cliente->cep ?? '—' }}</dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header fw-semibold">
                <i class="bi bi-tag me-2"></i>Classificação
            </div>
            <div class="card-body d-flex flex-column gap-3">
                <div>
                    <small class="text-muted d-block mb-1">Tipo</small>
                    <span class="badge fs-6 {{ $cliente->tipo === 'PF' ? 'bg-info' : 'bg-purple' }}"
                          style="{{ $cliente->tipo === 'PJ' ? 'background:#6f42c1!important' : '' }}">
                        {{ $cliente->tipo === 'PF' ? 'Pessoa Física' : 'Pessoa Jurídica' }}
                    </span>
                </div>
                <div>
                    <small class="text-muted d-block mb-1">Status</small>
                    @if($cliente->ativo)
                        <span class="badge fs-6 bg-success">Ativo</span>
                    @else
                        <span class="badge fs-6 bg-secondary">Inativo</span>
                    @endif
                </div>
                <div>
                    <small class="text-muted d-block mb-1">Cadastrado em</small>
                    <span>{{ $cliente->created_at->format('d/m/Y H:i') }}</span>
                </div>
                <div>
                    <small class="text-muted d-block mb-1">Última atualização</small>
                    <span>{{ $cliente->updated_at->format('d/m/Y H:i') }}</span>
                </div>
            </div>
            <div class="card-footer border-0">
                <form method="POST" action="{{ route('clientes.destroy', $cliente) }}"
                      onsubmit="return confirm('Confirma a exclusão de {{ addslashes($cliente->nome) }}?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger w-100 btn-sm">
                        <i class="bi bi-trash me-1"></i>Excluir Cliente
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mt-2">
    <div class="col-12">
        <div class="card">
            <div class="card-header fw-semibold">
                <i class="bi bi-calculator me-2 text-success"></i>Ações Tributárias
            </div>
            <div class="card-body">
                @if($cliente->simplesNacional)
                <div class="row g-3">
                    <div class="col-md-6 col-lg-3">
                        <a href="{{ route('simples-nacional.calculadora', $cliente) }}" class="btn btn-primary w-100">
                            <i class="bi bi-calculator me-2"></i>
                            <div style="font-size: 0.9rem; line-height: 1.3;">
                                Calculadora<br>
                                <span style="font-size: 0.75rem; opacity: 0.8;">Simples Nacional</span>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <a href="{{ route('simples-nacional.cliente-regime', $cliente) }}" class="btn btn-info w-100">
                            <i class="bi bi-gear me-2"></i>
                            <div style="font-size: 0.9rem; line-height: 1.3;">
                                Regime<br>
                                <span style="font-size: 0.75rem; opacity: 0.8;">Configurar</span>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <a href="{{ route('simples-nacional.historico', $cliente) }}" class="btn btn-outline-info w-100">
                            <i class="bi bi-clock-history me-2"></i>
                            <div style="font-size: 0.9rem; line-height: 1.3;">
                                Histórico<br>
                                <span style="font-size: 0.75rem; opacity: 0.8;">de Alterações</span>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="p-3 border rounded text-center" style="background: #f8f9fa;">
                            <small class="d-block text-muted mb-2">Regime Ativo</small>
                            <strong class="d-block" style="font-size: 0.95rem;">
                                Anexo {{ $cliente->simplesNacional->anexo->numero }}
                            </strong>
                            <small class="text-muted d-block" style="font-size: 0.8rem;">
                                R$ {{ number_format($cliente->simplesNacional->receita_anual, 0, ',', '.') }}/ano
                            </small>
                        </div>
                    </div>
                </div>
                @else
                <div class="alert alert-warning mb-0">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <strong>Nenhum regime tributário vinculado.</strong>
                    <a href="{{ route('simples-nacional.cliente-regime', $cliente) }}" class="alert-link ms-2">
                        Configurar regime →
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
