<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;

class ResolutionTypeIndexRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'from' => 'date',
            'to'   => 'date|after:from',
        ];
    }

    public function fromDate(): Carbon
    {
        //If the date's blank then default to 30 days ago
        return $this->from ? Carbon::parse($this->from) : now()->subDays(30);
    }

    public function toDate(): Carbon
    {
        //If the date's blank default to now.
        return $this->to ? Carbon::parse($this->to) : now();
    }
}
