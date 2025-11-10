<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait CommonQueryScopes
{
    /**
     * Usage: Event::filterByDate(...)->get();
     */
    public function scopeFilterByDate(Builder $query, $from = null, $to = null)
    {
        if ($from) {
            $query->where('date', '>=', $from);
        }

        if ($to) {
            $query->where('date', '<=', $to);
        }

        return $query;
    }

    /**
     * Usage: Event::searchByTitle('concert')->get();
     */
    public function scopeSearchByTitle(Builder $query, $keyword = null)
    {
        return $keyword
            ? $query->where('title', 'like', "%$keyword%")
            : $query;
    }
}
