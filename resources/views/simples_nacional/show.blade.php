@extends('layouts.app')

@section('title', 'Anexo ' . $anexo->numero)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0 fw-bold"><i class="bi bi-calculator me-2 text-primary"></i>Anexo {{ $anexo->numero }}</h4>
    <a href="{{ route('simples-nacional.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Voltar
    </a>
</div>

<div class="row mb-4">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header fw-semibold">Descrição</div>
            <div class="card-body">
                <h5 class="mb-2">{{ $anexo->descricao }}</h5>
                @if($anexo->observacoes)
                    <p class="text-muted mb-0">{{ $anexo->observacoes }}</p>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header fw-semibold">Estatísticas</div>
            <div class="card-body">
                <div class="mb-3">
                    <strong class="d-block" style="font-size:.85rem;color:#888;text-transform:uppercase">Total de Faixas</strong>
                    <span style="font-size:1.8rem;font-weight:bold;color:#0d6efd">{{ $anexo->faixas->count() }}</span>
                </div>
                <div>
                    <strong class="d-block" style="font-size:.85rem;color:#888;text-transform:uppercase">Clientes Vinculados</strong>
                    <span style="font-size:1.8rem;font-weight:bold;color:#28a745">{{ $anexo->clientes->count() }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header fw-semibold"><i class="bi bi-list-ul me-2"></i>Faixas de Receita Bruta</div>
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>Faixa</th>
                    <th>Receita Bruta (R$)</th>
                    <th>Alíquota</th>
                    <th>Valor a Deduzir</th>
                    <th>Tributos</th>
                </tr>
            </thead>
            <tbody>
                @foreach($anexo->faixas as $faixa)
                <tr>
                    <td class="fw-semibold">{{ $faixa->numero_faixa }}ª Faixa</td>
                    <td>
                        Até {{ number_format($faixa->receita_maxima ?? $faixa->receita_minima, 0, ',', '.') }}
                    </td>
                    <td class="fw-bold text-danger">{{ number_format($faixa->aliquota, 2, ',', '.') }}%</td>
                    <td>R$ {{ number_format($faixa->valor_deducao, 2, ',', '.') }}</td>
                    <td>
                        <span class="badge bg-secondary">{{ $faixa->reparticoes->count() }} tributos</span>
                    </td>
                </tr>
                <tr class="table-light">
                    <td colspan="5">
                        <small class="text-muted">
                            <strong>Repartição:</strong>
                            @foreach($faixa->reparticoes as $rep)
                                {{ $rep->tributo }}: {{ number_format($rep->percentual, 2, ',', '.') }}%{{ !$loop->last ? ' | ' : '' }}
                            @endforeach
                        </small>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
