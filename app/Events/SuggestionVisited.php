<?php

namespace App\Events;

use App\Models\Suggestion;
use App\Models\User;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SuggestionVisited
{
    use Dispatchable, SerializesModels;

    public $suggestion;
    public $user;

    public function __construct(User $user, Suggestion $suggestion)
    {
        $this->user = $user;
        $this->suggestion = $suggestion;
    }
}
