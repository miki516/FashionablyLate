@extends('layouts.app')

@section('css')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/index.css') }}">
@endsection

@section('header-button')
<form method="POST" action="{{ route('logout') }}" class="site-header__logout-form">
  @csrf
  <button type="submit" class="site-header__logout-button">logout</button>
</form>
@endsection

@section('content')
  <h2 class="admin__title">Admin</h2>

  <div class="admin__contents">

  {{-- 検索 --}}
  <form method="GET" action="/admin" class="admin-search">
    <input
      type="text"
      name="keyword"
      class="admin-search__input"
      placeholder="名前やメールアドレスを入力してください"
      value="{{ request('keyword') }}"
    >

    {{-- 性別 --}}
    <select class="admin-search__select" name="gender">
    {{-- 初期表示のプレースホルダー --}}
    <option value="" disabled @if(!request()->has('gender')) selected @endif>性別</option>

    {{-- 全て --}}
    <option value="" @if(request('gender')==='') selected @endif>全て</option>

    {{-- 個別 --}}
    <option value="1" @if(request('gender')==='1') selected @endif>男性</option>
    <option value="2" @if(request('gender')==='2') selected @endif>女性</option>
    <option value="3" @if(request('gender')==='3') selected @endif>その他</option>
    </select>

    {{-- お問い合わせの種類 --}}
    <select class="admin-search__select" name="category_id">
      <option selected disabled>お問い合わせの種類</option>
      @foreach($categories as $cat)
        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
          {{ $cat->content }}
        </option>
      @endforeach
    </select>

    {{-- 日付 --}}
    <input type="date" class="admin-search__date" name="date" value="{{ request('date') }}">

    {{-- 検索 --}}
    <button type="submit" class="admin-search__button">検索</button>

    {{-- リセット --}}
    <a href="/admin" class="admin-reset__button">リセット</a>
  </form>

  {{-- エクスポート --}}
  <div class="admin__actions">
    <a class="admin-export__button"
        href="{{ route('contacts.export', request()->query()) }}">エクスポート
    </a>

  {{-- Pagination --}}
    <div class="admin__pagination">
      {{ $contacts->links() }}
    </div>
  </div>

  {{-- Result Table --}}
  <table class="admin-table">
    <thead class="admin-table__head">
      <tr class="admin-table__row">
        <th class="admin-table__cell">お名前</th>
        <th class="admin-table__cell">性別</th>
        <th class="admin-table__cell">メールアドレス</th>
        <th class="admin-table__cell">お問い合わせの種類</th>
        <th class="admin-table__cell"></th>
      </tr>
    </thead>
    <tbody class="admin-table__body">
      @foreach($contacts as $c)
        <tr class="admin-table__row">
          <td class="admin-table__cell">{{ $c->full_name }}</td>
          <td class="admin-table__cell">{{ $c->gender_label }}</td>
          <td class="admin-table__cell">{{ $c->email }}</td>
          <td class="admin-table__cell">{{ $c->category?->content }}</td>
          <td class="admin-table__cell">
            <a href="#modal-{{ $c->id }}" class="admin-detail__button">詳細</a>
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>

  {{-- Modals --}}
  @foreach($contacts as $c)
    <div id="modal-{{ $c->id }}" class="admin-modal">
      <div class="admin-modal__content">
        <a href="#" class="admin-modal__close" aria-label="閉じる"></a>

        <table class="admin-modal__table">
          <tr><th>お名前</th><td>{{ $c->full_name }}</td></tr>
          <tr><th>性別</th><td>{{ $c->gender_label }}</td></tr>
          <tr><th>メールアドレス</th><td>{{ $c->email }}</td></tr>
          <tr><th>電話番号</th><td>{{ $c->tel }}</td></tr>
          <tr><th>住所</th><td>{{ $c->address }}</td></tr>
          <tr><th>建物名</th><td>{{ $c->building }}</td></tr>
          <tr><th>お問い合わせの種類</th><td>{{ $c->category?->content }}</td></tr>
          <tr><th>お問い合わせ内容</th><td>{{ $c->detail }}</td></tr>
        </table>

        <form action="{{ route('contacts.destroy', $c->id) }}" method="POST" class="admin-modal__actions">
          @csrf
          @method('DELETE')
          <button type="submit" class="admin-btn--delete">削除</button>
        </form>
      </div>
    </div>
  @endforeach

@endsection
</div>