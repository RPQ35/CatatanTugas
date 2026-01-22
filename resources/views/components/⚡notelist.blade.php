<?php
namespace App\Livewire;

use App\Models\Note;
use Livewire\Component;

class notelist extends Component
{
    /**
     * The render method runs on the initial load 
     * AND every time wire:poll triggers.
     */
    public function render()
    {
        return view('livewire.notelist', [
            'notes' => Note::latest('updated_at')->get(),
        ]);
    }
}
?>
