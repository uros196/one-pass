<?php

declare(strict_types=1);

namespace App\Models;

use App\Casts\BasicEncryption;
use App\Casts\ChallengeEncryption;
use App\Configs\ExpirableData\BankCardProvider;
use App\Contracts\Models\HasSensitiveData;
use App\Contracts\SensitiveData\ExpirableDataContract;
use App\Contracts\SensitiveData\ExpirableNotificationContract;
use App\DataRegistrars\BankCardDataRegistrar;
use App\Enums\BankCardTypes;
use App\Http\Requests\SensitiveData\BankCardDataRequest;
use App\Http\Resources\BankCardData\BankCardDataListResource;
use App\Http\Resources\BankCardData\BankCardDataResource;
use App\Models\Concerns\HasMorphedUser;
use App\Observers\ExpirableDataObserver;
use DateTime;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * @property DateTime|null $expire_date
 */
#[ObservedBy(ExpirableDataObserver::class)]
class BankCardData extends Model implements HasSensitiveData, ExpirableDataContract
{
    use HasUuids, HasMorphedUser;

    /**
     * The table associated with the model.
     *
     * @var string|null
     */
    protected $table = 'bank_cards_data';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'number',
        'number_length',
        'identifier',
        'expire_date',
        'cvc',
        'pin',
        'holder_name',
        'type',
        'note',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'number'        => ChallengeEncryption::class,
            'cvc'           => ChallengeEncryption::class,
            'pin'           => ChallengeEncryption::class,
            'note'          => ChallengeEncryption::class,
            'expire_date'   => BasicEncryption::after('date:m/y'),
            'holder_name'   => BasicEncryption::class,
            'type'          => BankCardTypes::class,
        ];
    }

    /**
     * Get the masked card number.
     */
    protected function cardHiddenNumber(): Attribute
    {
        return Attribute::get(function () {
            $identifier_length = strlen((string)$this->identifier);
            $hidden = str_repeat('•', ($this->number_length - $identifier_length));

            // Use the card type's format when one is available.
            return $this->type->config()?->format("{$hidden}{$this->identifier}")
                // Fall back to the default format when the card type is unknown.
                ?? "•••• •••• •••• $this->identifier";
        });
    }

    /**
     * Get the card's expiration date for owner notifications.
     */
    public function dataExpiresAt(): DateTime|string|null
    {
        // The stored date contains only the expiration month and year, so use the month's last day.
        return $this->expire_date?->endOfMonth();
    }

    /**
     * Provide unencrypted card data for expiration notifications.
     */
    public function expireNotificationDataProvider(): ExpirableNotificationContract
    {
        return new BankCardProvider($this);
    }

    /**
     * Define the resource class or a class for each operation.
     *
     * Available array keys: index, show, edit.
     * If using an array, include every key.
     */
    public function dataResource(): string|array
    {
        return [
            'index' => BankCardDataListResource::class,
            'show' => '',
            'edit' => BankCardDataResource::class,
        ];
    }

    /**
     * Define the form request class or a class for each operation.
     *
     * Available array keys: store and update.
     * If using an array, include every key.
     */
    public function dataFormRequest(): string|array
    {
        return BankCardDataRequest::class;
    }

    /**
     * Define the data registrar.
     */
    public function dataRegistrar(): string
    {
        return BankCardDataRegistrar::class;
    }

}
