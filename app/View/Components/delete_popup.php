<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class delete_popup extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(
        public string $formID,
        public string $buttonID,
        public string $subject,
        public bool $isSpecificSubject
    ) {
        if ($isSpecificSubject) {
            $subject = '\'$subject\'';
        }
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.delete_popup');
    }
}
