@extends('layouts.app')

@section('title', 'Calculadora - ' . $cliente->nome)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0 fw-bold"><i class="bi bi-calculator me-2 text-primary"></i>Calculadora Tributária</h4>
    <a href="{{ route('clientes.show', $cliente) }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Voltar
    </a>
</div>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header fw-semibold">Dados do Cliente</div>
            <div class="card-body">
                <div class="mb-3">
                    <strong class="d-block text-muted small">Nome</strong>
                    {{ $cliente->nome }}
                </div>
                <div class="mb-3">
                    <strong class="d-block text-muted small">Regime Vinculado</strong>
                    Anexo {{ $regime->anexo->numero }} - {{ $regime->anexo->descricao }}
                </div>
                <div>
                    <strong class="d-block text-muted small">Receita Anual</strong>
                    <span style="font-size:1.3rem;font-weight:bold;color:#0d6efd">
                        R$ {{ number_format($regime->receita_anual, 2, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header fw-semibold">Simulador Rápido</div>
            <div class="card-body">
                <form method="POST" action="{{ route('simples-nacional.simulador', $cliente) }}">
                    @csrf
                    <div class="mb-3">
                        <label for="receita" class="form-label fw-semibold small">Receita a Simular (R$)</label>
                        <input type="number" id="receita" name="receita"
                               class="form-control @error('receita') is-invalid @enderror"
                               step="0.01" min="0" placeholder="Ex.: 500000"
                               value="{{ old('receita', 500000) }}">
                        @error('receita')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <input type="hidden" name="anexo_id" value="{{ $regime->anexo_id }}">
                    <button type="submit" class="btn btn-outline-primary w-100">
                        <i class="bi bi-calculator me-1"></i>Simular
                    </button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header fw-semibold">Cálculo com Alíquota Customizada</div>
            <div class="card-body">
                <form method="POST" action="{{ route('simples-nacional.simulador-customizado', $cliente) }}">
                    @csrf
                    <div class="mb-3">
                        <label for="receita_custom" class="form-label fw-semibold small">Receita (R$)</label>
                        <input type="number" id="receita_custom" name="receita_custom"
                               class="form-control @error('receita_custom') is-invalid @enderror"
                               step="0.01" min="0" placeholder="Ex.: 500000"
                               value="{{ old('receita_custom', 500000) }}">
                        @error('receita_custom')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label for="aliquota_custom" class="form-label fw-semibold small">Alíquota Customizada (%)</label>
                        <div class="input-group">
                            <input type="number" id="aliquota_custom" name="aliquota_custom"
                                   class="form-control @error('aliquota_custom') is-invalid @enderror"
                                   step="0.01" min="0" max="100" placeholder="Ex.: 15.50"
                                   value="{{ old('aliquota_custom', 18.50) }}">
                            <span class="input-group-text">%</span>
                        </div>
                        @error('aliquota_custom')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        <small class="text-muted d-block mt-2">
                            <strong>Alíquota atual:</strong> {{ number_format($regime->anexo->faixas->first()->aliquota ?? 0, 2, ',', '.') }}%
                        </small>
                    </div>
                    <input type="hidden" name="anexo_id" value="{{ $regime->anexo_id }}">
                    <button type="submit" class="btn btn-outline-info w-100">
                        <i class="bi bi-gear me-1"></i>Calcular
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        @php
            // Prioridade: resultado da simulação atual > última simulação salva > cálculo do regime atual
            $resultadoAtivo = session('resultado') ?? ($ultimaSimulacao ? [
                'receita' => $ultimaSimulacao->receita_simulada,
                'faixa' => null,
                'aliquota' => $ultimaSimulacao->aliquota_utilizada,
                'imposto_total' => $ultimaSimulacao->imposto_total,
                'valor_deducao' => $ultimaSimulacao->valor_deducao,
                'tipo' => $ultimaSimulacao->tipo,
                'tributos' => $ultimaSimulacao->reparticoes,
            ] : $impostos);

            $ehSimulacao = session('resultado') || $ultimaSimulacao ? true : false;
            $ehCustomizada = ($resultadoAtivo['tipo'] ?? null) === 'customizada';
        @endphp

        @if($resultadoAtivo)
        <div class="card">
            <div class="card-header fw-semibold {{ $ehSimulacao ? ($ehCustomizada ? 'bg-danger text-white' : 'bg-warning text-dark') : 'bg-success text-white' }}">
                @if($ultimaSimulacao && !session('resultado'))
                    <i class="bi bi-clock-history me-2"></i>
                    Última Simulação Salva
                    <small class="ms-2 text-muted" style="font-weight: normal;">{{ $ultimaSimulacao->created_at->format('d/m/Y H:i') }}</small>
                @elseif(session('resultado'))
                    <i class="bi {{ $ehCustomizada ? 'bi-gear' : 'bi-lightning' }} me-2"></i>
                    {{ $ehCustomizada ? 'Simulação Customizada' : 'Resultado da Simulação' }}
                @else
                    <i class="bi bi-check-circle me-2"></i>
                    Cálculo de Impostos - Regime Atual
                @endif
            </div>
            <div class="card-body">
                <div class="row text-center mb-4">
                    <div class="col-6">
                        <small class="text-muted d-block">Receita</small>
                        <div style="font-size:1.3rem;font-weight:bold">
                            R$ {{ number_format($resultadoAtivo['receita'], 2, ',', '.') }}
                        </div>
                    </div>
                    <div class="col-6">
                        <small class="text-muted d-block">Alíquota</small>
                        <div style="font-size:1.3rem;font-weight:bold;color:#dc3545">
                            {{ number_format($resultadoAtivo['aliquota'], 2, ',', '.') }}%
                        </div>
                    </div>
                </div>

                <hr>

                <div class="mb-4">
                    <small class="text-muted d-block">Imposto Total Devido</small>
                    <div style="font-size:2rem;font-weight:bold;color:#0d6efd">
                        R$ {{ number_format($resultadoAtivo['imposto_total'], 2, ',', '.') }}
                    </div>
                    <small class="text-muted">(após dedução de R$ {{ number_format($resultadoAtivo['valor_deducao'], 2, ',', '.') }})</small>
                </div>

                <hr>

                <strong class="d-block mb-3 text-secondary">Repartição por Tributo</strong>
                @foreach($resultadoAtivo['tributos'] as $tributo => $dados)
                <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                    <span>{{ $dados['descricao'] }} ({{ $tributo }})</span>
                    <div class="text-end">
                        <small class="text-muted d-block">{{ number_format($dados['percentual'], 2, ',', '.') }}%</small>
                        <strong>R$ {{ number_format($dados['valor'], 2, ',', '.') }}</strong>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>

{{-- Tabela Oficial Simples Nacional --}}
<div class="card mt-4">
    <div class="card-header fw-semibold">
        <i class="bi bi-table me-2"></i>Tabela Oficial - Anexo {{ $regime->anexo->numero }}
    </div>
    <div class="table-responsive">
        <table class="table table-sm table-bordered mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th rowspan="2" class="text-center" style="width: 12%;">Faixa</th>
                    <th rowspan="2" class="text-center" style="width: 30%;">Receita Bruta em 12 Meses (R$)</th>
                    <th rowspan="2" class="text-center" style="width: 10%;">Alíquota</th>
                    <th rowspan="2" class="text-center" style="width: 12%;">Valor a Deduzir (R$)</th>
                    <th colspan="6" class="text-center">Percentual de Repartição dos Tributos</th>
                </tr>
                <tr>
                    <th class="text-center" style="width: 8%; font-size: 0.7rem;">IRPJ</th>
                    <th class="text-center" style="width: 8%; font-size: 0.7rem;">CSLL</th>
                    <th class="text-center" style="width: 8%; font-size: 0.7rem;">Cofins</th>
                    <th class="text-center" style="width: 8%; font-size: 0.7rem;">PIS</th>
                    <th class="text-center" style="width: 8%; font-size: 0.7rem;">CPP</th>
                    <th class="text-center" style="width: 8%; font-size: 0.7rem;">ISS</th>
                </tr>
            </thead>
            <tbody>
                @foreach($regime->anexo->faixas as $faixa)
                <tr class="{{ $impostos && $impostos['faixa'] == $faixa->numero_faixa ? 'table-success fw-bold' : '' }}">
                    <td class="text-center">{{ $faixa->numero_faixa }}ª</td>
                    <td>
                        @if($faixa->numero_faixa == 1)
                            Até {{ number_format($faixa->receita_minima, 0, ',', '.') }}
                        @else
                            De {{ number_format($faixa->receita_minima, 0, ',', '.') }} a {{ number_format($faixa->receita_maxima ?? 999999999, 0, ',', '.') }}
                        @endif
                    </td>
                    <td class="text-center fw-bold text-danger">{{ number_format($faixa->aliquota, 2, ',', '.') }}%</td>
                    <td class="text-center">
                        @if($faixa->aliquota == 6.00)
                            —
                        @else
                            R$ {{ number_format($faixa->valor_deducao, 2, ',', '.') }}
                        @endif
                    </td>
                    @php
                        $reparticoes = $faixa->reparticoes->keyBy('tributo');
                        $tributos_order = ['IRPJ', 'CSLL', 'Cofins', 'PIS', 'CPP', 'ISS'];
                    @endphp
                    @foreach($tributos_order as $tributo)
                        <td class="text-center" style="font-size: 0.85rem;">
                            @if(isset($reparticoes[$tributo]))
                                {{ number_format($reparticoes[$tributo]->percentual, 2, ',', '.') }}%
                            @else
                                —
                            @endif
                        </td>
                    @endforeach
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Resultado Simulador --}}
@if(session('resultado'))
<div class="card mt-4">
    @php $resultado = session('resultado') @endphp
    <div class="card-header fw-semibold {{ $resultado['tipo'] === 'customizado' ? 'bg-warning text-dark' : 'bg-info text-white' }}">
        @if($resultado['tipo'] === 'customizado')
            <i class="bi bi-gear me-2"></i>Resultado - Cálculo Customizado
        @else
            <i class="bi bi-lightning me-2"></i>Resultado da Simulação
        @endif
    </div>
    <div class="card-body">
        @if($resultado['tipo'] === 'customizado' && isset($resultado['aliquota_original']))
        <div class="alert alert-warning mb-4" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>
            <strong>Alíquota Customizada:</strong> {{ number_format($resultado['aliquota'], 2, ',', '.') }}%
            <span class="text-muted">(Original: {{ number_format($resultado['aliquota_original'], 2, ',', '.') }}%)</span>
        </div>
        @endif

        <div class="row mb-4">
            <div class="col-md-3 text-center">
                <small class="text-muted d-block">Receita Simulada</small>
                <div style="font-size:1.2rem;font-weight:bold">
                    R$ {{ number_format($resultado['receita'], 2, ',', '.') }}
                </div>
            </div>
            <div class="col-md-3 text-center">
                <small class="text-muted d-block">Faixa</small>
                <div style="font-size:1.2rem;font-weight:bold">
                    {{ $resultado['faixa'] }}ª
                </div>
            </div>
            <div class="col-md-3 text-center">
                <small class="text-muted d-block">Alíquota Utilizada</small>
                <div style="font-size:1.2rem;font-weight:bold;color:#dc3545">
                    {{ number_format($resultado['aliquota'], 2, ',', '.') }}%
                </div>
            </div>
            <div class="col-md-3 text-center">
                <small class="text-muted d-block">Imposto Total</small>
                <div style="font-size:1.2rem;font-weight:bold;color:#0d6efd">
                    R$ {{ number_format($resultado['imposto_total'], 2, ',', '.') }}
                </div>
            </div>
        </div>

        <hr>

        <strong class="d-block mb-3">Distribuição por Tributo</strong>
        <div class="row">
            @foreach($resultado['tributos'] as $tributo => $dados)
            <div class="col-md-6 mb-3">
                <div class="p-3 border rounded">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <strong>{{ $dados['descricao'] }}</strong>
                        <span class="badge {{ $resultado['tipo'] === 'customizado' ? 'bg-warning' : 'bg-info' }}">{{ $tributo }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted">{{ number_format($dados['percentual'], 2, ',', '.') }}%</span>
                        <strong style="font-size: 1.1rem; color: #0d6efd;">
                            R$ {{ number_format($dados['valor'], 2, ',', '.') }}
                        </strong>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-3 pt-3 border-top">
            <small class="text-muted">
                <strong>Valor a Deduzir:</strong> R$ {{ number_format($resultado['valor_deducao'], 2, ',', '.') }}
            </small>
        </div>
    </div>
</div>
@endif

@endsection
