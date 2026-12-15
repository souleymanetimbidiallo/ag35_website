<?php

namespace App\Service;

use App\Entity\Evenement;

// Liens « Ajouter à mon agenda » : fichier .ics (Apple, Outlook…) et Google Agenda.
// Les dates sont saisies en heure de Paris dans l'admin, sans fuseau : on les interprète comme telles.
class AgendaEvenement
{
    private const FUSEAU = 'Europe/Paris';

    public static function ics(Evenement $evenement, string $url): string
    {
        [$debut, $fin] = self::bornes($evenement);
        $utc = new \DateTimeZone('UTC');

        $lignes = [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//AG35//Evenements//FR',
            'CALSCALE:GREGORIAN',
            'BEGIN:VEVENT',
            'UID:evenement-' . $evenement->getId() . '@ag35',
            'DTSTAMP:' . (new \DateTimeImmutable('now', $utc))->format('Ymd\THis\Z'),
            'DTSTART:' . $debut->setTimezone($utc)->format('Ymd\THis\Z'),
            'DTEND:' . $fin->setTimezone($utc)->format('Ymd\THis\Z'),
            'SUMMARY:' . self::echapper((string) $evenement->getTitre()),
            'DESCRIPTION:' . self::echapper(trim($evenement->getCommentaire() . "\n\n" . $url)),
            'LOCATION:' . self::echapper((string) $evenement->getAdresse()),
            'URL:' . $url,
            'END:VEVENT',
            'END:VCALENDAR',
        ];

        // RFC 5545 : fins de ligne CRLF
        return implode("\r\n", $lignes) . "\r\n";
    }

    public static function lienGoogle(Evenement $evenement, string $url): string
    {
        [$debut, $fin] = self::bornes($evenement);

        return 'https://calendar.google.com/calendar/render?' . http_build_query([
            'action' => 'TEMPLATE',
            'text' => $evenement->getTitre(),
            'dates' => $debut->format('Ymd\THis') . '/' . $fin->format('Ymd\THis'),
            'ctz' => self::FUSEAU,
            'details' => trim($evenement->getCommentaire() . "\n\n" . $url),
            'location' => $evenement->getAdresse(),
        ]);
    }

    /** @return array{\DateTimeImmutable, \DateTimeImmutable} */
    private static function bornes(Evenement $evenement): array
    {
        $paris = new \DateTimeZone(self::FUSEAU);
        $debut = new \DateTimeImmutable($evenement->getDateDebut()->format('Y-m-d H:i:s'), $paris);
        $fin = $evenement->getDateFin() && $evenement->getDateFin() > $evenement->getDateDebut()
            ? new \DateTimeImmutable($evenement->getDateFin()->format('Y-m-d H:i:s'), $paris)
            : $debut->modify('+2 hours');

        return [$debut, $fin];
    }

    // RFC 5545 : échapper \ ; , et les retours à la ligne
    public static function echapper(string $texte): string
    {
        return str_replace(["\\", ';', ',', "\r\n", "\n"], ["\\\\", '\;', '\,', '\n', '\n'], $texte);
    }
}
