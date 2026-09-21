{{-- Descrição --}}
<div class="form-group">
    <label for="descricao">Descrição</label>
    <input type="text" name="descricao" id="descricao" 
           class="form-control @error('descricao') is-invalid @enderror" 
           value="{{ old('descricao', $arcada->descricao ?? '') }}" 
           placeholder="Ex: Arcada Superior" required>
    @error('descricao')
        <span class="error invalid-feedback">{{ $message }}</span>
    @enderror
</div>

{{-- Quantidade --}}
<div class="form-group">
    <label for="quantidade">Quantidade </label>
    <input type="number" name="quantidade" id="quantidade" step="1"
           class="form-control @error('quantidade') is-invalid @enderror" 
           value="{{ old('quantidade', $arcada->quantidade ?? '') }}" 
           placeholder="0" required>
    @error('quantidade')
        <span class="error invalid-feedback">{{ $message }}</span>
    @enderror
</div>

{{-- Switch Ativo --}}
<div class="form-group mt-3">
    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
        {{-- Input hidden para garantir envio do valor 0 caso desmarcado --}}
        <input type="hidden" name="ativo" value="0">
        <input type="checkbox" name="ativo" class="custom-control-input" id="ativo" 
               {{ (old('ativo', $arcada->ativo ?? true)) ? 'checked' : '' }} value="1">
        <label class="custom-control-label" for="ativo">Registro Ativo</label>
    </div>
</div>