<?php

namespace App\Tests\Service;

use App\Entity\Evenement;
use App\Service\AgendaEvenement;
use PHPUnit\Framework\TestCase;

class AgendaEvenementTest extends TestCase
{
    private function evenement(): Evenement
    {
        return (new Evenement())
            ->setTitre('Soirée, culture; et danse')
            ->setCommentaire("Ligne 1\nLigne 2")
            ->setAdresse('40 boulevard Jeanne-d\'Arc, 35000 Rennes')
            ->setDateDebut(new \DateTime('2027-07-14 18:30:00'))
            ->setDateFin(new \DateTime('2027-07-14 22:00:00'));
    }

    public function testIcsConvertitL_heureDeParisEnUtcEtEchappeLeTexte(): void
    {
        $ics = AgendaEvenement::ics($this->evenement(), 'https://exemple.test/evenement/1');

        // Juillet = heure d'été (UTC+2)
        $this->assertStringContainsString("DTSTART:20270714T163000Z\r\n", $ics);
        $this->assertStringContainsString("DTEND:20270714T200000Z\r\n", $ics);
        $this->assertStringContainsString('SUMMARY:Soirée\, culture\; et danse', $ics);
        $this->assertStringContainsString('DESCRIPTION:Ligne 1\nLigne 2\n\nhttps://exemple.test/evenement/1', $ics);
        $this->assertStringEndsWith("END:VCALENDAR\r\n", $ics);
    }

    public function testFinAbsenteOuAnterieureDonneDeuxHeures(): void
    {
        $evenement = $this->evenement()->setDateFin(new \DateTime('2027-07-14 18:30:00'));

        $this->assertStringContainsString("DTEND:20270714T183000Z", AgendaEvenement::ics($evenement, 'u'));
    }

    public function testLienGoogleEnHeureLocaleAvecFuseau(): void
    {
        $lien = AgendaEvenement::lienGoogle($this->evenement(), 'u');

        $this->assertStringContainsString('dates=20270714T183000%2F20270714T220000', $lien);
        $this->assertStringContainsString('ctz=Europe%2FParis', $lien);
    }
}
