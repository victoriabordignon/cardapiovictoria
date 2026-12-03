<?php

namespace App\Livewire;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Livewire\Component;

class HomeAuth extends Component
{
    public string $mode = 'login';

    public string $name = '';

    public string $email = '';

    public string $password = '';

    public string $password_confirmation = '';

    public bool $remember = false;

    public function setMode(string $mode): void
    {
        if (! in_array($mode, ['login', 'register'], true)) {
            return;
        }

        $this->mode = $mode;
        $this->reset(['name', 'email', 'password', 'password_confirmation', 'remember']);
        $this->resetValidation();
    }

    public function authenticate()
    {
        $this->email = Str::lower(trim($this->email));

        if ($this->mode === 'register') {
            $data = $this->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
                'password' => ['required', 'string', 'min:8', 'confirmed'],
            ], [
                'email.unique' => 'Este e-mail já está cadastrado. Entre na sua conta ou use outro e-mail.',
                'password.min' => 'A senha deve ter pelo menos 8 caracteres.',
                'password.confirmed' => 'A confirmação da senha não corresponde.',
            ]);

            $user = User::create($data);
            Auth::login($user);
        } else {
            $data = $this->validate([
                'email' => ['required', 'string', 'email'],
                'password' => ['required', 'string'],
            ]);

            $throttleKey = Str::transliterate($data['email'].'|'.request()->ip());

            if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
                $this->addError('email', 'Muitas tentativas de acesso. Aguarde '.RateLimiter::availableIn($throttleKey).' segundos e tente novamente.');

                return;
            }

            if (! Auth::attempt($data, $this->remember)) {
                RateLimiter::hit($throttleKey, 60);
                $this->addError('email', 'Não foi possível entrar. Confira seu e-mail e sua senha ou crie uma conta.');

                return;
            }

            RateLimiter::clear($throttleKey);
        }

        if (request()->hasSession()) {
            request()->session()->regenerate();
        }

        return $this->redirectRoute('restaurants.index');
    }

    public function render()
    {
        return view('livewire.home-auth');
    }
}
