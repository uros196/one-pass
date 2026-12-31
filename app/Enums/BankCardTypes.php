<?php

declare(strict_types=1);

namespace App\Enums;

use Jlorente\CreditCards\CreditCardTypeConfig;
use Jlorente\Laravel\CreditCards\Facades\CreditCardValidator;

enum BankCardTypes: string
{
    case NONE = 'none';
    case VISA = 'visa';
    case MASTERCARD = 'mastercard';
    case AMERICAN_EXPRESS = 'american-express';
    case DINERS_CLUB = 'diners-club';
    case DISCOVER = 'discover';
    case JCB = 'jcb';
    case UNIONPAY = 'unionpay';
    case MAESTRO = 'maestro';
    case ELO = 'elo';
    case MIR = 'mir';
    case HIPER = 'hiper';
    case HIPERCARD = 'hipercard';
    case TROY = 'troy';
    case CABAL = 'cabal';

    /**
     * Get the display name for this card type.
     */
    public function niceName(): ?string
    {
        return $this->config()?->getNiceType();
    }

    /**
     * Get the configuration for this card type.
     */
    public function config(): ?CreditCardTypeConfig
    {
        return CreditCardValidator::getTypeInfo($this->value);
    }
}
