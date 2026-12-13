<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\View\View;

class PasswordResetController extends Controller
{
    public function create(): View
    {
        return view('auth.forgot');
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        if (in_array(config('mail.default'), ['log', 'array'], true)) {
            return back()
                ->withErrors(['email' => 'إرسال الإيميلات مازال ما مكوّنش. خاص إعداد Gmail SMTP فملف .env.'])
                ->onlyInput('email');
        }

        $status = Password::sendResetLink($request->only('email'));

        if ($status === Password::RESET_THROTTLED) {
            return back()
                ->withErrors(['email' => 'انتظر دقيقة قبل طلب رابط جديد.'])
                ->onlyInput('email');
        }

        return back()->with(
            'status',
            'إلا كان هاد البريد مربوط بحساب، غادي توصلك فيه رسالة فيها رابط آمن لتغيير كلمة السر.',
        );
    }

    public function edit(Request $request, string $token): View
    {
        return view('auth.reset', [
            'token' => $token,
            'email' => $request->query('email', ''),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'confirmed', PasswordRule::min(8)],
        ]);

        $status = Password::reset($data, function (User $user, string $password): void {
            $user->forceFill([
                'password' => Hash::make($password),
                'remember_token' => Str::random(60),
            ])->save();

            event(new PasswordReset($user));
        });

        if ($status === Password::PASSWORD_RESET) {
            return redirect()
                ->route('login')
                ->with('status', 'تبدلات كلمة السر بنجاح. دابا تقدر تدخل بها.');
        }

        $message = $status === Password::RESET_THROTTLED
            ? 'انتظر دقيقة قبل المحاولة من جديد.'
            : 'الرابط منتهي أو غير صالح. طلب رابط جديد باش تبدل كلمة السر.';

        return back()
            ->withErrors(['email' => $message])
            ->withInput($request->only('email'));
    }
}
