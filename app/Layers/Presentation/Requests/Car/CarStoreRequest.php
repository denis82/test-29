<?php

namespace App\Layers\Presentation\Requests\Car;

use Illuminate\Foundation\Http\FormRequest;
use App\Layers\Presentation\View\Car\CarView;

class CarStoreRequest extends FormRequest
{
    public function authorize()
	{
		return true;
	}
    public function rules(): array
    {
        return [
            CarView::CAR_BRAND   => 'required|exists:brands,id',
            CarView::CAR_MODEL   => 'required|exists:models,id,brand_id,' . $this->brand_id,
            CarView::CAR_YEAR    => 'nullable|integer',
            CarView::CAR_MILEAGE => 'nullable|integer',
            CarView::CAR_COLOR   => 'nullable|string',
        ];
    }
    protected function prepareForValidation(): void
    {
        $this->merge([
            CarView::CAR_YEAR    => $this->input(CarView::CAR_YEAR) ?: 0,
            CarView::CAR_MILEAGE => $this->input(CarView::CAR_MILEAGE) ?: 0,
            CarView::CAR_COLOR   => $this->input(CarView::CAR_COLOR) ?: '',
        ]);
    }
}
