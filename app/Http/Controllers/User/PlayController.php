<?php

namespace App\Http\Controllers\User;

use App\Constants\Status;
use App\Games\GamePlayer;
use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PlayController extends Controller
{
    public function playGame($alias, $isDemo = null)
    {
        $game      = Game::active()->where('alias', $alias)->firstOrFail();
        $pageTitle = "Play " . $game->name;
        $user = $this->resolvePlayer($isDemo);

        if (!$user) {
            return to_route('user.login');
        }

        $balance = ($isDemo === 'demo') ? @$user->demo_balance : @$user->balance;
        return view('Template::user.games.' . $alias, compact('game', 'pageTitle', 'isDemo', 'balance'));
    }

    public function investGame(Request $request, $alias, $isDemo = null)
    {
        if (!$this->resolvePlayer($isDemo)) {
            return response()->json(['error' => 'Please login to continue'], 401);
        }

        $gamePlayer = new GamePlayer($alias, $isDemo);
        return $gamePlayer->startGame();
    }

    public function gameEnd(Request $request, $alias, $isDemo = null)
    {
        if (!$this->resolvePlayer($isDemo)) {
            return response()->json(['error' => 'Please login to continue'], 401);
        }

        $gamePlayer = new GamePlayer($alias, $isDemo);
        return $gamePlayer->completeGame();
    }

    private function resolvePlayer($isDemo)
    {
        if ($isDemo && $isDemo !== 'demo') {
            abort(404);
        }

        if (auth()->check()) {
            return auth()->user();
        }

        if ($isDemo !== 'demo' || !gs('guest_demo_mode')) {
            return null;
        }

        $guestUser = $this->resolveGuestDemoUser();
        Auth::onceUsingId($guestUser->id);

        return auth()->user();
    }

    private function resolveGuestDemoUser(): User
    {
        $guestUser = User::where('id', session('guest_demo_user_id'))
            ->where('email', 'like', 'guest_demo_%@demo.local')
            ->first();

        if ($guestUser) {
            return $guestUser;
        }

        $token = Str::lower(Str::random(12));

        $guestUser = new User();
        $guestUser->email = "guest_demo_{$token}@demo.local";
        $guestUser->firstname = 'Demo';
        $guestUser->lastname = 'Guest';
        $guestUser->password = bcrypt(Str::random(40));
        $guestUser->username = 'guest_' . Str::lower(Str::random(10));
        $guestUser->ref_by = 0;
        $guestUser->kv = Status::YES;
        $guestUser->ev = Status::YES;
        $guestUser->sv = Status::YES;
        $guestUser->ts = Status::DISABLE;
        $guestUser->tv = Status::ENABLE;
        $guestUser->status = Status::USER_ACTIVE;
        $guestUser->demo_balance = gs('demo_balance') ?? 0;
        $guestUser->save();

        session()->put('guest_demo_user_id', $guestUser->id);

        return $guestUser;
    }
}
