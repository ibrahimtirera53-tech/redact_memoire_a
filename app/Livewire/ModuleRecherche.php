<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Models\SavedSearch;

class ModuleRecherche extends Component
{
    public $query = '';
    public $searchHistory = [];
    public $suggestions = [];

    public function mount()
    {
        $this->searchHistory = SavedSearch::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->pluck('term')
            ->unique()
            ->take(10)
            ->toArray();
    }

    public function updatedQuery()
    {
        $this->suggestions = SavedSearch::where('term', 'like', '%' . $this->query . '%')
            ->distinct()
            ->limit(5)
            ->pluck('term')
            ->toArray();
    }

    public function search()
    {
        if (!empty($this->query)) {
            SavedSearch::create([
                'user_id' => Auth::id(),
                'term' => $this->query,
            ]);

            $this->searchHistory = SavedSearch::where('user_id', Auth::id())
                ->orderBy('created_at', 'desc')
                ->pluck('term')
                ->unique()
                ->take(10)
                ->toArray();
        }
    }

    public function deleteSearch($term)
    {
        SavedSearch::where('user_id', Auth::id())->where('term', $term)->delete();
        $this->mount();
    }

    public function selectSuggestion($suggestion)
    {
        $this->query = $suggestion;
    }

    public function render()
    {
        return view('livewire.module-recherche');
    }
}

