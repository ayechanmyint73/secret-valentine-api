<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ValentineCard;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ValentineCardController extends Controller
{
    // store the data
    public function store(Request $request)
    {
        // validate
        $request->validate([
            'sender_name' => 'required|string|max:255',
            'receiver_name' => 'required|string|max:255',
            'message' => 'required|string|max:1000',
            'theme' => 'required|string',
            'location' => 'nullable|string|max:255'
        ]);

        // generate the random code
        do {
            $shortCode = strtoupper(Str::random(6));
        } while (ValentineCard::where('short_code', $shortCode)->exists());

        // create card
        $card = ValentineCard::create([
            'short_card' => $shortCode,
            'sender_name' => $request->sender_name,
            'receiver_name' => $request->receiver_name,
            'message' => $request->message,
            'theme' => $request->theme,
            'location' => $request->location,
        ]);

        // display message
        return response()->json([
            'message' => 'Card created successfully',
            'short_code' => $card->short_code
        ], 201);

    }

    // show the data
    public function show($code)
    {
        $card = ValentineCard::where('short_code', $code)->first();

        // find the matched code, then return message
        if(!$code){
            return response()->json([
                'message' => 'Invalid Code'
            ], 404);
        }

        // increment view count
        $card->increment('views_count');

        return response()->json($card);
    }
}
