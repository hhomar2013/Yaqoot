<?php

namespace App\Livewire\Backend\Auth;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Logout extends Component
{
    public function logout()
    {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();

        return redirect()->to(app()->getLocale().'/login');
    }

    public function render()
    {
        return <<<'HTML'
        <div>
              <a href="" wire:click.prevent="logout" class="nav-link nav-link-danger">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-width="2"
                      d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                  </path>
              </svg>
              <span class="text-sm">{{__('Logout')}}</span>
          </a>

        </div>
        HTML;
    }
}
