@extends('layouts.app')

@section('title', 'DRE Clientes')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0 fw-bold"><i class="bi bi-file-earmark-bar-graph me-2 text-primary"></i>DRE Clientes</h4>
    <a href="{{ route('dre-clientes.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Novo Vínculo
    </a>
</div>

<div class="card mb-4">
    <div class="card-body py-2">
        <form method="GET" action="{{ route('dre-clientes.index') }}" class="row g-2 align-items-end">
            <div class="col-md-8">
                <input type="text" name="busca" class="form-control"
                       placeholder="Buscar por nome ou CPF/CNPJ do cliente..."
                       value="{{ request('busca') }}">
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-outline-primary flex-fill">
                    <i class="bi bi-search me-1"></i>Filtrar
                </button>
                @if(request('busca'))
                    <a href="{{ route('dre-clientes.index') }}" class="btn btn-outline-secondary">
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
                    <th>Cliente</th>
                    <th>CPF / CNPJ</th>
                    <th>Tipo</th>
                    <th>Status</th>
                    <th class="text-end">Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dreClientes as $dre)
                <tr>
                    <td class="text-muted small">{{ $dre->Id_Dre }}</td>
                    <td class="fw-semibold">{{ $dre->cliente->nome ?? '—' }}</td>
                    <td class="font-monospace small">{{ $dre->cliente->cpf_cnpj ?? '—' }}</td>
                    <td>
                        @if($dre->cliente)
                            <span class="badge {{ $dre->cliente->tipo === 'PF' ? 'bg-info' : 'bg-purple' }}"
                                  style="{{ $dre->cliente->tipo === 'PJ' ? 'background:#6f42c1!important' : '' }}">
                                {{ $dre->cliente->tipo }}
                            </span>
                        @endif
                    </td>
                    <td>
                        @if($dre->cliente?->ativo)
                            <span class="badge bg-success">Ativo</span>
                        @else
                            <span class="badge bg-secondary">Inativo</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('dre-clientes.show', $dre) }}" class="btn btn-outline-info" title="Visualizar">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('dre-clientes.edit', $dre) }}" class="btn btn-outline-warning" title="Editar">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <button type="button" class="btn btn-outline-danger" title="Excluir"
                                    data-bs-toggle="modal" data-bs-target="#modalExcluir"
                                    data-id="{{ $dre->Id_Dre }}"
                                    data-nome="{{ $dre->cliente->nome ?? 'ID '.$dre->Id_Dre }}">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-5">
                        <i class="bi bi-inbox fs-1 d-block mb-2 opacity-25"></i>
                        Nenhum registro encontrado.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($dreClientes->hasPages())
    <div class="card-footer d-flex justify-content-between align-items-center">
        <small class="text-muted">
            Mostrando {{ $dreClientes->firstItem() }}–{{ $dreClientes->lastItem() }} de {{ $dreClientes->total() }} registros
        </small>
        {{ $dreClientes->links('pagination::bootstrap-5') }}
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
                <p class="mb-0 small">Deseja remover o vínculo DRE do cliente <strong id="modalNome"></strong>?</p>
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
    document.getElementById('formExcluir').action = '/dre-clientes/' + btn.dataset.id;
});
</script>
@endpush
