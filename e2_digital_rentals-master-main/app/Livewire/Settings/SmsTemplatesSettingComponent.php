<?php

namespace App\Livewire\Settings;

use App\Models\NotificationTemplate;
use Illuminate\Contracts\View\Factory;
use Illuminate\Foundation\Application;
use Illuminate\View\View;
use Livewire\Attributes\Computed;
use Livewire\Component;

class SmsTemplatesSettingComponent extends Component
{
    public $templates;
    public $selectedTemplate;
    public $content;
    public $type;
    public $placeholders;

    public $rules = [
        'content' => 'required',
    ];

    public function render(): Application|Factory|\Illuminate\Contracts\View\View|View
    {
        return view('livewire.settings.sms-templates-setting-component');
    }

    #[Computed]
    public function notificationTemplates()
    {
        return NotificationTemplate::get();

    }

    public function editTemplate($id): void
    {
        $this->selectedTemplate = NotificationTemplate::findOrFail($id);
        $this->content = $this->selectedTemplate->content;
        $this->type = $this->selectedTemplate->type;
        $this->placeholders = $this->selectedTemplate->placeholders;

    }

    public function saveTemplate(): void
    {
        $this->validate();

        $this->selectedTemplate->content = $this->content;
        $this->selectedTemplate->save();

        session()->flash('success', 'Template updated successfully.');

    }
}
