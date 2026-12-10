<?php

namespace App\Http\Requests;

use App\Models\Customer;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreQuoteRequest extends FormRequest
{
    public const STATUSES = ['openstaand', 'verzonden'];

    public function authorize(): bool
    {
        return true;
    }

    /**
     * Rules for the fields that drive the price calculation, shared with the live preview.
     *
     * @return array<string, array<mixed>>
     */
    public static function pricingRules(): array
    {
        return [
            'machine_product_id' => ['required', 'integer', Rule::exists('products', 'id')->where('category', 'machine')],
            'machine_quantity' => ['required', 'integer', 'min:1', 'max:1000'],
            'beans_product_id' => ['required', 'integer', Rule::exists('products', 'id')->where('category', 'koffiebonen')],
            'beans_kilograms' => ['required', 'integer', 'min:1', 'max:100000'],
            'grind_type' => ['required', Rule::in(array_keys(config('offerte.grind_types')))],
            'payment_interval' => ['required', Rule::in(array_keys(config('offerte.payment_intervals')))],
        ];
    }

    /**
     * @return array<string, array<mixed>>
     */
    public function rules(): array
    {
        return [
            'customer_id' => ['required', 'integer', 'exists:customers,id'],
            ...self::pricingRules(),
            'intake_notes' => ['nullable', 'string', 'max:10000'],
            'status' => ['required', Rule::in(self::STATUSES)],
        ];
    }

    /**
     * @return array<int, Closure(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->has('customer_id')) {
                    return;
                }

                $email = Customer::query()->whereKey($this->integer('customer_id'))->value('email');

                if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $validator->errors()->add('customer_id', 'Deze klant heeft geen geldig e-mailadres. Pas eerst de klantgegevens aan.');
                }
            },
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'customer_id.required' => 'Kies een klant.',
            'customer_id.exists' => 'Kies een bestaande klant.',
            'machine_product_id.required' => 'Kies een machinetype.',
            'machine_product_id.exists' => 'Kies een geldig machinetype.',
            'machine_quantity.required' => 'Vul het aantal machines in.',
            'machine_quantity.min' => 'Het aantal machines moet minimaal 1 zijn.',
            'beans_product_id.required' => 'Kies een koffiebonensoort.',
            'beans_product_id.exists' => 'Kies een geldige koffiebonensoort.',
            'beans_kilograms.required' => 'Vul het aantal kilo koffiebonen in.',
            'beans_kilograms.min' => 'Het aantal kilo koffiebonen moet minimaal 1 zijn.',
            'grind_type.required' => 'Kies een maling.',
            'grind_type.in' => 'Kies een geldige maling.',
            'payment_interval.required' => 'Kies een betaaltermijn.',
            'payment_interval.in' => 'Kies een geldige betaaltermijn.',
            'status.in' => 'Kies een geldige status.',
        ];
    }
}
