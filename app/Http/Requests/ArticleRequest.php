<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ArticleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            //
            'title'=>'required | min:5',
            'subtitle'=>'required',
            'body'=>'required',
        ];
    }
    
    public function messages() {
    
        return [
            'title.required'=>'Il titolo dell\' articolo è obbligatorio',
            'title.min'=>'Il sottotitolo dell\' articolo deve essere almento lungo 5 caratteri',
            'subtitle.required'=>'Il titolo dell\' articolo è obbligatorio',
            'body.required'=>'L\' articolo è obbligatorio',
        ];
    }
}
