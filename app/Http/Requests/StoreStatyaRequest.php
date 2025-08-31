<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStatyaRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'rubrika_id' => 'required|exists:rubrika,id',
            'nazvanie' => 'required|string|max:255|unique:statya,nazvanie,NULL,id,rubrika_id,' . $this->rubrika_id,
            'text' => 'required|string',
            'image' => 'required|string'
        ];
    }
}
