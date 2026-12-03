@php
    $imageSource = $product->image_path
        ? \Illuminate\Support\Facades\Storage::disk('public')->url($product->image_path)
        : $product->image_url;
@endphp
<div class="{{ $class }} dish-image">
    @if ($imageSource)
        <img src="{{ $imageSource }}" alt="{{ $product->name }}" data-fallback-image>
        <div class="image-placeholder" data-image-placeholder hidden aria-label="Imagem indisponível">
            <span>✳</span>
            <small>Feito na casa</small>
        </div>
    @else
        <div class="image-placeholder" aria-label="Imagem não cadastrada">
            <span>✳</span>
            <small>Feito na casa</small>
        </div>
    @endif
</div>
