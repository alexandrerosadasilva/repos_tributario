@extends('layouts.app')

@section('title', 'Simples Nacional')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0 fw-bold"><i class="bi bi-calculator me-2 text-primary"></i>Simples Nacional</h4>
</div>

<p class="text-muted mb-4">
    <i class="bi bi-info-circle me-1"></i>
    Alíquotas e repartição de tributos - Lei Complementar 214/2015
</p>

<div class="row g-3">
    @forelse($anexos as $anexo)
    <div class="col-md-6 col-lg-4">
        <div class="card h-100 border-0">
            <div class="card-header bg-light">
                <h6 class="mb-0 fw-bold">ANEXO {{ $anexo->numero }}</h6>
            </div>
            <div class="card-body">
                <p class="card-text">{{ $anexo->descricao }}</p>
                @if($anexo->observacoes)
                    <small class="text-muted d-block mb-2">{{ $anexo->observacoes }}</small>
                @endif
                <div class="mb-3">
                    <strong class="text-secondary" style="font-size:.85rem">{{ $anexo->faixas->count() }} Faixas de Receita</strong>
                </div>
            </div>
            <div class="card-footer border-0 bg-light">
                <a href="{{ route('simples-nacional.show', $anexo) }}" class="btn btn-sm btn-primary w-100">
                    <i class="bi bi-eye me-1"></i>Ver Detalhes
                </a>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="alert alert-info"><i class="bi bi-info-circle me-2"></i>Nenhum anexo cadastrado.</div>
    </div>
    @endforelse
</div>
@endsection
