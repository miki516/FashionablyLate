@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/create.css') }}">
@endsection

@section('content')

    <h2>Contact</h2>
<div class="contact-container">
    {{-- 確認画面へPOST --}}
    <form action="/confirm" method="POST" class="contact-form">
      @csrf

      {{-- お名前（姓・名） --}}
      <div class="form-group">
        <label class="form-label">お名前<span class="required">※</span></label>
        <div class="form-input-group--name">

        <div class="form-input-wrapper">
          <input type="text" name="last_name" class="form-input--name" placeholder="例: 山田" value="{{ old('last_name') }}">
          @error('last_name') <p class="error">{{ $message }}</p> @enderror
          </div>
          
          <div class="form-input-wrapper">
          <input type="text" name="first_name" class="form-input--name" placeholder="例: 太郎" value="{{ old('first_name') }}">
          @error('first_name') <p class="error">{{ $message }}</p> @enderror
          </div>
        
        
        
        </div>
      </div>

      {{-- 性別（1:男性 2:女性 3:その他）デフォルト男性 --}}
      <div class="form-group">
        <label class="form-label">性別 <span class="required">※</span></label>
        <div class="form-input-wrapper">
          <div class="form-input-group--radio">
            <label class="radio-label">
              <input type="radio" name="gender" value="1" {{ (string)old('gender', '1') === '1' ? 'checked' : '' }}>
              <span class="radio-custom"></span> 男性
            </label>
            <label class="radio-label">
              <input type="radio" name="gender" value="2" {{ (string)old('gender') === '2' ? 'checked' : '' }}>
              <span class="radio-custom"></span> 女性
            </label>
            <label class="radio-label">
              <input type="radio" name="gender" value="3" {{ (string)old('gender') === '3' ? 'checked' : '' }}>
              <span class="radio-custom"></span> その他
            </label>
          </div>
          @error('gender')
            <p class="error">{{ $message }}</p>
          @enderror
        </div>
      </div>

      {{-- メールアドレス --}}
      <div class="form-group">
        <label for="email" class="form-label">メールアドレス<span class="required">※</span></label>
        
        <div class="form-input-group">
          <div class="form-input-wrapper">
            <input 
              type="email" 
              id="email" 
              name="email" 
              class="form-input--full" 
              placeholder="例: test@example.com" 
              value="{{ old('email') }}"
            >
            @error('email')
              <p class="error">{{ $message }}</p>
            @enderror
          </div>
        </div>
      </div>

      {{-- 電話番号 --}}
      <div class="form-group">
        <label class="form-label">電話番号<span class="required">※</span></label>
        <div class="form-input-group--tel">

          <div class="form-input-wrapper">
            <input type="tel" name="tel1" class="form-input--tel" placeholder="080" value="{{ old('tel1') }}">
            @error('tel1') <p class="error">{{ $message }}</p> @enderror
          </div>

          <span>-</span>

          <div class="form-input-wrapper">
            <input type="tel" name="tel2" class="form-input--tel" placeholder="1234" value="{{ old('tel2') }}">
            @error('tel2') <p class="error">{{ $message }}</p> @enderror
          </div>

          <span>-</span>

          <div class="form-input-wrapper">
            <input type="tel" name="tel3" class="form-input--tel" placeholder="5678" value="{{ old('tel3') }}">
            @error('tel3') <p class="error">{{ $message }}</p> @enderror
          </div>

        </div>
      </div>

      {{-- 住所 --}}
      <div class="form-group">
        <label for="address" class="form-label">住所<span class="required">※</span></label>
        
        <div class="form-input-group">
          <div class="form-input-wrapper">
            <input 
              type="text" 
              id="address" 
              name="address" 
              class="form-input--full" 
              placeholder="例: 東京都渋谷区千駄ヶ谷1-2-3" 
              value="{{ old('address') }}"
            >
            @error('address')
              <p class="error">{{ $message }}</p>
            @enderror
          </div>
        </div>
      </div>

      {{-- 建物名（任意） --}}
      <div class="form-group">
        <label for="building" class="form-label">建物名</label>
        <div class="form-input-group">
          <input type="text" id="building" name="building" class="form-input--full" placeholder="例: 千駄ヶ谷マンション101" value="{{ old('building') }}">
        </div>
      </div>

      {{-- お問い合わせの種類（categories） --}}
      <div class="form-group">
        <label for="inquiry_type" class="form-label">お問い合わせの種類<span class="required">※</span></label>
        <div class="form-input-group">
          <div class="form-input-wrapper">
          <select id="inquiry_type" name="category_id" class="form-input--select">
            <option value="" disabled {{ old('category_id') ? '' : 'selected' }}>選択してください</option>
            @foreach($categories as $cat)
              <option value="{{ $cat->id }}" 
              {{ (string)old('category_id') === (string)$cat->id ? 'selected' : '' }}>
                {{ $cat->content }}</option>
            @endforeach
          </select>
           @error('category_id') <p class="error">{{ $message }}</p> @enderror
           </div>
        </div>
       
      </div>

    {{-- お問い合わせ内容 --}}
    <div class="form-group">
      <label for="inquiry_content" class="form-label">
        お問い合わせ内容<span class="required">※</span>
      </label>

      <div class="form-input-group">
        <div class="form-input-wrapper">
          <textarea 
            id="inquiry_content" 
            name="detail" 
            class="form-input--textarea" 
            placeholder="お問い合わせ内容をご記載ください"
          >{{ old('detail') }}</textarea>

          @error('detail')
            <p class="error">{{ $message }}</p>
          @enderror
        </div>
      </div>
    </div>

      <div class="confirm-actions">
        <button type="submit" class="submit-button">確認画面</button>
      </div>
    </form>

</div>
@endsection
