<?php

namespace App\Livewire\Backend\Auth;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

class LoginIndex extends Component
{
    public function boot()
    {
        if (Auth::check()) {
            return redirect(route('admin.dashboard'));
        }
    }

    public $email = '';

    public $password = '';

    public $rememberMe = false;

    public function login()
    {
        $this->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->rememberMe)) {

            session()->regenerate();
            $this->resetValidation();
            $this->reset(['email', 'password']);

            return redirect()->intended('/');
        }

        $this->addError('email', __('The provided credentials do not match our records.'));
    }

    public function logout()
    {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();

        return redirect(route('login'));
    }

    #[Layout('backEnd.layouts.auth')]
    public function render()
    {
        return view('livewire.backend.auth.login-index')->title(__('login'));
    }
}
