<?php

namespace App\Services;

class CoverLetterParser
{
    private const EMAIL = '/[\p{L}0-9._%+\-]+@[\p{L}0-9.\-]+\.\p{L}{2,}/u';

    private const PHONE = '/(?<![\d\p{L}])(?:\+\d{2}|0)[\d ()\/\-]{6,}\d/u';

    /**
     * $ownText ist der Lebenslauf: Was dort steht, gehört nicht zur Ansprechperson.
     *
     * @return array{jobTitle: string, contactName: string, contactEmail: string, contactPhone: string}
     */
    public function parse(string $letter, string $ownText = '', string $ownEmail = ''): array
    {
        $jobTitle = '';
        if (preg_match('/^\s*(?:Initiativ)?bewerbung\s+(?:als|für die (?:Stelle|Position) als|um die (?:Stelle|Position) als)\s+(.+)$/imu', $letter, $hit)) {
            $jobTitle = trim($hit[1]);
        }

        $contactName = '';
        if (preg_match('/Sehr geehrter?\s+(?:Frau|Herr)\s+((?:(?:Mag|Dr|DI|Ing|MSc|BSc)\.?(?:\s*\(FH\))?\s+)*[\p{Lu}][\p{L}\'\-]+(?:[ \t]+[\p{Lu}][\p{L}\'\-]+)?)/u', $letter, $hit)) {
            $contactName = trim($hit[1]);
        }

        preg_match_all(self::EMAIL, $letter, $emails);
        preg_match_all(self::EMAIL, $ownText, $ownEmails);
        $own = array_map('mb_strtolower', [...$ownEmails[0], $ownEmail]);
        $foreign = array_filter($emails[0], fn (string $mail) => ! in_array(mb_strtolower($mail), $own, true));

        // Telefonnummern nur, wenn der Lebenslauf zum Vergleich vorliegt
        $phone = '';
        if ($ownText !== '') {
            $digits = fn (string $number) => substr((string) preg_replace('/\D/', '', $number), -7);
            preg_match_all(self::PHONE, $letter, $phones);
            preg_match_all(self::PHONE, $ownText, $ownPhones);
            $ownDigits = array_map($digits, $ownPhones[0]);

            foreach ($phones[0] as $candidate) {
                if (! in_array($digits($candidate), $ownDigits, true)) {
                    $phone = trim($candidate);
                    break;
                }
            }
        }

        return [
            'jobTitle' => mb_substr($jobTitle, 0, 255),
            'contactName' => $contactName,
            'contactEmail' => (string) (array_values($foreign)[0] ?? ''),
            'contactPhone' => $phone,
        ];
    }
}
