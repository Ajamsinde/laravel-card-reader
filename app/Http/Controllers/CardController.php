<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\CardExport;
use Illuminate\Support\Facades\Storage;
use App\Models\Card;
use App\Exports\ArrayExport;

class CardController extends Controller
{
    

    

public function save(Request $request)
{
    // تحقق أولاً
    if (!$request->pin || !$request->serial) {
        return back()->with('error', 'يجب توفير كلا الرقمين: PIN و Serial.');
    }

    // ثم قم بالحفظ بعد التحقق
    $card = Card::create([
        'pin' => $request->pin,
        'serial' => $request->serial,
    ]);

    return redirect('/cards')->with('success', 'تم حفظ الكارت بنجاح');
}



public function index()
{
    $cards = Card::latest()->get();
    return view('cards.index', compact('cards'));
}

public function export()
{
    $cards = Card::select('pin', 'serial')->get()->toArray();
    $data = array_merge([['PIN', 'Serial']], $cards);
    return Excel::download(new ArrayExport($data), 'cards.xlsx');
}

}
