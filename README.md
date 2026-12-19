[![Tests](https://github.com/granam/mautic-polish-vocative/actions/workflows/tests.yml/badge.svg?branch=main)](https://github.com/granam/mautic-polish-vocative/actions/workflows/tests.yml?query=branch%3Amain)

# Polish vocative (wołacz) for Mautic 5, 6 and 7

Converts a first name in an email or in Dynamic Web Content to its Polish vocative: *Marek* → *Marku*.

| Plugin | Mautic        | PHP     | Install       |
|--------|---------------|---------|---------------|
| 5.0.x  | 5.2, 6.0, 7.x | 8.2–8.5 | Composer, zip |

The major version is the oldest Mautic it supports, the same in every vocative plugin. So there are no versions 1 to 4.

# Usage
Insert this shortcode around *some name* into an email template in your Mautic:
`[some name|vocative]`
- for example `[Marek|vocative]` = `Marku`
- or better example `[{contactfield=firstname}|vocative]`  
hint: use `CTRL+SHIFT+V` to insert copied text without formatting, also check the source code of your email template
for unwanted formatting
- diminutives are known too, `[Kasia|vocative]` = `Kasiu`, `[Stasio|vocative]` = `Stasiu`
- a note in brackets is left out, `[Marek (VIP)|vocative]` = `Marku`, and so is one in square brackets
- formatting stays, `[<b>Marek</b>|vocative]` = `<b>Marku</b>`, but an alias replaces the name with its formatting
- you can use it even in the subject of your email
- it works also if Mautic sends emails in batches, as it does with Amazon SES, SparkPost or Mailjet
- it is made for first names. If a surname follows (not precedes), it is converted too, `[Jan Nowak|vocative]` = `Janie Nowaku`,
`[Anna Kowalska|vocative]` = `Anno Kowalska`
- digits after a name are removed, `[Kasia9632|vocative]` = `Kasiu`
- first names in another script or with a capital letter inside, such as *Анна* or *JoAnna*, are left as they are and
without an alias, because their gender is not known. An initial, as in *J. Kowalska*, gets no alias either
- do not use it in the address of a link if Mautic tracks clicks, the link would lead to an address without the name
- **always test your email before sending it to real people**

### Aliases
You can also set aliases to be used (and vocalized) instead of the name.
- `[{contactfield=firstname}|vocative(Szanowny Pan,Szanowna Pani,Przyjaciel)]` leads to
    - `Szanowny Panie` if `firstname` is male, let's say Marek
    - `Szanowna Pani` if `firstname` is female, for example Anna
    - `Przyjacielu` if `firstname` is empty or has no letters
- an alias can not contain a comma, parentheses or square brackets
- if you omit one of the gender-dependent aliases, the original name is used
    - `[Marek|vocative(,Szanowna Pani)]` = `Marku`
    - `[Anna|vocative(,For gentlemen only!)]` = `For gentlemen only!` (an alias ending with a non-letter is left untouched)
- the original name is used also if both men and women have it, `[Andrea|vocative(Szanowny Pan,Szanowna Pani)]` = `Andreo`

### More languages
Every vocative plugin based on the same [core](https://github.com/granam/mautic-vocative-core) understands
`vocative`, and also a shortcode with its own language. So you can use more of them in one Mautic:
- `[Marek|vocative_pl]` or `[Marek|vocative(lang=pl)]` is always Polish
- `[{contactfield=firstname}|vocative(lang={contactfield=preferred_locale})]` uses the language of the contact. Put aliases
before or after it, `vocative(Szanowny Pan,Szanowna Pani,lang=pl)`
- `[Marek|vocative]` uses the main language. Choose it in *Configuration* → *Vocative*, which you see only if you have more
than one vocative plugin. If you choose nothing, it is the default language of your Mautic. Without a plugin for it,
it is Czech, or else the first language by its code
- if you have no plugin for the language, the name is left as it is

If you want [Czech vocative](https://github.com/granam/mautic-czech-vocative) too, use its version 5.1 or newer. Czech 5.0
and older takes every `vocative` for itself, even though the major version is the same. Composer does not install them
together, but with a zip you have to watch it yourself.

# Install
The plugin contains the libraries it uses, nothing else is needed.

1. Add the plugin to your Mautic:
    - if you installed Mautic by Composer, run `composer require granam/mautic-polish-vocative-bundle:^5.0` in its directory
    - otherwise download `GranamPolishVocativeBundle-<version>.zip` from
    [releases](https://github.com/granam/mautic-polish-vocative/releases) and unzip it into the `plugins` directory of
    your Mautic, so you get for example `/var/www/mautic/plugins/GranamPolishVocativeBundle`
2. Clear the cache right after that by `php bin/console cache:clear`.
3. Log in to your Mautic as an admin, open the cogwheel menu in the right top corner and choose *Plugins*.
4. Click *Install/Upgrade Plugins*. You should see a new plugin *Polish vocative*.

If you installed Mautic by `mautic/recommended-project` or use its official Docker image, the directory `plugins`
mentioned here is inside `docroot`.

## Uninstall
1. Remove the `[…|vocative]` shortcodes from your emails and Dynamic Web Content, otherwise people will see them as they are.
2. Run `composer remove granam/mautic-polish-vocative-bundle`, or delete `plugins/GranamPolishVocativeBundle` if you used
the zip.
3. Clear the cache by `php bin/console cache:clear`.
4. Click *Install/Upgrade Plugins* in *Plugins*, Mautic then stops listing the plugin.

## Troubleshooting
If any error happens, first of all, have you **deleted the cache**?

Otherwise check the logs for what happened:
1. they are in the `var/logs` directory of your Mautic
2. or, if they are more fatal or Mautic just does not catch them (error 500), see your web-server logs

# Development
You need only Docker, git, unzip and `make`.
- `make ci` runs everything: unit tests and PHPStan on the lowest and highest supported versions, and real emails
and Dynamic Web Content from a real Mautic 5.2, 6 and 7 with the plugin installed from the zip and by Composer
- `make help` lists the single steps
- `Core`, `Library` and `Translations` are copies made by `make library`, change their sources instead

# Credits
- Polish vocatives and genders are from [mscode-pl/vocative](https://github.com/mscode-pl/vocative) by Mateusz Sikorski
(MIT), with data of PoliMorf by the Institute of Computer Science of the Polish Academy of Sciences, see
[Library/NOTICE.md](Library/NOTICE.md)
- the plugin comes from [Czech vocative](https://github.com/granam/mautic-czech-vocative), where you find its other authors
and sponsors
