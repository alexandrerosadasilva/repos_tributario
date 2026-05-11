@extends('layouts.app')
@section('title', 'Regimes Tributários')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0 fw-bold"><i class="bi bi-receipt-cutoff me-2 text-primary"></i>Regimes Tributários</h4>
    <a href="{{ route('regimes.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Novo Regime
    </a>
</div>

<div class="card mb-4">
    <div class="card-body py-2">
        <form method="GET" action="{{ route('regimes.index') }}" class="row g-2 align-items-end">
            <div class="col-md-5">
                <input type="text" name="busca" class="form-control"
                       placeholder="Buscar por descrição..."
                       value="{{ request('busca') }}">
            </div>
            <div class="col-md-3">
                <select name="ativo" class="form-select">
                    <option value="">Todos os status</option>
                    <option value="1" {{ request('ativo') === '1' ? 'selected' : '' }}>Ativo</option>
                    <option value="0" {{ request('ativo') === '0' ? 'selected' : '' }}>Inativo</option>
                </select>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-outline-primary flex-fill">
                    <i class="bi bi-search me-1"></i>Filtrar
                </button>
                @if(request()->hasAny(['busca','ativo']))
                    <a href="{{ route('regimes.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Descrição</th>
                    <th>Status</th>
                    <th>Cadastrado em</th>
                    <th class="text-end">Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse($regimes as $regime)
                <tr>
                    <td class="text-muted small">{{ $regime->Id_Regime }}</td>
                    <td class="fw-semibold">{{ $regime->descricao }}</td>
                    <td>
                        @if($regime->Ativo)
                            <span class="badge bg-success">Ativo</span>
                        @else
                            <span class="badge bg-secondary">Inativo</span>
                        @endif
                    </td>
                    <td class="text-muted small">{{ $regime->data_create?->format('d/m/Y H:i') }}</td>
                    <td class="text-end">
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('regimes.show', $regime) }}" class="btn btn-outline-info" title="Visualizar">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('regimes.edit', $regime) }}" class="btn btn-outline-warning" title="Editar">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <button type="button" class="btn btn-outline-danger" title="Excluir"
                                    data-bs-toggle="modal" data-bs-target="#modalExcluir"
                                    data-id="{{ $regime->Id_Regime }}"
                                    data-nome="{{ $regime->descricao }}">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-5">
                        <i class="bi bi-inbox fs-1 d-block mb-2 opacity-25"></i>
                        Nenhum regime encontrado.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($regimes->hasPages())
    <div class="card-footer d-flex justify-content-between align-items-center">
        <small class="text-muted">
            Mostrando {{ $regimes->firstItem() }}–{{ $regimes->lastItem() }} de {{ $regimes->total() }} registros
        </small>
        {{ $regimes->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>

<div class="modal fade" id="modalExcluir" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header border-0 pb-0">
                <h6 class="modal-title text-danger"><i class="bi bi-exclamation-triangle me-2"></i>Confirmar exclusão</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="mb-0 small">Deseja remover o regime <strong id="modalNome"></strong>?</p>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <form id="formExcluir" method="POST">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">Excluir</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('modalExcluir').addEventListener('show.bs.modal', function(e) {
    const btn = e.relatedTarget;
    document.getElementById('modalNome').textContent = btn.dataset.nome;
    document.getElementById('formExcluir').action = '/regimes/' + btn.dataset.id;
});
</script>
@endpush
