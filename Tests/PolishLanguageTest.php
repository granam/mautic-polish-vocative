<?php
namespace MauticPlugin\GranamPolishVocativeBundle\Tests;

use MauticPlugin\GranamPolishVocativeBundle\Core\Language\Gender;
use MauticPlugin\GranamPolishVocativeBundle\PolishLanguage;
use PHPUnit\Framework\TestCase;

class PolishLanguageTest extends TestCase
{
    /**
     * @test
     * @dataProvider provideVocatives
     */
    public function Name_is_converted_to_vocative(string $name, string $vocative): void
    {
        self::assertSame($vocative, (new PolishLanguage())->toVocative($name));
    }

    /** @return array<array{string, string}> checked against the dictionary SGJP, except the texts with more words */
    public static function provideVocatives(): array
    {
        return [
            ['Anna', 'Anno'],
            ['Kasia', 'Kasiu'],
            ['Maria', 'Mario'],
            ['Małgorzata', 'Małgorzato'],
            ['Melania', 'Melanio'],
            ['Piotr', 'Piotrze'],
            ['Marek', 'Marku'],
            ['Paweł', 'Pawle'],
            ['Andrzej', 'Andrzeju'],
            ['Krzysztof', 'Krzysztofie'],
            ['Michał', 'Michale'],
            ['Kuba', 'Kubo'],
            ['Antoni', 'Antoni'],
            ['Mieszko', 'Mieszku'],
            ['MAREK', 'MARKU'],
            ['Anna Maria', 'Anno Mario'],
            ['Jan-Paweł', 'Janie-Pawle'],
            // diminutives
            ['Stasio', 'Stasiu'],
            ['Zdzisio', 'Zdzisiu'],
            ['Grzesio', 'Grzesiu'],
            ['Wojtunio', 'Wojtuniu'],
            ['Zdzicho', 'Zdzichu'],
            ['Maćko', 'Maćku'],
            ['Martunia', 'Martuniu'],
            ['JÓZIO', 'JÓZIU'],
            ['Stasio Maria', 'Stasiu Mario'],
            // only look like diminutives
            ['Antonio', 'Antonio'],
            ['Lucio', 'Lucio'],
            ['Ignacio', 'Ignacio'],
            ['Fabrizio', 'Fabrizio'],
            ['Alessio', 'Alessio'],
            ['Keiko', 'Keiko'],
            ['Ennio', 'Ennio'],
            ['Marcio', 'Marcio'],
            ['Enzio', 'Enzio'],
            ['Tadzio', 'Tadziu'],
            ['Adasio', 'Adasiu'],
            // with a surname
            ['Anna Kowalska', 'Anno Kowalska'],
            ['Anna Nowak-Zawadzka', 'Anno Nowak-Zawadzka'],
            ['Anna Franciszka', 'Anno Franciszko'],
            ['Anna McDonald', 'Anno McDonald'],
            ['Anna McDonald-Nowak', 'Anno McDonald-Nowak'],
            ['Connor MacLeod', 'Connorze MacLeod'],
            ['Connor McDonald2', 'Connorze McDonald'],
            ['Anna McDonald,', 'Anno McDonald,'],
            ['Anna Kowalska-Nowak', 'Anno Kowalska-Nowak'],
            ['Anna Czarna', 'Anno Czarna'],
            ['Anna Gąska', 'Anno Gąsko'],
            ['Anna Laska-Kowalska', 'Anno Laska-Kowalska'],
            ['Jan Gąska', 'Janie Gąsko'],
            ['Jan Trzaska', 'Janie Trzasko'],
            ['Izabel Kowalska', 'Izabelu Kowalska'],
            ['Jan i Anna Kowalska', 'Janie i Anno Kowalska'],
            ['J.Kowalska', 'J.Kowalska'],
            ['J.Nowak', 'J.Nowak'],
            ['Leszko', 'Leszku'],
            ['Jan Ruda', 'Janie Rudo'],
            ['Martunia Nowak', 'Martuniu Nowak'],
            ['Martunia Kowalska', 'Martuniu Kowalska'],
            ['Pani Biała', 'Pani Biała'],
            ['Anna Kowalska2', 'Anno Kowalska'],
            ['Anna Kowalska Nowak', 'Anno Kowalska Nowak'],
            ['Anna 5 Kowalska', 'Anno Kowalska'],
            ['Kowalska', 'Kowalska'],
            ['Szanowna Pani Kowalska', 'Szanowna Pani Kowalska'],
            ['Dr Nowicka', 'Dr Nowicka'],
            ['Tereska', 'Teresko'],
            ['Anna Kościuszko', 'Anno Kościuszko'],
            ['Jan Kowalski', 'Janie Kowalski'],
            // with an address
            ['Pan', 'Panie'],
            ['Pani', 'Pani'],
            ['Szanowny Pan', 'Szanowny Panie'],
            ['Szanowna Pani', 'Szanowna Pani'],
            ['SZANOWNY PAN', 'SZANOWNY PANIE'],
            ['Droga Pani Anna', 'Droga Pani Anno'],
            ['Pan Marek', 'Panie Marku'],
            ['Miła', 'Miło'],
            ['Droga', 'Droga'],
            ['Szanowna', 'Szanowna'],
            ['Drogi', 'Drogi'],
            ['Szanowna Pani Doktor', 'Szanowna Pani Doktor'],
            ['Pani Ines', 'Pani Ines'],
            ['Pani Andrea Nowak', 'Pani Andreo Nowak'],
            ['Pani Doktor Anna Nowak', 'Pani Doktor Anno Nowak'],
            ['Pani Kasia9632', 'Pani Kasiu'],
            ['Droga Klientka', 'Droga Klientko'],
            ['Droga Klientko', 'Droga Klientko'],
            ['Drogi Kliencie', 'Drogi Kliencie'],
            ['Szanowni Państwo', 'Szanowni Państwo'],
            ['Pan/Pani', 'Panie/Pani'],
            ['Klientko', 'Klientko'],
            ['Słoneczko', 'Słoneczko'],
            ['Pani Anna Kowalska i Pan Marek', 'Pani Anno Kowalska i Panie Marku'],
            ['Szanowna Pani, Szanowny Pan', 'Szanowna Pani, Szanowny Panie'],
            ['Szanowny Panie/Szanowna Pani', 'Szanowny Panie/Szanowna Pani'],
            ['Sz. P. Anna', 'Sz. P. Anno'],
            ['Ks. Marek', 'Ks. Marku'],
            ['Dr Anna', 'Dr Anno'],
            ['dr. Marek', 'dr. Marku'],
            // not only a name
            ['Kasia9632', 'Kasiu'],
            ['KasiaDy12653', 'Kasiu'],
            ['anna.kowalska83', 'anno'],
            ['Anna_Kowalska', 'Anno'],
            ['Anna (Ania)', 'Anno'],
            ['Anna (Ania) Kowalska', 'Anno Kowalska'],
            ['(Ania) Anna', 'Anno'],
            ['(Anna)', 'Anno'],
            ['Marek (Марек)', 'Marku'],
            // not for the rules of Polish
            ['Анна', 'Анна'],
            ['Олександр', 'Олександр'],
            ['𝐀𝐧𝐧𝐚', '𝐀𝐧𝐧𝐚'],
            ['McKenna', 'McKenna'],
            ['JoAnna', 'JoAnna'],
            ['DeShawn', 'DeShawn'],
            ['Łukasz', 'Łukaszu'],
            ['12345', ''],
            ['', ''],
        ];
    }

    /**
     * @test
     * @dataProvider provideGenders
     */
    public function Gender_is_recognized(string $name, ?Gender $gender): void
    {
        self::assertSame($gender, (new PolishLanguage())->getGender($name));
    }

    /** @return array<array{string, Gender|null}> */
    public static function provideGenders(): array
    {
        return [
            ['Marek', Gender::Male],
            ['Kuba', Gender::Male],
            ['Anna', Gender::Female],
            ['Nel', Gender::Female],
            ['Andrea', null],
            ['Pani Andrea', Gender::Female],
            ['Pan Andrea', Gender::Male],
            ['12345', null],
            ['Анна', null],
            ['JoAnna', null],
            ["Z\u{307}aneta", Gender::Female],
            ['McKenna,', null],
            ['J. Kowalska', null],
            ['p. Anna', Gender::Female],
            ['Pani McKenna', Gender::Female],
            ['Marek (Марек)', Gender::Male],
            ['Dr Anna', Gender::Female],
            ['Pani', Gender::Female],
            ['Pani Haʻaheo', Gender::Female],
            ['𝐀𝐧𝐧𝐚', null],
        ];
    }
}
