@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/confirm.css') }}">
@endsection

@section('content')
<h2>Confirm</h2>
<div class="contact-container">


        <table class="confirm-table">
            <tr>
                <th class="confirm-table__th">お名前</th>
                <td class="confirm-table__td">{{ $inputs['last_name'] ?? '' }}　{{ $inputs['first_name'] ?? '' }}</td>
            </tr>
            <tr>
                <th class="confirm-table__th">性別</th>
                <td class="confirm-table__td">{{ $genderMap[$inputs['gender']] ?? '不明' }}</td>
            </tr>
            <tr>
                <th class="confirm-table__th">メールアドレス</th>
                <td class="confirm-table__td">{{ $inputs['email'] }}</td>
            </tr>
            <tr>
                <th class="confirm-table__th">電話番号</th>
                <td class="confirm-table__td">{{ $inputs['tel'] }}</td>
            </tr>
            <tr>
                <th class="confirm-table__th">住所</th>
                <td class="confirm-table__td">{{ $inputs['address'] }}</td>
            </tr>
            <tr>
                <th class="confirm-table__th">建物名</th>
                <td class="confirm-table__td">{{ $inputs['building'] }}</td>
            </tr>
            <tr>
                <th class="confirm-table__th">お問い合わせの種類</th>
                <td class="confirm-table__td">{{ $categoryLabel ?? $inputs['category_id'] }}</td>
            </tr>
            <tr>
                <th class="confirm-table__th">内容</th>
                <td class="confirm-table__td">{{ $inputs['detail'] }}</td>
            </tr>
        </table>

    <div class="confirm-actions">
        <form action="/contacts" method="POST" class="confirm-form">
            @csrf
            {{-- hiddenで再送信 --}}
            @foreach ($inputs as $name => $value)
                <input type="hidden" name="{{ $name }}" value="{{ $value }}">
            @endforeach

            <button type="submit" class="button submit-button">送信</button>
        </form>

        {{-- 修正 --}}
        <form action="{{ route('contacts.back') }}" method="POST" class="confirm-form">
            @csrf
            @foreach ($inputs as $name => $value)
                <input type="hidden" name="{{ $name }}" value="{{ $value }}">
            @endforeach
            <button type="submit" class="button button--ghost">修正</button>
        </form>
    </div>

</div>
@endsection
