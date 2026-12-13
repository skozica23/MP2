# MP2 – Hotel Relaxx | Systemy zarządzania treścią (CMS)

**Zakres:** L04 – własny motyw blokowy oraz L05 – motyw potomny i PHP. Projekt rozwija fikcyjną witrynę Hotel Relaxx z MP1 (WordPress). Ten plik opisuje gotową strukturę **kodu**. Nie jest potwierdzeniem zakończenia testów w działającej instalacji WordPressa ani historii Git.

## Co jest w paczce?

| Laboratorium | Pliki | Realizacja |
|---|---|---|
| L04 G1 | `style.css`, `theme.json`, `parts/header.html`, `parts/footer.html` | przygotowane |
| L04 G2 | `templates/index.html`, `single.html`, `page.html`, `archive.html`, `404.html` | przygotowane, do sprawdzenia w WP |
| L04 G3 | zgodność z Create Block Theme, motyw ZIP, instrukcja Git | ZIP przygotowany; eksport **w samej wtyczce** i commity do wykonania |
| L04 B1/B2 | `styles/ciemny.json`, wzorce i szablon `page-landing.html` | przygotowane, do sprawdzenia wizualnie |
| L05 G1 | `mf-child/style.css`, `functions.php` z `wp_enqueue_style` | przygotowane, do sprawdzenia w WP |
| L05 G2 | `page-o-nas.php` | przygotowane, do sprawdzenia w WP |
| L05 G3 | akcje/filtry + escaping + i18n | przygotowane, do sprawdzenia w WP |
| L05 G4 | style „Z cieniem” i „Karta” | przygotowane, do sprawdzenia w edytorze |
| L05 B1–B3 | dynamiczny blok `info-firmy` (block.json, index.js, render.php) | przygotowane, do sprawdzenia w edytorze |

## Co należy oddać?

Instrukcja L05: repozytorium GitHub z motywem (blokowym L04 albo potomnym L05) **lub** ZIP motywu, **3–5 rzeczywistych screenshotów** oraz README wyjaśniające projekt, pliki, użyte hooki, dostępność i licencje. Instrukcja L04 wymaga też **minimum 3 opisowych commitów i taga wersji**. To trzeba zrobić na własnym koncie, nie można potwierdzić tego plikiem ZIP.

## Proponowana decyzja projektowa

**Motyw blokowy L04 jako główne rozwiązanie**: umożliwia projektowanie w edytorze wizualnym WordPressa, wspólny `theme.json` i szablony blokowe. Dodatkowy motyw potomny L05 demonstruje pracę w PHP z klasycznym rodzicem Twenty Twenty-One. Motywy są **alternatywne** – WordPress aktywuje jeden motyw naraz.

## Pliki i instalacja

- `motywy-do-instalacji/hotel-relaxx.zip`: instalowalny ZIP motywu blokowego.
- `motywy-do-instalacji/mf-child.zip`: instalowalny ZIP motywu potomnego. **Wymaga Twenty Twenty-One**.
- `L04/wp-content/themes/hotel-relaxx`: źródła motywu blokowego do GitHub Codespaces.
- `L05/wp-content/themes/mf-child`: źródła motywu potomnego do GitHub Codespaces.
- `screeny/`: folder na autentyczne screeny po uruchomieniu motywów.

**Ważne:** instalowanie ZIP-u motywu w WordPress Playground odbywa się przez **Wygląd → Motywy → Dodaj nowy → Wyślij motyw**. To nie jest to samo co import ZIP całej instalacji WordPressa z MP1. Import całej witryny MP1 jest osobnym krokiem.

## Jak przetestować (kolejność)

1. W WordPress Playground otwórz **kopię** strony Hotel Relaxx z MP1, ewentualnie świeży WordPress.
2. Wgraj i aktywuj `hotel-relaxx.zip`. Sprawdź stronę główną, „O nas”, wpis, Aktualności, kategorię i nieistniejący URL.
3. W edytorze sprawdź wzorce **Hero**, **Trzy usługi**, **Opinie**, a także szablon „Hotel Relaxx – strona demonstracyjna”.
4. Sprawdź mobilny widok i wariant stylu „Nocny relaks”.
5. Wtyczka **Create Block Theme**: wprowadź drobną zmianę w edytorze, wybierz „Zapisz zmiany w motywie” lub odpowiednik, wyeksportuj ZIP. Jeśli używasz wygenerowanego ZIP-u zamiast wtyczki, nie opisuj go jako eksportu wykonanego przez wtyczkę.
6. Zainstaluj klasyczny motyw **Twenty Twenty-One**, a potem ZIP `mf-child.zip` i go aktywuj. Przetestuj stronę `o-nas`, pojedynczy wpis, style bloków i opcjonalnie blok dynamiczny.
7. Zrób 3–5 **rzeczywistych screenshotów**, dodaj je do `screeny/`.
8. Zapisz wyniki testów w `TESTY.md`, wykonaj commity i tag w swoim repozytorium MP2.

## Hierarchia szablonów

- Strona główna ustawiona jako statyczna → `front-page.html` (wyświetla treść z MP1 przez blok `post-content`).
- Zwykła strona → `page.html`; dla slugu `o-nas` preferowany `page-o-nas.html`.
- Pojedynczy wpis → `single.html`.
- Archiwum kategorii → `archive.html`.
- Strona aktualności przypisana jako strona wpisów → `home.html`.
- Brak dopasowania → `index.html`; błąd HTTP 404 → `404.html`.
- L05 klasyczny motyw potomny: `page-o-nas.php` nadpisuje szablon rodzica dla „O nas”.

## Dostępność i RWD

Zadbano w kodzie o semantyczne nagłówki, opisy alternatywne zdjęć, focus-visible, dotykowe cele przycisków, media query na telefon, ograniczenie animacji. Pełnej zgodności WCAG 2.2 **nie potwierdzono automatycznym audytem działającej wersji MP2**; wymaga testów na uruchomionym WordPressie.

## Materiały i licencje

- Kod motywów: GNU GPL v2 lub nowsza.
- L04: zdjęcia z kopii MP1, zadeklarowane tam jako Pexels (autorzy i adresy w `L04/.../README.md`); zweryfikuj zgodność konkretnych kopii plików ze źródłami przed publikacją.
- L05: brak zdjęć i zewnętrznych fontów; typografia systemowa.
- Wszystkie nazwy firmy, kontakty i opinie mają charakter demonstracyjny.

## Użycie AI

Narzędzie: **ChatGPT (OpenAI)**. Użyte do przygotowania kodu motywów, komentarzy, struktury katalogów, dokumentacji i scenariuszy testowych na podstawie materiałów L04–L05 oraz projektu MP1. Osoba oddająca projekt powinna samodzielnie uruchomić i sprawdzić wyniki, wskazać wykonane ręcznie zmiany i umieć wyjaśnić działanie kodu. Teksty demonstracyjne są syntetyczne. Nie deklaruj testów, których nie przeprowadzono.
