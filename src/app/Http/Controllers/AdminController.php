<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Category;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        $contacts = Contact::with('category')
            ->keyword($request->input('keyword'))         // 氏名/メール
            ->gender($request->input('gender'))           // 1,2,3
            ->category($request->input('category_id'))    // categories.id
            ->contactDate($request->input('date'))        // yyyy-mm-dd
            ->orderByDesc('id')
            ->paginate(7)
            ->appends($request->query());                 // ページ送りで条件維持

        $categories = Category::orderBy('id')->get();     // プルダウン用

        return view('contacts.index', compact('contacts','categories'));
    }
}
