<?php

namespace Tests\Unit;

use App\Models\Service;
use Tests\TestCase;

class ServicePreisTest extends TestCase
{
    /*
     * NID-84: Der Betrieb von Apps und Software hat einen Monatspreis mit
     * „ab“ und steckt in keinem Abo. In der monatlichen Ansicht darf er
     * deshalb nicht wie Hosting als „im Abo enthalten“ erscheinen.
     */
    public function test_betrieb_ab_monatspreis_steht_in_beiden_ansichten_mit_betrag(): void
    {
        $betrieb = new Service(['price' => 89, 'unit' => 'eur-ab-pro-monat']);

        $this->assertSame('ab 89 € / Monat', $betrieb->priceLabel());
        $this->assertSame('ab 89 € / Monat', $betrieb->aboAnsicht());
    }

    public function test_hosting_bleibt_im_abo_enthalten(): void
    {
        $hosting = new Service(['price' => 29, 'unit' => 'eur-pro-monat']);

        $this->assertSame('im Abo enthalten', $hosting->aboAnsicht());
    }
}
