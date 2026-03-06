<?php

namespace App\Livewire\Settings;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithFileUploads;

class GlobalSettingsComponent extends Component
{
    use LivewireAlert,WithFileUploads;

    public $app_name, $currency_name, $currency_symbol;

    public $backup_email;

    public $previous, $value;

    // New properties for logo uploads
    public $logo_light;
    public $logo_dark;
    public $logo_light_2x;
    public $logo_dark_2x;


    // Add these properties for temporary preview
    public $logo_light_preview;
    public $logo_dark_preview;
    public $logo_light_2x_preview;
    public $logo_dark_2x_preview;

    public function mount(): void
    {
        //get the settings from the database
        $this->app_name = setting('app_name');
        $this->currency_name = setting('currency_name');
        $this->currency_symbol = setting('currency_symbol');

        $this->previous = URL::current();
    }

    public function updatedLogoLight(): void
    {
        $this->validate([
            'logo_light' => 'image|max:1024', // 1MB Max
        ]);

        $this->handleLogoUpload($this->logo_light, 'logo.png');

        $this->logo_light_preview = $this->logo_light->temporaryUrl();
    }

    public function updatedLogoDark(): void
    {
        $this->validate([
            'logo_dark' => 'image|max:1024',
        ]);

        $this->handleLogoUpload($this->logo_dark, 'logo-dark.png');

        $this->logo_dark_preview = $this->logo_dark->temporaryUrl();
    }

    public function updatedLogoLight2x(): void
    {
        $this->validate([
            'logo_light_2x' => 'image|max:1024',
        ]);

        $this->handleLogoUpload($this->logo_light_2x, 'logo2x.png');

        $this->logo_light_2x_preview = $this->logo_light_2x->temporaryUrl();
    }

    public function updatedLogoDark2x(): void
    {
        $this->validate([
            'logo_dark_2x' => 'image|max:1024',
        ]);

        $this->handleLogoUpload(file:$this->logo_dark_2x, filename:'logo-dark2x.png');

        $this->logo_dark_2x_preview = $this->logo_dark_2x->temporaryUrl();
    }

    private function handleLogoUpload($file, $filename): void
    {
        try {
            if (!$file) {
                return;
            }

            // Define the storage path
            $path = 'assets/images/';

            // Remove existing file if it exists
            if (Storage::disk('logo_uploads')->exists($path . $filename)) {
                Storage::disk('logo_uploads')->delete($path . $filename);
            }

            Artisan::call('cache:clear');

            // Store the new file
            $storedPath = $file->storeAs(
                $path,
                $filename,
                'logo_uploads'
            );

//            clearstatcache(true, $storedPath);
            clearstatcache(true, public_path($path . $filename));

            \Cache::forever('logo_version', time());

            $this->alert('success', __('Logo updated successfully.'));
        } catch (\Exception $e) {
            \Log::error('Logo upload error: ' . $e->getMessage());
            $this->alert('error', 'Upload failed: ' . $e->getMessage());
        }
    }

//    private function handleLogoUpload($file, $filename): void
//    {
//        if ($file) {
//            // Define the path where images are stored
//            $path = public_path('assets/images/');
//
//            // Remove old file if it exists
//            if (file_exists($path . $filename)) {
//                unlink($path . $filename);
//            }
//
//            $file->storeAs('assets/images', $filename, 'logo_uploads');
//
//            $this->alert('success', __('Logo updated successfully.'));
//        }
//    }


    public function render(): \Illuminate\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\View\View
    {
        return view('livewire.settings.global-settings-component');
    }

    public function submit()
    {
        //save the settings to the database
        setting(['currency_name' => $this->currency_name]);
        setting(['currency_symbol' => $this->currency_symbol]);
        setting(['app_name' => $this->app_name]);
        //backup email
        setting()->save();

        //update the app name
        config(['app.name' => $this->app_name]);

        //flash a message
        session()->flash('message', __('Settings saved successfully.'));
        $this->alert('success', __('Settings saved successfully.'));

        return redirect()->to($this->previous);

    }
}
