<?php

namespace App\Livewire;

use App\Models\NewsLetter as NewsLetterModel;
use Livewire\Attributes\Rule;
use Livewire\Component;

class NewsLetter extends Component
{
    #[Rule('required|string|email|unique:news_letters,email')]
    public $email = '';


    function store()
    {
        $this->validate();
        $newsLetter = NewsLetterModel::create([
            'email' => $this->email
        ]);

        if ($newsLetter) {
            $this->reset(['email']);
            session()->flash('success', 'Congrats! You are signed up for our newsletter. Stay tuned for news and offers.');
        }
    }

    public function render()
    {
        return view('livewire.news-letter');
    }
}
