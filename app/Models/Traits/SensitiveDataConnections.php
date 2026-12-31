<?php

declare(strict_types=1);

namespace App\Models\Traits;

use App\Models\BankCardData;
use App\Models\DriverLicenseDocument;
use App\Models\IdCardDocument;
use App\Models\LoginData;
use App\Models\NoteData;
use App\Models\PassportDocument;
use App\Models\SensitiveDataConnection;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

trait SensitiveDataConnections
{
    /**
     * Get the user's related login data.
     */
    public function loginData(): MorphToMany
    {
        return $this->morphedByMany(LoginData::class, 'connectable', 'sensitive_data_connections')
            ->using(SensitiveDataConnection::class);
    }

    /**
     * Get the user's related note data.
     */
    public function noteData(): MorphToMany
    {
        return $this->morphedByMany(NoteData::class, 'connectable', 'sensitive_data_connections')
            ->using(SensitiveDataConnection::class);
    }

    /**
     * Get the user's related bank card data.
     */
    public function bankCardData(): MorphToMany
    {
        return $this->morphedByMany(BankCardData::class, 'connectable', 'sensitive_data_connections')
            ->using(SensitiveDataConnection::class);
    }

    /**
     * Get the user's related ID card data.
     */
    public function idCardData(): MorphToMany
    {
        return $this->morphedByMany(IdCardDocument::class, 'connectable', 'sensitive_data_connections')
            ->using(SensitiveDataConnection::class);
    }

    /**
     * Get the user's related passport data.
     */
    public function passportData(): MorphToMany
    {
        return $this->morphedByMany(PassportDocument::class, 'connectable', 'sensitive_data_connections')
            ->using(SensitiveDataConnection::class);
    }

    /**
     * Get the user's related driver license data.
     */
    public function driverLicenseData(): MorphToMany
    {
        return $this->morphedByMany(DriverLicenseDocument::class, 'connectable', 'sensitive_data_connections')
            ->using(SensitiveDataConnection::class);
    }
}
