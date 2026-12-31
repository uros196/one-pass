<?php

declare(strict_types=1);

namespace App\Models\Concerns;

use App\Casts\BasicEncryption;
use App\Casts\ChallengeEncryption;
use App\Configs\ExpirableData\DocumentProvider;
use App\Contracts\SensitiveData\ExpirableNotificationContract;
use App\DataRegistrars\DocumentDataRegistrar;
use App\Enums\DocumentTypes;
use App\Http\Requests\SensitiveData\DocumentDataRequest;
use App\Http\Resources\DocumentData\DocumentDataListResource;
use App\Http\Resources\DocumentData\DocumentDataResource;
use DateTime;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

/**
 * @property string $id
 * @property DocumentTypes $type
 * @property string $name
 * @property string $number
 * @property string $place_of_issue
 * @property DateTime $created_at
 * @property DateTime $updated_at
 */
trait HasDocumentData
{
    use HasUuids, HasMorphedUser;

    /**
     * Define a global scope that filters by the document type represented by the model.
     */
    protected static function bootHasDocumentData(): void
    {
        static::addGlobalScope(function (Builder $builder) {
            $builder->where('type', self::documentType());
        });
    }

    /**
     * Initialize model properties when a new instance is created.
     */
    protected function initializeHasDocumentData(): void
    {
        // Set the table associated with the model.
        $this->table = 'documents_data';

        // Set the attributes that are mass assignable.
        $this->fillable = [
            'type',
            'name',
            'number',
            'issue_date',
            'expire_date',
            'place_of_issue',
        ];
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => DocumentTypes::class,
            'number' => ChallengeEncryption::class,
            'issue_date' => BasicEncryption::after('date:d/m/Y'),
            'expire_date' => BasicEncryption::after('date:d/m/Y'),
            'place_of_issue' => BasicEncryption::class
        ];
    }

    /**
     * Return the expiration date used to notify the owner when a document is due to expire.
     */
    public function dataExpiresAt(): DateTime|string|null
    {
        return $this->expire_date;
    }

    /**
     * Define the data provider for expiration notifications.
     * The data must be visible (unencrypted).
     * @throws \Exception
     */
    public function expireNotificationDataProvider(): ExpirableNotificationContract
    {
        return new DocumentProvider($this);
    }

    /**
     * Define the resource class or a resource for each operation.
     *
     * Available array keys: index, show, edit.
     * If you use an array, all keys must be present.
     */
    public function dataResource(): string|array
    {
        return [
            'index' => DocumentDataListResource::class,
            'show' => '',
            'edit' => DocumentDataResource::class,
        ];
    }

    /**
     * Define the form request class or a request for each operation.
     *
     * Available array keys: store and update.
     * If you use an array, all keys must be present.
     */
    public function dataFormRequest(): string|array
    {
        return DocumentDataRequest::class;
    }

    /**
     * Define the data registrar.
     */
    public function dataRegistrar(): string
    {
        return DocumentDataRegistrar::class;
    }
}
