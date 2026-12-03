<label class="form-field">
    Nome do produto
    <input type="text" name="name" value="{{ old('name', $product?->name ?? '') }}" maxlength="120" required placeholder="Ex.: Ravioli da casa">
    @error('name') <span class="field-error">{{ $message }}</span> @enderror
</label>

<label class="form-field">
    Descrição <span class="optional-label">opcional</span>
    <textarea name="description" rows="3" maxlength="1000" placeholder="Descreva os ingredientes ou detalhes do produto">{{ old('description', $product?->description ?? '') }}</textarea>
    @error('description') <span class="field-error">{{ $message }}</span> @enderror
</label>

<label class="form-field">
    Ingredientes <span class="optional-label">opcional</span>
    <textarea name="ingredients" rows="2" maxlength="2000" placeholder="Ingredientes principais">{{ old('ingredients', $product?->ingredients ?? '') }}</textarea>
    @error('ingredients') <span class="field-error">{{ $message }}</span> @enderror
</label>

<label class="form-field">
    Alergênicos <span class="optional-label">opcional</span>
    <textarea name="allergens" rows="2" maxlength="1000" placeholder="Ex.: contém glúten e leite">{{ old('allergens', $product?->allergens ?? '') }}</textarea>
    @error('allergens') <span class="field-error">{{ $message }}</span> @enderror
</label>

<label class="form-field">
    Modo de preparo <span class="optional-label">opcional</span>
    <textarea name="preparation_instructions" rows="5" maxlength="5000" placeholder="Descreva as etapas de preparo">{{ old('preparation_instructions', $product?->preparation_instructions ?? '') }}</textarea>
    @error('preparation_instructions') <span class="field-error">{{ $message }}</span> @enderror
</label>

<div class="manager-form-grid">
    <label class="form-field">
        Preço (R$)
        <input type="number" name="price" value="{{ old('price', $product?->price ?? '') }}" min="0" max="99999999.99" step="0.01" required placeholder="0,00">
        @error('price') <span class="field-error">{{ $message }}</span> @enderror
    </label>

    <label class="form-field">
        Categoria
        <select name="category_id">
            <option value="">Sem categoria</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) old('category_id', $product?->category_id ?? '') === (string) $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        @error('category_id') <span class="field-error">{{ $message }}</span> @enderror
    </label>
    <label class="form-field">
        Tempo de preparo (minutos)
        <input type="number" name="preparation_minutes" value="{{ old('preparation_minutes', $product?->preparation_minutes ?? '') }}" min="1" max="1440" placeholder="Ex.: 25">
        @error('preparation_minutes') <span class="field-error">{{ $message }}</span> @enderror
    </label>
</div>

<label class="form-field">
    Imagem do prato <span class="optional-label">JPG, PNG ou WEBP; até 5 MB</span>
    <input type="file" name="image" accept="image/jpeg,image/png,image/webp">
    @error('image') <span class="field-error">{{ $message }}</span> @enderror
</label>
<label class="form-field">
    ou URL segura da imagem
    <input type="url" name="image_url" value="{{ old('image_url', $product?->image_url ?? '') }}" maxlength="2048" placeholder="https://...">
    @error('image_url') <span class="field-error">{{ $message }}</span> @enderror
</label>
@if ($product?->image_path || $product?->image_url)
    <label class="checkbox-field">
        <input type="hidden" name="remove_image" value="0">
        <input type="checkbox" name="remove_image" value="1">
        Remover a imagem atual
    </label>
@endif

@php($available = old('is_available', $product?->is_available ?? true))
<input type="hidden" name="is_available" value="0">
<label class="checkbox-field">
    <input type="checkbox" name="is_available" value="1" @checked((bool) $available)>
    Produto disponível para o cardápio
</label>
@error('is_available') <span class="field-error">{{ $message }}</span> @enderror
