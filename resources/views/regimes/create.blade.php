@extends('layouts.app')
@section('title', 'Novo Regime')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0 fw-bold"><i class="bi bi-receipt-cutoff me-2 text-primary"></i>Novo Regime Tributário</h4>
    <a href="{{ route('regimes.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Voltar
    </a>
</div>
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('regimes.store') }}">
            @csrf
            @include('regimes._form')
            <hr>
            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('regimes.index') }}" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg me-1"></i>Salvar Regime
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
