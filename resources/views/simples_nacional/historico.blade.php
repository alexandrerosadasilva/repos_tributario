@extends('layouts.app')

@section('title', 'Histórico de Alterações - ' . $cliente->nome)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0 fw-bold"><i class="bi bi-clock-history me-2 text-primary"></i>Histórico de Alterações</h4>
    <a href="{{ route('clientes.show', $cliente) }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Voltar
    </a>
</div>

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card mb-4">
            <div class="card-header fw-semibold">
                <i class="bi bi-person-badge me-2"></i>{{ $cliente->nome }}
            </div>
            <div class="card-body text-muted small">
                <dl class="row mb-0">
                    <dt class="col-3">CPF/CNPJ:</dt>
                    <dd class="col-9 font-monospace">{{ $cliente->cpf_cnpj }}</dd>
                    <dt class="col-3">Email:</dt>
                    <dd class="col-9">{{ $cliente->email }}</dd>
                </dl>
            </div>
        </div>

        @if($auditorias->isEmpty())
        <div class="alert alert-info">
            <i class="bi bi-info-circle me-2"></i>
            Nenhuma alteração registrada para este cliente.
        </div>
        @else
        <div class="card">
            <div class="card-header fw-semibold">
                <i class="bi bi-list-ul me-2"></i>Registro de Alterações ({{ $auditorias->count() }} alterações)
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 120px;">Data/Hora</th>
                            <th style="width: 80px;">Ação</th>
                            <th>Tabela</th>
                            <th style="width: 150px;">Detalhes</th>
                            <th style="width: 100px;">IP/Usuário</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($auditorias as $auditoria)
                        <tr>
                            <td class="font-monospace small">
                                {{ $auditoria->created_at->format('d/m/Y H:i:s') }}
                            </td>
                            <td>
                                @if($auditoria->acao === 'create')
                                    <span class="badge bg-success">Criado</span>
                                @elseif($auditoria->acao === 'update')
                                    <span class="badge bg-warning">Atualizado</span>
                                @elseif($auditoria->acao === 'delete')
                                    <span class="badge bg-danger">Deletado</span>
                                @endif
                            </td>
                            <td>
                                <strong class="text-secondary">{{ $auditoria->tabela }}</strong>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-link p-0" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#details-{{ $auditoria->id }}" aria-expanded="false">
                                    <i class="bi bi-chevron-right me-1"></i>Ver
                                </button>
                            </td>
                            <td class="small text-muted">
                                <div>{{ $auditoria->ip }}</div>
                                <div>{{ $auditoria->usuario_id ?? '—' }}</div>
                            </td>
                        </tr>
                        <tr class="table-light">
                            <td colspan="5">
                                <div class="collapse" id="details-{{ $auditoria->id }}">
                                    <div class="ps-3 py-2">
                                        @if($auditoria->dados_antigos)
                                        <div class="mb-3">
                                            <strong class="d-block text-muted small mb-2">Dados Anteriores</strong>
                                            <div class="bg-white p-2 rounded border small" style="font-family: monospace; max-height: 200px; overflow-y: auto;">
                                                @foreach(json_decode($auditoria->dados_antigos, true) ?? [] as $key => $value)
                                                    <div class="mb-1">
                                                        <strong>{{ $key }}:</strong>
                                                        @if(is_array($value))
                                                            <pre class="mb-0 text-muted" style="font-size: 0.8rem;">{{ json_encode($value, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                                        @else
                                                            <span class="text-muted">{{ $value ?? '(vazio)' }}</span>
                                                        @endif
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                        @endif

                                        @if($auditoria->dados_novos)
                                        <div>
                                            <strong class="d-block text-muted small mb-2">Dados Novos</strong>
                                            <div class="bg-white p-2 rounded border small" style="font-family: monospace; max-height: 200px; overflow-y: auto;">
                                                @foreach(json_decode($auditoria->dados_novos, true) ?? [] as $key => $value)
                                                    <div class="mb-1">
                                                        <strong>{{ $key }}:</strong>
                                                        @if(is_array($value))
                                                            <pre class="mb-0 text-success" style="font-size: 0.8rem;">{{ json_encode($value, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                                        @else
                                                            <span class="text-success">{{ $value ?? '(vazio)' }}</span>
                                                        @endif
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
