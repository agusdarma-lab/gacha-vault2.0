<?php

namespace App\Http\Controllers\Auth;

use App\Enums\PointReason;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use App\Services\PointService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(RegisterRequest $request, PointService $points): RedirectResponse
    {
        $user = DB::transaction(function () use ($request, $points): User {
            $user = User::query()->create($request->safe()->only(['username', 'password']));
            $points->credit($user, (int) config('gacha.start_points'), PointReason::RegistrationBonus);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('home')
            ->with('success', 'Akun berhasil dibuat. Kamu menerima '.config('gacha.start_points').' poin sebagai bekal petualangan!');
    }
}
