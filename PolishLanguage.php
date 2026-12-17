<?php
namespace MauticPlugin\GranamPolishVocativeBundle;

use MauticPlugin\GranamPolishVocativeBundle\Core\Language\Gender;
use MauticPlugin\GranamPolishVocativeBundle\Core\Language\Language;
use MauticPlugin\GranamPolishVocativeBundle\Library\Languages\Polish;

class PolishLanguage implements Language
{
    /**
     * The library knows only first names, it would change these as if they were some: Szanowna Pani to Szanowno Pani.
     * Feminine adjectives have the vocative same as the nominative.
     */
    private const ADDRESSES = [
        'pan' => 'panie',
        'pani' => 'pani',
        'dr' => 'dr',
        'mgr' => 'mgr',
        'inż' => 'inż',
        'prof' => 'prof',
        'hab' => 'hab',
        'mec' => 'mec',
        'ks' => 'ks',
        'sz' => 'sz',
        'p' => 'p',
        'szanowna' => 'szanowna',
        'droga' => 'droga',
        'kochana' => 'kochana',
        'miła' => 'miła',
        'najdroższa' => 'najdroższa',
        'wielce' => 'wielce',
        'szanowny' => 'szanowny',
        'drogi' => 'drogi',
        'kochany' => 'kochany',
        'miły' => 'miły',
        'najdroższy' => 'najdroższy',
    ];

    private const UNCHANGED_SURNAMES = '~^(?<names>.*?)
        (?<surnames>\s*(?<![\p{L}\p{M}\d_-]|[\p{L}\p{M}\d_-]{2}\.)(?:%s).*)$
    ~xisu';

    /** Kowalska and Nowicka are adjectives too, Laska and Gąska are not. */
    private const ADJECTIVAL_SURNAME = '
        (?!(?:micka|pryska|tereska|deska|gąska|klęska|kluska|laska|łaska|maska|matuska|miska|troska|trzaska|wioska)(?![\p{L}-]))
        [\p{L}-]*(?:s|c|dz)ka(?!\p{L})
    ';

    private const SHORT_ADJECTIVAL_SURNAME = '
        (?<=\s)(?:biała|bystra|cicha|czarna|dobra|głucha|gruba|łysa|mała|młoda|pokorna|ruda|stara|sucha|szara
            |wesoła|wolna|wysoka|zielona|zimna)(?!\p{L})
    ';

    /** The library would cut McDonald after Mc. */
    private const SURNAME_WITH_CAPITAL_INSIDE = '(?-i:Ma?c\p{Lu}|[\p{L}-]*\p{Ll}\p{Lu}[\p{L}-]*(?![\p{L}\d_-]))';

    /** Diminutives the library leaves out. Their list is closed, because Antonio, Ennio or Marcio do not change. */
    private const DIMINUTIVES = '~^(?:
        (?:
            (?:ben|boz|czes|dyz|fons|fran|gen|gien|grzes|guc|hen|hipc|jas|józ|kaz|krzys|les|maks|miec|mis|nufc|oc|robc
                |romc|rys|stas|stefc|szczepc|sławc|tomc|ton|wac|wic|wies|zbyn|zbys|zdzis|zen|adas|michas|\p{L}*(?:dz|un))i
            |\p{L}*(?:[iy]ch|stach)
            |(?:bartk|bolk|gniewk|jank|jaśk|józk|jóźk|jurk|kazk|kaźk|leszk|maćk|mieszk|mietk|mirk|przemk|radk|romk
                |sławk|spytk|staszk|szczepk|tomk|waldk|władk|włodk|zbyszk|ziutk)
        )o(?!\p{L})
        |\p{L}+unia(?!\p{L})
    )~xiu';

    private const NON_LATIN_LETTER = '~[^\P{L}\p{Latin}\x{02B0}-\x{02FF}]~u';

    /** An initial, and McKenna, of which the library takes only Mc. */
    private const NAME_WITHOUT_GENDER = '~^(?:\p{L}(?![\p{L}\p{M}])|Ma?c\p{Lu}|\p{L}*\p{Ll}\p{Lu}\p{L}*(?![\p{L}\d_]))~u';

    private const NOTE = '~\s*\([^()]*\)?~u';

    private const WOMAN_AND_MAN = '~^(?<woman>.*\bpani\b.*?)(?<space>\s+)
        (?<man>(?:(?:szanowny|drogi|kochany|miły|najdroższy)\s+)?pan(?:\s.*)?)$~xisu';

    private const FEMININE_DIMINUTIVE = '~^\p{L}+unia(?!\p{L})~iu';

    private const FEMININE_ADDRESS = '~\b(?:pani|szanowna|droga|kochana|miła|najdroższa)\b~iu';

    private const MASCULINE_ADDRESS = '~\b(?:panie|szanowny|drogi|kochany|miły|najdroższy)\b~iu';

    private readonly Polish $polish;

    public function __construct()
    {
        $this->polish = new Polish();
    }

    public function toVocative(string $name): string
    {
        $nameWithoutNote = $this->removeNote($name);
        if ($this->isInAnotherScript($nameWithoutNote)) {
            return $name;
        }
        if (\str_contains($nameWithoutNote, '/')) { // Pan/Pani
            return \implode('/', \array_map($this->toVocative(...), \explode('/', $nameWithoutNote)));
        }
        if (\preg_match(self::WOMAN_AND_MAN, $nameWithoutNote, $matches) === 1) {
            return $this->toVocative($matches['woman']) . $matches['space'] . $this->toVocative($matches['man']);
        }
        if (\preg_match('~^\p{L}\.\p{L}{2}~u', $nameWithoutNote) === 1) { // J.Nowak is nothing for the library
            return $nameWithoutNote;
        }
        $isMan = $this->getGender($nameWithoutNote) === Gender::Male;
        $unchangedSurname = self::ADJECTIVAL_SURNAME . '|' . self::SURNAME_WITH_CAPITAL_INSIDE
            . ($isMan ? '' : '|' . self::SHORT_ADJECTIVAL_SURNAME);
        [$address, $name] = $this->splitAddress($nameWithoutNote);
        $surnames = '';
        $nameAfterAddress = $address !== '' ? " $name" : $name;
        if (\preg_match(\sprintf(self::UNCHANGED_SURNAMES, $unchangedSurname), $nameAfterAddress, $matches) === 1) {
            ['names' => $name, 'surnames' => $surnames] = $matches;
            $surnames = (string)\preg_replace('~\d+~', '', $surnames);
        }
        $isWoman = $this->getAddressGender($address) === Gender::Female
            || \preg_match(self::FEMININE_DIMINUTIVE, $name) === 1;
        $vocative = $isWoman
            ? $this->convertFeminineWords($name)
            : $this->polish->vocative($this->convertDiminutive($name));

        return $address . \ltrim($vocative . $surnames);
    }

    public function getGender(string $name): ?Gender
    {
        $name = $this->removeNote($name);
        if ($this->isInAnotherScript($name)) {
            return null;
        }
        [$address, $name] = $this->splitAddress($name);
        $addressGender = $this->getAddressGender($address);
        if ($addressGender !== null || \preg_match(self::NAME_WITHOUT_GENDER, $name) === 1) {
            return $addressGender;
        }

        return match ($this->polish->gender($name)) {
            'm' => Gender::Male,
            'f' => Gender::Female,
            null => null,
        };
    }

    private function removeNote(string $name): string
    {
        $nameWithoutNote = \trim((string)\preg_replace(self::NOTE, '', $name));

        return \trim($nameWithoutNote !== '' ? $nameWithoutNote : $name, '() ');
    }

    /** Pani Doktor Anna Nowak, Droga Klientko: the library would take the other words for masculine. */
    private function convertFeminineWords(string $name): string
    {
        return (string)\preg_replace_callback(
            '~[\p{L}\'’]+a(?!\p{L})~iu',
            fn (array $matches): string => $this->polish->vocative($this->convertDiminutive($matches[0])),
            (string)\preg_replace('~\d+~', '', $name)
        );
    }

    private function isInAnotherScript(string $name): bool
    {
        return \preg_match(self::NON_LATIN_LETTER, $name) === 1;
    }

    private function getAddressGender(string $address): ?Gender
    {
        return match (true) {
            $address === '' => null,
            \preg_match(self::FEMININE_ADDRESS, $address) === 1 => Gender::Female,
            \preg_match(self::MASCULINE_ADDRESS, $address) === 1 => Gender::Male,
            default => null,
        };
    }

    private function convertDiminutive(string $name): string
    {
        return \preg_replace_callback(
            self::DIMINUTIVES,
            static function (array $matches): string {
                $stem = \substr($matches[0], 0, -1);

                return $stem . (\mb_strtoupper($stem) === $stem ? 'U' : 'u');
            },
            $name
        ) ?? throw new \RuntimeException('Can not convert a name: ' . \preg_last_error_msg());
    }

    /** @return array{string, string} vocative of the leading address as "Szanowny Panie ", and the rest */
    private function splitAddress(string $name): array
    {
        $address = '';
        while (\preg_match('~^(?<word>\p{L}+)(?<space>\.?\s+(?=\S)|\.?$)~u', $name, $matches) === 1) {
            $vocative = self::ADDRESSES[\mb_strtolower($matches['word'])] ?? null;
            $isFirstName = $matches['space'] === '' && $vocative === 'miła';
            if ($vocative === null || $isFirstName) {
                break;
            }
            $address .= $this->keepLetterCase($matches['word'], $vocative) . $matches['space'];
            $name = \substr($name, \strlen($matches[0]));
        }

        return [$address, $name];
    }

    private function keepLetterCase(string $word, string $vocative): string
    {
        if (\mb_strtoupper($word) === $word) {
            return \mb_strtoupper($vocative);
        }

        return \mb_substr($word, 0, 1) . \mb_substr($vocative, 1);
    }
}
