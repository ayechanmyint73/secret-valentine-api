<?php

namespace App\Http\Controllers;

use App\Models\ValentineCard;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ValentineCardController extends Controller
{
    // create
    public function create(){
        return view('create');
    }

    // store
    public function store(Request $request){
        $request->validate(
            [
                'sender_name' => 'required|max:255',
                'receiver_name' => 'required|max:255',
                'message' => 'required|max:1000',
                'theme' => 'required',
                'location' => 'nullable|max:255'
            ]
        );

        do {
            $shortCode = strtoupper(Str::random(6));
        } while (ValentineCard::where('short_code', $shortCode)->exists());

        $card = ValentineCard::create([
            'short_code' => $shortCode,
            'sender_name' => $request->sender_name,
            'receiver_name' => $request->receiver_name,
            'message' => $request->message,
            'theme' => $request->theme,
            'location' => $request->location,
        ]);

        return redirect('/card/' . $card->short_code);
    }

    // redeeme code
    public function redeem(Request $request){
        return redirect('/card/' . $request->short_code);
    }

    // show
    public function show($code){
        $card = ValentineCard::where('short_code', $code)->first();

        if(!$card){
            return redirect('/')->with('error', 'Invalid code!');
        }

        $card->increment('view_counts');

        return view('card', compact('card'));
    }
}
