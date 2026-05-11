{{-- Partial: campos do formulário CNAE --}}
<div class="row g-3">
    <div class="col-md-4">
        <label for="numero_cnae" class="form-label fw-semibold">Número CNAE <span class="text-danger">*</span></label>
        <input type="text" id="numero_cnae" name="numero_cnae"
               class="form-control font-monospace @error('numero_cnae') is-invalid @enderror"
               value="{{ old('numero_cnae', $cnae->numero_cnae ?? '') }}"
               required maxlength="50" placeholder="Ex.: 6201-5/01">
        @error('numero_cnae')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-8">
        <label for="desc_cnae" class="form-label fw-semibold">Descrição <span class="text-danger">*</span></label>
        <input type="text" id="desc_cnae" name="desc_cnae"
               class="form-control @error('desc_cnae') is-invalid @enderror"
               value="{{ old('desc_cnae', $cnae->desc_cnae ?? '') }}"
               required maxlength="255">
        @error('desc_cnae')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-3 d-flex align-items-end">
        <div class="form-check form-switch mb-2">
            <input class="form-check-input" type="checkbox" id="ativo" name="ativo" value="1"
                   {{ old('ativo', $cnae->ativo ?? true) ? 'checked' : '' }}>
            <label class="form-check-label fw-semibold" for="ativo">Ativo</label>
        </div>
    </div>
</div>
