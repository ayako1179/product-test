@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/show.css') }}">
@endsection

@section('content')
<article class="product">
  <nav class="breadcrumb" aria-label="breadcrumb">
    <ol>
      <li class="breadcrumb__item">
        <a href="/products">商品一覧</a>
      </li>
      <li class="breadcrumb__item breadcrumb__item--current" aria-current="page">
        {{ $product->name }}
      </li>
    </ol>
  </nav>

  <form action="/products/{{ $product->id }}" method="post" enctype="multipart/form-data" class="form">
    @csrf
    <div class="product-main">
      <div class="product-image">
        <div id="preview-container">
          @if ($product->image)
            <img id="preview-image" src="{{ asset('storage/' . $product->image) }}" alt="プレビュー" class="preview-img">
          @else
            <img id="preview-image" src="" alt="プレビュー" style="display: none;">
          @endif
        </div>

        <label for="image" class="file-label">ファイルを選択</label>
        <input type="file" name="image" id="image" class="file-input" hidden>
        <span id="file-name" class="file-name">
          {{ $product->image ? basename($product->image) : '' }}
          </span>

        @error('image')
          <p class="error">{{ $message }}</p>
        @enderror
      </div>

      <div class="product-form">
        <div class="product-group">
          <label class="product-label" for="name">商品名</label>
          <input type="text" id="name" name="name" placeholder="商品名を入力" value="{{ old('name', $product->name) }}">
          @error('name')
            <p class="error">{{ $message }}</p>
          @enderror
        </div>

        <div class="product-group">
          <label class="product-label" for="price">値段</label>
          <input type="number" id="price" name="price" placeholder="値段を入力" value="{{ old('price', $product->price) }}">
          @error('price')
            <p class="error">{{ $message }}</p>
          @enderror
        </div>

        @php
          $selected = old('season_ids', $product->seasons->pluck('id')->all());
        @endphp
        <fieldset class="season-options">     
          <legend>季節</legend>
          @foreach($seasons as $s)
            <label>
              <input type="checkbox" name="season_ids[]" value="{{ $s->id }}" {{ in_array($s->id, (array) old('season_ids', $selected ?? [])) ? 'checked' : '' }}>
              {{ $s->name }}
            </label>
          @endforeach
        </fieldset>
        @error('season_ids')
          <p class="error">{{ $message }}</p>
        @enderror
      </div>
    </div>
   
    <div class="product-group product-description">
      <label for="description" class="product-label">商品説明</label>
      <textarea id="description" name="description" placeholder="商品の説明を入力">{{ old('description', $product->description) }}</textarea>
      @error('description')
        <p class="error">{{ $message }}</p>
      @enderror
    </div>

  <div class="form-actions">
    <div class="form-actions__center">
      <a href="/products" class="btn btn-back">戻る</a>
      <button type="submit" class="btn btn-submit">変更を保存</button>
    </div>
  </form>

    <form action="/products/{{ $product->id }}/delete" method="post" class="form-actions__delete">
      @csrf
      <button type="submit" class="delete-btn">
        <img src="{{ asset('images/Vector.png') }}" alt="削除" class="delete-icon">
      </button>
    </form>
  </div>
</article>

<script>
document.getElementById('image').addEventListener('change', function(e) {
  const preview = document.getElementById('preview-container');
  const fileNameEl = document.getElementById('file-name');

  if (e.target.files.length > 0) {
    const file = e.target.files[0];
    const reader = new FileReader();

    fileNameEl.textContent = e.target.files[0].name;

    reader.onload = function(ev) {
      let img = preview.querySelector('img');
      if (!img) {
        img = document.createElement('img');
        img.classList.add('preview-img');
        preview.prepend(img);
      }
      img.src = ev.target.result;
    };
    reader.readAsDataURL(file);
  }
});
</script>

@endsection

