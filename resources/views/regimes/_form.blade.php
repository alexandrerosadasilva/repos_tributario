{{-- Partial: campos do formulário Regime --}}
<div class="row g-3">
    <div class="col-md-9">
        <label for="descricao" class="form-label fw-semibold">Descrição <span class="text-danger">*</span></label>
        <input type="text" id="descricao" name="descricao"
               class="form-control @error('descricao') is-invalid @enderror"
               value="{{ old('descricao', $regime->descricao ?? '') }}"
               required maxlength="255"
               placeholder="Ex.: Simples Nacional, Lucro Presumido...">
        @error('descricao')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-3 d-flex align-items-end">
        <div class="form-check form-switch mb-2">
            <input class="form-check-input" type="checkbox" id="Ativo" name="Ativo" value="1"
                   {{ old('Ativo', $regime->Ativo ?? true) ? 'checked' : '' }}>
            <label class="form-check-label fw-semibold" for="Ativo">Ativo</label>
        </div>
    </div>
</div>
