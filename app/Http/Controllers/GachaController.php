<?php

namespace App\Http\Controllers;

use App\Enums\GachaRewardKind;
use App\Http\Requests\ClaimGachaRewardRequest;
use App\Models\GachaDraw;
use App\Services\GachaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class GachaController extends Controller
{
    public function __construct(private readonly GachaService $gacha) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        $resultId = $request->session()->get('gacha_result');

        return view('gacha.index', [
            'user' => $user,
            'cost' => $this->gacha->cost(),
            'rates' => $this->gacha->rates(),
            'result' => $user && $resultId ? $user->gachaDraws()->find($resultId) : null,
        ]);
    }

    public function draw(Request $request): RedirectResponse
    {
        $draw = $this->gacha->draw($request->user());

        $message = match ($draw->kind) {
            GachaRewardKind::Physical => 'Selamat! Kamu mendapatkan '.$draw->reward_name.'. Klaim hadiahmu di riwayat gacha.',
            GachaRewardKind::Wallpaper => 'Kamu mendapatkan wallpaper eksklusif. Unduh kapan saja dari riwayat gacha.',
            GachaRewardKind::Zonk => 'Zonk! Dewi keberuntungan sedang beristirahat. Coba lagi lain waktu.',
        };

        return redirect()->route('gacha.index')
            ->with('gacha_result', $draw->id)
            ->with($draw->kind === GachaRewardKind::Zonk ? 'error' : 'success', $message);
    }

    public function history(Request $request): View
    {
        return view('gacha.history', [
            'draws' => $request->user()->gachaDraws()->latest()->orderByDesc('id')->paginate(15)->withQueryString(),
        ]);
    }

    public function claim(ClaimGachaRewardRequest $request, GachaDraw $draw): RedirectResponse
    {
        $this->gacha->claim($request->user(), $draw, $request->validated('shipping_address'));

        return back()->with('success', 'Klaim diterima. Admin guild akan segera mengirim hadiahmu.');
    }

    public function download(Request $request, GachaDraw $draw): RedirectResponse
    {
        Gate::authorize('download', $draw);

        return redirect()->away($this->gacha->wallpaperUrl($request->user(), $draw));
    }
}
