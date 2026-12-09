<?php

namespace App\Http\Controllers;

use App\Models\CreditTransaction;
use App\Models\ShopItem;
use App\Models\ShopOrder;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        return view('shop.index', [
            'items' => ShopItem::where('available', true)->orderBy('price_credits')->get(),
            'orders' => ShopOrder::with('item')->where('user_id', $request->user()->id)->latest()->get(),
            'transactions' => CreditTransaction::where('user_id', $request->user()->id)->latest()->limit(12)->get(),
        ]);
    }

    public function redeem(Request $request, ShopItem $item)
    {
        abort_unless($item->available, 404);
        $result = DB::transaction(function () use ($request, $item) {
            $user = User::lockForUpdate()->findOrFail($request->user()->id);
            $lockedItem = ShopItem::lockForUpdate()->findOrFail($item->id);
            if (!$lockedItem->available) return ['ok' => false, 'message' => 'This reward is no longer available.'];
            if ($user->credit_balance < $lockedItem->price_credits) return ['ok' => false, 'message' => 'You need more credits for this reward.'];

            $user->credit_balance -= $lockedItem->price_credits;
            $user->save();
            $order = ShopOrder::create([
                'user_id' => $user->id,
                'shop_item_id' => $lockedItem->id,
                'credits_spent' => $lockedItem->price_credits,
                'euro_value' => round($lockedItem->price_credits / 150, 2),
                'status' => 'requested',
            ]);
            CreditTransaction::create([
                'user_id' => $user->id,
                'amount' => -$lockedItem->price_credits,
                'balance_after' => $user->credit_balance,
                'source_type' => 'shop_spend',
                'source_id' => $order->id,
                'description' => 'Reward request: '.$lockedItem->name,
            ]);
            return ['ok' => true, 'message' => 'Reward request recorded. An admin will arrange fulfilment; credits were deducted at the displayed shop value.'];
        });

        return redirect()->route('shop.index')->with($result['ok'] ? 'success' : 'error', $result['message']);
    }
}
