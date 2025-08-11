<?php

namespace Azuriom\Plugin\CaseOpener\Controllers;

use Azuriom\Http\Controllers\Controller;
use Azuriom\Models\User;
use Azuriom\Plugin\CaseOpener\Models\Logs;
use Azuriom\Plugin\CaseOpener\Models\Items;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CaseOpenerHomeController extends Controller
{
    /**
     * Show the home plugin page.
     */

    public function index(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->to('/user/login')->send();
        } else {
            $user = $request->user();

            $myLogs = Logs::with('item')
                ->where('user_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->limit(6)
                ->get();

            $items = Items::all();

            return view('case-opener::index', [
                'logs' => $myLogs,
                'items' => $items,
                'price_spin' =>  setting('case-opener.price_spin', 0),
            ]);
        }
    }

    public function startSpin(Request $request)
    {
        $user = $request->user(); // Get all user info
        $spin = $request->get('spin');
        $item = $request->get('item');
        $price = $request->get('price');

        // If the player does not exist, an error is returned
        if (!$user) return response()->json(['error' => trans('case-opener::messages.not-login')], 500);

        // If the player doesn't have enough money, an error is returned
        if ($user->money < $spin) return response()->json(['error' => trans('case-opener::messages.not-money')], 500);

        // If the stake is less than 0, an error is returned
        if ($spin < 0) return response()->json(['error' => trans('case-opener::messages.not-0')], 500);

        $user->money = $user->money - $spin;
        $user->save();

        return response()->json(['message' => $spin], 202);
    }

    public function getWin(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json(['error' => trans('case-opener::messages.not-login')], 401);
        }

        $data = $request->get('data');

        if (!isset($data['id'], $data['name'], $data['price'], $data['is_item'])) {
            return response()->json(['error' => trans('case-opener::messages.not-data')], 400);
        }

        $item = Items::find($data['id']);
        if (!$item) {
            return response()->json(['error' => trans('case-opener::messages.not-data')], 404);
        }

        if ($item->is_item == 0) {
            $user->money = $user->money + $item->price;
            $user->save();
        }

        Logs::create([
            'user_id'    => $user->id,
            'item_id'    => $item->id,
            'price'      => (float)$data['price'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['message' => ""], 202);
    }
}
