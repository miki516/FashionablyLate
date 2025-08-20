<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Requests\ContactRequest;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ContactController extends Controller
{
    public function confirm(ContactRequest $request)
    {
        $inputs = $request->validated();

        if (isset($inputs['tel1'], $inputs['tel2'], $inputs['tel3'])) {
            $inputs['tel'] = $inputs['tel1'].$inputs['tel2'].$inputs['tel3'];
        }

        // 表示用のラベルだけ別変数で用意
        $genderMap = [1=>'男性',2=>'女性',3=>'その他'];
        $categoryLabel = \App\Models\Category::find($inputs['category_id'])?->content;

        return view('contacts.confirm', compact('inputs','genderMap','categoryLabel'));
    }

    public function store(ContactRequest $request)
    {
        $inputs = $request->validated();

        // tel結合
        $inputs['tel'] = ($inputs['tel1'] ?? '') . ($inputs['tel2'] ?? '') . ($inputs['tel3'] ?? '');

        // 使わないやつは削除
        unset($inputs['tel1'], $inputs['tel2'], $inputs['tel3']);

        // DB保存
        Contact::create($inputs);

        return redirect()->route('contacts.thanks');
    }

    public function destroy($id)
    {
    $contact = Contact::findOrFail($id);
    $contact->delete();

    return redirect()->route('contacts.index')->with('message', '削除しました');
    }

    public function create()
    {
        $categories = Category::orderBy('id')->get(); // プルダウン用

        return view('contacts.create', compact('categories'));
    }
    
    public function export(Request $request): StreamedResponse
    {
        // ファイル名
        $fileName = 'contacts_' . now()->format('Ymd_His') . '.csv';

        // ▼日本のExcel対策：文字化けしにくい SJIS-win を使うパターン
        $headers = [
            'Content-Type'        => 'text/csv; charset=Shift_JIS',
            'Content-Disposition' => "attachment; filename*=UTF-8''{$fileName}",
        ];

        // 検索条件は一覧と同じスコープを流用（例）
        $query = Contact::query()
            ->with('category')
            ->keyword($request->input('keyword'))
            ->gender($request->input('gender'))
            ->category($request->input('category_id'))
            ->contactDate($request->input('date'))
            ->orderByDesc('id');

        return response()->stream(function () use ($query) {
            $out = fopen('php://output', 'w');

            // ヘッダー行
            $header = ['ID', '姓', '名', '性別', 'メール', '電話番号', '住所', '建物名', 'カテゴリ', '詳細', '登録日'];
            fputcsv($out, array_map(fn($v) => mb_convert_encoding($v, 'SJIS-win', 'UTF-8'), $header));

            // 本文（1,000件ずつ）
            $query->chunk(1000, function ($rows) use ($out) {
                foreach ($rows as $c) {
                    $row = [
                        $c->id,
                        $c->last_name,
                        $c->first_name,
                        match ($c->gender) { 1 => '男性', 2 => '女性', 3 => 'その他', default => '' },
                        $c->email,
                        $c->tel,
                        $c->address,
                        $c->building,
                        optional($c->category)->content,
                        $c->detail,
                        optional($c->created_at)?->format('Y-m-d H:i:s')                        
                    ];
                    // Excel想定でSJISに変換
                    $row = array_map(fn($v) => mb_convert_encoding((string)$v, 'SJIS-win', 'UTF-8'), $row);
                    fputcsv($out, $row);
                }
            });

            fclose($out);
        }, 200, $headers);
    }

    public function back(\Illuminate\Http\Request $request)
    {
        return redirect()
            ->route('contacts.create')
            ->withInput($request->all()); // ← old() に入る
    }

}
