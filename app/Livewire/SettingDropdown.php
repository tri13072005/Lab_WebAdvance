<?php

namespace App\Livewire;

use App\Events\BrowserEvent;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Illuminate\View\View;
use Livewire\Component;

class SettingDropdown extends Component
{
    public string $theme = 'auto';

    public string $locale = 'en';

    private const THEMES = ['theme-light', 'theme-dark', 'auto'];

    private const LOCALES = ['en', 'vi', 'ja'];

    public function mount(): void
    {
        $theme = Session::get('theme', 'auto');
        $this->theme = in_array($theme, self::THEMES, true) ? $theme : 'auto';
        $this->locale = App::currentLocale();
    }

    public function setLocale(string $locale): void
    {
        abort_unless(in_array($locale, self::LOCALES, true), 422);

        $this->locale = $locale;
        Session::put('locale', $locale);
    }

    public function setTheme(string $theme): void
    {
        abort_unless(in_array($theme, self::THEMES, true), 422);

        $this->theme = $theme;
        Session::put('theme', $theme);
        $this->dispatch(BrowserEvent::THEME_CHANGED, theme: $theme);
    }

    public function render(): View
    {
        return view('livewire.setting-dropdown');
    }
}
