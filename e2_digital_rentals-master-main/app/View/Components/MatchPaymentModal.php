<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class MatchPaymentModal extends Component
{
    public $id;
    public $labelId;
    public $title;
    public $contentId;
    public $btnId;
    public $buttonText;

    /**
     * Create a new component instance.
     */
    public function __construct(
        $id = 'matchPaymentModal',
        $labelId = 'matchPaymentModalLabel',
        $title = 'Match Payment to Invoices',
        $contentId = 'modalPaymentContent',
        $btnId = 'matchPaymentBtn',
        $buttonText = 'Match Payment'
    ) {
        $this->id = $id;
        $this->labelId = $labelId;
        $this->title = $title;
        $this->contentId = $contentId;
        $this->btnId = $btnId;
        $this->buttonText = $buttonText;
    }


    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.match-payment-modal');
    }
}
