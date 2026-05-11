@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

{{-- ── Stat Cards ── --}}
<div class="row g-3 mb-4">

    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card">
            <div class="stat-label">Total de Clientes</div>
            <div class="stat-value">{{ \App\Models\Cliente::count() }}</div>
            <div class="stat-icon" style="background:#fff3e0; color:#ff9800;">
                <i class="bi bi-people"></i>
            </div>
            <div class="stat-footer">
                <i class="bi bi-arrow-clockwise me-1"></i>
                <a href="{{ route('clientes.index') }}">Ver todos os clientes</a>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card">
            <div class="stat-label">Clientes Ativos</div>
            <div class="stat-value">{{ \App\Models\Cliente::ativos()->count() }}</div>
            <div class="stat-icon" style="background:#e8f5e9; color:#4caf50;">
                <i class="bi bi-person-check"></i>
            </div>
            <div class="stat-footer">
                <i class="bi bi-calendar-event me-1"></i>
                <a href="{{ route('clientes.index') }}">Ver clientes ativos</a>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card">
            <div class="stat-label">Pessoa Física</div>
            <div class="stat-value">{{ \App\Models\Cliente::where('tipo','PF')->count() }}</div>
            <div class="stat-icon" style="background:#fce4ec; color:#e91e63;">
                <i class="bi bi-person"></i>
            </div>
            <div class="stat-footer">
                <i class="bi bi-clock me-1"></i>CPF cadastrados
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card">
            <div class="stat-label">Pessoa Jurídica</div>
            <div class="stat-value">{{ \App\Models\Cliente::where('tipo','PJ')->count() }}</div>
            <div class="stat-icon" style="background:#ede7f6; color:#673ab7;">
                <i class="bi bi-building"></i>
            </div>
            <div class="stat-footer">
                <i class="bi bi-clock me-1"></i>CNPJ cadastrados
            </div>
        </div>
    </div>

</div>

{{-- ── Tabelas ── --}}
<div class="row g-3">
    <div class="col-xl-8">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-clock-history me-2"></i>Últimos Clientes</span>
                <a href="{{ route('clientes.create') }}" class="btn btn-sm btn-primary px-3">
                    <i class="bi bi-plus me-1"></i>Novo
                </a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>E-mail</th>
                            <th>Tipo</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse(\App\Models\Cliente::latest()->take(8)->get() as $cliente)
                        <tr>
                            <td class="fw-semibold">{{ $cliente->nome }}</td>
                            <td class="text-muted">{{ $cliente->email }}</td>
                            <td>
                                <span class="badge rounded-pill"
                                      style="background:{{ $cliente->tipo === 'PF' ? '#e3f2fd; color:#1565c0' : '#ede7f6; color:#4527a0' }}">
                                    {{ $cliente->tipo }}
                                </span>
                            </td>
                            <td>
                                @if($cliente->ativo)
                                    <span class="badge rounded-pill" style="background:#e8f5e9;color:#2e7d32">Ativo</span>
                                @else
                                    <span class="badge rounded-pill bg-secondary">Inativo</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('clientes.show', $cliente) }}"
                                   class="btn btn-sm btn-outline-secondary py-0 px-2">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-5">
                                <i class="bi bi-inbox fs-2 d-block mb-2 opacity-25"></i>
                                Nenhum cliente ainda.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="card h-100">
            <div class="card-header">
                <i class="bi bi-bar-chart me-2"></i>Resumo Cadastros
            </div>
            <div class="card-body">
                @php
                    $totalClientes  = \App\Models\Cliente::count();
                    $totalCnaes     = \App\Models\Cnae::count();
                    $totalRegimes   = \App\Models\Regime::count();
                    $totalDre       = \App\Models\DreCliente::count();
                @endphp
                @foreach([
                    ['Clientes',     $totalClientes,  'clientes.index',     '#ff9800', 'bi-people'],
                    ['DRE Clientes', $totalDre,       'dre-clientes.index', '#e91e63', 'bi-file-earmark-bar-graph'],
                    ['CNAEs',        $totalCnaes,     'cnaes.index',        '#4caf50', 'bi-building-gear'],
                    ['Regimes',      $totalRegimes,   'regimes.index',      '#673ab7', 'bi-receipt-cutoff'],
                ] as [$label, $count, $route, $color, $icon])
                <div class="d-flex align-items-center gap-3 py-2 {{ !$loop->last ? 'border-bottom' : '' }}">
                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width:38px;height:38px;background:{{ $color }}1a;color:{{ $color }};font-size:1rem">
                        <i class="bi {{ $icon }}"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="fw-semibold" style="font-size:.82rem">{{ $label }}</div>
                        <div style="font-size:.72rem;color:#aaa">Total cadastrado</div>
                    </div>
                    <span class="fw-bold" style="font-size:1.1rem;color:{{ $color }}">{{ $count }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

@endsection
