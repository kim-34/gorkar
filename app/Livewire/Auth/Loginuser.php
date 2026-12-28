<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.guest')]
#[Title('Masuk | Dashboard GOR')]
class Loginuser extends Component
{
    public string $email = '';
    public string $password = '';
    public bool $remember = false;
    public function rules(): array
    {
        return [
            'email' => ['required'],
            'password' => ['required']
        ];
    }

    public function login()
    {
        $this->validate();

        if (! Auth::guard('admin')->attempt(
            ['email' => $this->email, 'password' => $this->password],
            $this->remember
        )) {
            $this->addError('email', 'Email atau password salah.');
            $this->reset('password');
            return;
        }

        return $this->redirectRoute('transaksibooking', navigate: true);
    }



    protected function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        $second = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => "Terlalu banyak percobaan silahkan tunggu {$second} detik.",
        ]);
    }
    protected function throttleKey(): string
    {
        return 'admin|' . Str::transliterate(Str::lower($this->email) . '|' . request()->ip());
    }
    #[Layout('layouts.guest')]
    public function render()
    {
        return view('livewire.loginuser');
    }
}
