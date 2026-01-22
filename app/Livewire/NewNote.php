<?php

namespace App\Livewire;

use App\Models\Note;
use Livewire\Component;

use function Symfony\Component\Clock\now;

class NewNote extends Component
{
    public function render()
    {
        return view('livewire.new-note', [
            // latest() puts the newest items at the top
            'data' => Note::latest('updated_at')->get()
        ]);
    }
}
