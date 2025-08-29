@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/register.css') }}">
@endsection

@section('content')
<div class="product-register">
  <h2 class="form-title">商品登録</h2>

  <form action="/products/register" method="post" enctype="multipart/form-data" class="product-form">
    @csrf

    <div class="form-group">
      <label for="name" class="form-label">商品名<span class="required">必須</span></label>
      <input type="text" name="name" id="name" class="form-input" placeholder="商品名を入力" value="{{ old('name') }}">
      @error('name')
        <p class="error">{{ $message }}</p>
      @enderror
    </div>

    <div class="form-group">
      <label for="price" class="form-label">値段<span class="required">必須</span></label>
      <input type="number" name="price" id="price" class="form-input" placeholder="値段を入力" value="{{ old('price') }}">
      @error('price')
        <p class="error">{{ $message }}</p>
      @enderror
    </div>

    <div class="form-group">
      <label for="image" class="form-label">商品画像<span class="required">必須</span></label>
      <div id="preview-container">
        <img id="preview-image" src="" alt="プレビュー" style="display: none;">
      </div>
  
      <label for="image" class="file-label">ファイルを選択</label>
      <input type="file" name="image" id="image" class="file-input" hidden>

    
      <span id="file-name" class="file-name"></span>
      @error('image')
        <p class="error">{{ $message }}</p>
      @enderror
    </div>

    <div class="form-group">
      <label class="form-label">
        季節<span class="required">必須</span>
        <span class="note">複数選択可</span>
      </label>
      <div class="season-options">
        <label><input type="checkbox" name="seasons[]" value="1" {{ in_array(1, old('seasons', [])) ? 'checked' : '' }}>春</label>
        <label><input type="checkbox" name="seasons[]" value="2" {{ in_array(2, old('seasons', [])) ? 'checked' : '' }}>夏</label>
        <label><input type="checkbox" name="seasons[]" value="3" {{ in_array(3, old('seasons', [])) ? 'checked' : '' }}>秋</label>
        <label><input type="checkbox" name="seasons[]" value="4" {{ in_array(4, old('seasons', [])) ? 'checked' : '' }}>冬</label>
      </div>
      @error('seasons')
        <p class="error">{{ $message }}</p>
      @enderror
    </div>

    <div class="form-group">
      <label for="description" class="form-label">商品説明<span class="required">必須</span></label>
      <textarea name="description" id="description" class="form-textarea" placeholder="商品の説明を入力">{{ old('description') }}</textarea>
      @error('description')
        <p class="error">{{ $message }}</p>
      @enderror
    </div>

    <div class="form-actions">
      <a href="/products" class="btn btn-back">戻る</a>
      <button type="submit" class="btn btn-submit">登録</button>
    </div>
  </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('image');
    const previewImg = document.getElementById('preview-image');
    const fileNameEl = document.getElementById('file-name');

    if (input) {
        input.addEventListener('change', function (e) {
            const file = e.target.files[0];

            if (file) {
                fileNameEl.textContent = file.name;

                const reader = new FileReader();
                reader.onload = function (event) {
                    previewImg.src = event.target.result;
                    previewImg.style.display = 'block';
                };
                reader.readAsDataURL(file);
            } else {
                fileNameEl.textContent = '';
                previewImg.style.display = 'none';
            }
        });
    }
});
</script>

@endsection