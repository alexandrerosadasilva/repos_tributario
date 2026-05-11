{{-- Partial: campos do formulário de cliente (create e edit) --}}
<div class="row g-3">

    <div class="col-md-8">
        <label for="nome" class="form-label fw-semibold">Nome <span class="text-danger">*</span></label>
        <input type="text" id="nome" name="nome"
               class="form-control @error('nome') is-invalid @enderror"
               value="{{ old('nome', $cliente->nome ?? '') }}" required maxlength="255">
        @error('nome')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="tipo" class="form-label fw-semibold">Tipo <span class="text-danger">*</span></label>
        <select id="tipo" name="tipo" class="form-select @error('tipo') is-invalid @enderror" required>
            <option value="">Selecione...</option>
            <option value="PF" {{ old('tipo', $cliente->tipo ?? '') === 'PF' ? 'selected' : '' }}>Pessoa Física</option>
            <option value="PJ" {{ old('tipo', $cliente->tipo ?? '') === 'PJ' ? 'selected' : '' }}>Pessoa Jurídica</option>
        </select>
        @error('tipo')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="email" class="form-label fw-semibold">E-mail <span class="text-danger">*</span></label>
        <input type="email" id="email" name="email"
               class="form-control @error('email') is-invalid @enderror"
               value="{{ old('email', $cliente->email ?? '') }}" required maxlength="255">
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-3">
        <label for="cpf_cnpj" class="form-label fw-semibold">CPF / CNPJ <span class="text-danger">*</span></label>
        <input type="text" id="cpf_cnpj" name="cpf_cnpj"
               class="form-control font-monospace @error('cpf_cnpj') is-invalid @enderror"
               value="{{ old('cpf_cnpj', $cliente->cpf_cnpj ?? '') }}" required maxlength="18">
        @error('cpf_cnpj')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-3">
        <label for="telefone" class="form-label fw-semibold">Telefone</label>
        <input type="text" id="telefone" name="telefone"
               class="form-control @error('telefone') is-invalid @enderror"
               value="{{ old('telefone', $cliente->telefone ?? '') }}" maxlength="20">
        @error('telefone')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label for="endereco" class="form-label fw-semibold">Endereço</label>
        <input type="text" id="endereco" name="endereco"
               class="form-control @error('endereco') is-invalid @enderror"
               value="{{ old('endereco', $cliente->endereco ?? '') }}" maxlength="255">
        @error('endereco')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-5">
        <label for="cidade" class="form-label fw-semibold">Cidade</label>
        <input type="text" id="cidade" name="cidade"
               class="form-control @error('cidade') is-invalid @enderror"
               value="{{ old('cidade', $cliente->cidade ?? '') }}" maxlength="100">
        @error('cidade')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-2">
        <label for="uf" class="form-label fw-semibold">UF</label>
        <input type="text" id="uf" name="uf"
               class="form-control text-uppercase @error('uf') is-invalid @enderror"
               value="{{ old('uf', $cliente->uf ?? '') }}" maxlength="2" style="text-transform:uppercase">
        @error('uf')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-3">
        <label for="cep" class="form-label fw-semibold">CEP</label>
        <input type="text" id="cep" name="cep"
               class="form-control @error('cep') is-invalid @enderror"
               value="{{ old('cep', $cliente->cep ?? '') }}" maxlength="9">
        @error('cep')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-2 d-flex align-items-end">
        <div class="form-check form-switch mb-2">
            <input class="form-check-input" type="checkbox" id="ativo" name="ativo" value="1"
                   {{ old('ativo', $cliente->ativo ?? true) ? 'checked' : '' }}>
            <label class="form-check-label fw-semibold" for="ativo">Ativo</label>
        </div>
    </div>

</div>
