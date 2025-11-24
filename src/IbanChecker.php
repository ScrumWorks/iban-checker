<?php

namespace Scrumworks\IbanChecker;

class IbanChecker
{
    /**
     * @see https://www.europeanpaymentscouncil.eu/document-library/other/epc-list-sepa-scheme-countries
     * @var string[]
     */
    private const array SEPA_COUNTRY_CODES = [
        'AL', // Albania (AL)
        'AD', // Andorra (AD)
        'AT', // Austria (AT)
        'BE', // Belgium (BE)
        'BG', // Bulgaria (BG)
        'CH', // Switzerland (CH)
        'CY', // Cyprus (CY)
        'CZ', // Czech Republic (CZ)
        'DE', // Germany (DE)
        'DK', // Denmark (DK)
        'EE', // Estonia (EE)
        'ES', // Spain (ES), Canary Islands (ES)
        'FI', // Finland (FI), Åland Islands (FI)
        'FR', // France (FR), French Guiana (GF), Guadeloupe (GP), Martinique (MQ), Mayotte (YT), Réunion (RE), Saint Barthélemy (BL), Saint Martin (French part) (MF), Saint Pierre and Miquelon (PM)
        'GI', // Gibraltar (GI)
        'GR', // Greece (GR)
        'HR', // Croatia (HR)
        'HU', // Hungary (HU)
        'IE', // Ireland (IE)
        'IS', // Iceland (IS)
        'IT', // Italy (IT)
        'LI', // Liechtenstein (LI)
        'LT', // Lithuania (LT)
        'LU', // Luxembourg (LU)
        'LV', // Latvia (LV)
        'MD', // Moldova (MD)
        'MC', // Monaco (MC)
        'ME', // Montenegro (ME)
        'MK', // North Macedonia (MK)
        'NL', // Netherlands (NL)
        'NO', // Norway (NO)
        'MT', // Malta (MT)
        'PL', // Poland (PL)
        'PT', // Portugal (PT), Madeira (PT), // Azores (PT)
        'RO', // Romania (RO)
        'SE', // Sweden (SE)
        'SI', // Slovenia (SI)
        'SK', // Slovakia (SK)
        'SM', // San Marino (SM)
        'VA', // Vatican City State (VA)

        // Problems with FIO
        // 'RS', // Serbia (RS)
        // 'GB', // United Kingdom (GB), Guernsey (GG), Isle of Man (IM), Jersey (JE)
    ];

    public function isSepa(string $iban): bool
    {
        return \in_array(\strtoupper(\substr($iban, 0, 2)), self::SEPA_COUNTRY_CODES, true);
    }

    /**
     * @return string[]
     */
    public function getSepaCountryCodes(): array
    {
        return self::SEPA_COUNTRY_CODES;
    }
}
