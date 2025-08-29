@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/product.css') }}">
@endsection

@section('content')
<div class="catalog">
  <div class="catalog-inner">
    <div class="content-header">
      <h2 class="content-header__heading">商品一覧</h2>
      <a class="btn-register btn" href="/products/register">+ 商品を追加</a>
    </div>

    <div class="list">
      <aside class="filters">
        <form class="filters-search" action="/products" method="get">
          @csrf
          <input class="filters-search__keyword-input" type="text" name="q" placeholder="商品名で検索" value="{{ $keyword }}">
          <button class="filters-search__btn btn" type="submit">検索</button>

          <label for="sort" class="filters-sort__label">価格順で表示</label>
          <div class="filters-sort__wrapper">
            <select name="sort" id="sort" class="filters-sort__select" onchange="this.form.submit()">
              <option value="" disabled selected hidden>価格で並び替え</option>
              <option value="price_desc" {{ $sortKey==='price_desc' ? 'selected':'' }}>高い順に表示</option>
              <option value="price_asc" {{ $sortKey==='price_asc' ? 'selected':'' }}>安い順に表示</option>
            </select>
          </div>

          @if(in_array($sortKey, ['price_asc','price_desc'], true))
            <span class="filters-sort__tag">
              {{ $sortKey==='price_asc' ? '価格の安い順' : '価格の高い順' }}
              <a class="filters-sort__tag--delete" href="/products">×</a>
            </span>
          @endif
        </form>
      </aside>

      <main class="cards"> 
        @foreach($products as $p)
            <a class="card" href="/products/{{ $p->id }}">
              <img src="{{ Storage::url($p->image) }}" alt="{{ $p->name }}">
              <div class="card-content">
                <h3 class="card-content__name">{{ $p->name }}</h3>
                <span class="card-content__price">¥{{ number_format($p->price) }}</span>
              </div>
            </a>
        @endforeach
      </main>     
    </div>

    <div class="pagination-wrapper">
      {{ $products->links('vendor.pagination.custom') }}
    </div>
  </div>  
</div>
@endsection