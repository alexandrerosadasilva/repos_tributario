<x-guest-layout>
    <h5 class="card-title text-center mb-4 fw-bold">Entrar no sistema</h5>

    @if(session('status'))
        <div class="alert alert-info py-2">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label fw-semibold">E-mail</label>
            <input id="email" type="email" name="email"
                   class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email') }}" required autofocus autocomplete="username">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label fw-semibold">Senha</label>
            <input id="password" type="password" name="password"
                   class="form-control @error('password') is-invalid @enderror"
                   required autocomplete="current-password">
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" id="remember_me" name="remember">
            <label class="form-check-label" for="remember_me">Lembrar-me</label>
        </div>

        <div class="d-grid mb-3">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-box-arrow-in-right me-1"></i>Entrar
            </button>
        </div>

        <div class="d-flex justify-content-between">
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-muted small">Esqueceu a senha?</a>
            @endif
            @if (Route::has('register'))
                <a href="{{ route('register') }}" class="text-muted small">Criar conta</a>
            @endif
        </div>
    </form>
</x-guest-layout>
