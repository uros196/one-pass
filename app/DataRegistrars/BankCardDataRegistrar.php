<?php

declare(strict_types=1);

namespace App\DataRegistrars;

use App\Contracts\SensitiveData\Resolvers\DataRegistrar;
use App\Enums\BankCardTypes;
use App\Models\BankCardData;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Jlorente\Laravel\CreditCards\Facades\CreditCardValidator;

class BankCardDataRegistrar implements DataRegistrar
{
    /**
     * Store bank card data in the database.
     */
    public function store(FormRequest $request): Model
    {
        $bankCard = BankCardData::create([
            ...$request->validated(),
            'type'          => $this->getCardType($request),
            'number_length' => $this->getCardNumberLength($request),
            'identifier'    => $this->getIdentifier($request),
        ]);
        auth()->user()->bankCardData()->attach($bankCard);

        return $bankCard;
    }

    /**
     * Update existing bank card data.
     */
    public function update(FormRequest $request, Model $model): void
    {
        $model->update([
            ...$request->validated(),
            'type'          => $this->getCardType($request),
            'number_length' => $this->getCardNumberLength($request),
            'identifier'    => $this->getIdentifier($request),
        ]);
    }

    /**
     * Get the user's bank card data.
     */
    public function list(): Collection|LengthAwarePaginator
    {
        return auth()->user()->bankCardData
            // Load the relation that handles expiration dates.
            ->load('dataConnection.dataExpirationDate');
    }

    /**
     * Get the card type based on the card number.
     */
    protected function getCardType(FormRequest $request): BankCardTypes
    {
        $type = CreditCardValidator::getType($request->validated('number'));

        return BankCardTypes::tryFrom($type?->getType() ?? BankCardTypes::NONE->value);
    }

    /**
     * Get the card number length for displaying the masked number.
     */
    protected function getCardNumberLength(FormRequest $request): int
    {
        return strlen((string)$request->validated('number'));
    }

    /**
     * Get the card identifier (last four digits).
     */
    protected function getIdentifier(FormRequest $request): string
    {
        return substr($request->input('number'), -4);
    }
}
