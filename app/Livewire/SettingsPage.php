<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Tenant;

class SettingsPage extends Component
{
    // Tenant (Firm) Profile Properties
    public string $firmName = '';
    public string $legalName = '';
    public string $firmEmail = '';
    public string $firmPhone = '';
    public string $firmCity = '';
    public string $barNumber = '';
    public string $preferredLanguage = 'ar';
    public array $practiceAreas = [];

    // Personal Account Properties
    public string $userName = '';
    public string $userEmail = '';
    public string $currentPassword = '';
    public string $newPassword = '';
    public string $newPasswordConfirmation = '';

    // AI Provider Preference (dev helpers)
    public string $aiProvider = 'gemini';

    public function mount()
    {
        $user = Auth::user();
        $this->userName = $user->name;
        $this->userEmail = $user->email;

        $tenant = $user->tenant;
        if ($tenant) {
            $this->firmName = $tenant->name ?? '';
            $this->legalName = $tenant->legal_name ?? '';
            $this->firmEmail = $tenant->email ?? '';
            $this->firmPhone = $tenant->phone ?? '';
            $this->firmCity = $tenant->city ?? '';
            $this->barNumber = $tenant->bar_number ?? '';
            $this->preferredLanguage = $tenant->preferred_language ?? 'ar';
            $this->practiceAreas = $tenant->practice_areas ?? [];
        }

        // Set initial AI provider based on session or config
        $this->aiProvider = session('custom_ai_provider', config('ai.provider', 'gemini'));
    }

    public function updateFirmSettings()
    {
        $tenant = Auth::user()->tenant;
        if (!$tenant) {
            $this->dispatch('notify', type: 'error', message: 'لم يتم العثور على مكتب مرتبطة بحسابك.');
            return;
        }

        $this->validate([
            'firmName' => 'required|string|max:255',
            'firmEmail' => 'required|email|max:255',
            'firmPhone' => 'nullable|string|max:50',
            'firmCity' => 'nullable|string|max:100',
        ]);

        $tenant->update([
            'name' => $this->firmName,
            'legal_name' => $this->legalName,
            'email' => $this->firmEmail,
            'phone' => $this->firmPhone,
            'city' => $this->firmCity,
            'bar_number' => $this->barNumber,
            'preferred_language' => $this->preferredLanguage,
            'practice_areas' => $this->practiceAreas,
        ]);

        $this->dispatch('notify', type: 'success', message: 'تم تحديث معلومات المكتب بنجاح.');
    }

    public function updateAccountSettings()
    {
        $user = Auth::user();

        $this->validate([
            'userName' => 'required|string|max:255',
            'userEmail' => 'required|email|unique:users,email,' . $user->id,
        ]);

        $user->update([
            'name' => $this->userName,
            'email' => $this->userEmail,
        ]);

        $this->dispatch('notify', type: 'success', message: 'تم تحديث بيانات الحساب الشخصي بنجاح.');
    }

    public function updatePassword()
    {
        $user = Auth::user();

        $this->validate([
            'currentPassword' => 'required|string',
            'newPassword' => 'required|string|min:8|different:currentPassword',
            'newPasswordConfirmation' => 'required|same:newPassword',
        ]);

        if (!Hash::check($this->currentPassword, $user->password)) {
            $this->addError('currentPassword', 'كلمة المرور الحالية غير صحيحة.');
            return;
        }

        $user->update([
            'password' => Hash::make($this->newPassword),
        ]);

        $this->reset(['currentPassword', 'newPassword', 'newPasswordConfirmation']);
        $this->dispatch('notify', type: 'success', message: 'تم تغيير كلمة المرور بنجاح.');
    }

    public function updateAiSettings()
    {
        // Programmatically save custom provider preference in session
        session(['custom_ai_provider' => $this->aiProvider]);

        // Write directly to .env for seamless persistent development transitions if possible!
        try {
            $envPath = base_path('.env');
            if (file_exists($envPath)) {
                $envContent = file_get_contents($envPath);
                $envContent = preg_replace(
                    '/^AI_PROVIDER=.*$/m',
                    'AI_PROVIDER=' . $this->aiProvider,
                    $envContent
                );
                file_put_contents($envPath, $envContent);
            }
        } catch (\Exception $e) {
            // Soft fail if .env is write-protected
        }

        $this->dispatch('notify', type: 'success', message: 'تم حفظ تفضيلات الذكاء الاصطناعي بنجاح (' . strtoupper($this->aiProvider) . ').');
    }

    public function render()
    {
        return view('livewire.settings-page')
            ->layout('layouts.app');
    }
}
