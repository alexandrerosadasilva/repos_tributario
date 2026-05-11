{{-- Partial: campos do formulário DRE Cliente --}}
<div class="mb-3">
    <label for="id_cliente" class="form-label fw-semibold">Cliente <span class="text-danger">*</span></label>
    <select id="id_cliente" name="id_cliente"
            class="form-select @error('id_cliente') is-invalid @enderror" required>
        <option value="">Selecione o cliente...</option>
        @foreach($clientes as $cliente)
            <option value="{{ $cliente->id }}"
                {{ old('id_cliente', $dreCliente->id_cliente ?? '') == $cliente->id ? 'selected' : '' }}>
                {{ $cliente->nome }} — {{ $cliente->cpf_cnpj }}
            </option>
        @endforeach
    </select>
    @error('id_cliente')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
