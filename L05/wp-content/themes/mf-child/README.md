# Hotel Relaxx – motyw potomny Twenty Twenty-One (L05)

Motyw `mf-child` oparty na **klasycznym** rodzicu `twentytwentyone` (Twenty Twenty-One).

**Warunek instalacji:** zainstaluj i zachowaj motyw rodzica Twenty Twenty-One, a dopiero potem aktywuj `mf-child`.

- `style.css`: pole `Template: twentytwentyone`, własny kolor linków i krój nagłówków.
- `functions.php`: `wp_enqueue_style`, `after_setup_theme` (i18n), `excerpt_length`, `the_content`, `register_block_style` dla `core/button` i `core/group`, dynamiczny blok.
- `page-o-nas.php`: dedykowany szablon dla strony `o-nas`; każda inna strona korzysta z hierarchii rodzica.
- `blocks/info-firmy/*`: opcjonalny dynamiczny blok `mf-child/info-firmy`, źródło HTML w `render.php` z escapingiem.

## Test G1–G4
1. Motywy → zainstaluj Twenty Twenty-One, a następnie ZIP `mf-child.zip`.
2. Aktywuj MF Child i sprawdź kolor linków oraz krój nagłówków.
3. Odwiedź stronę `o-nas`; szablon pokazuje notkę o demonstracyjnym hotelu.
4. Otwórz wpis; filtr `the_content` dodaje notkę z linkiem „Kontakt”.
5. Wstaw blok przycisku i w stylach wybierz „Z cieniem”; wstaw Grupę i wybierz styl „Karta”.
6. (Rozszerzone) Wstaw blok „Informacja o firmie”, sprawdź przełącznik numeru telefonu.
7. Sprawdź widoczny fokus klawiaturą i kontrast w realnym przeglądaniu strony.

## Bezpieczeństwo i i18n
Dane wypisujemy przez `esc_html()` / `esc_url()`, teksty są przygotowane do tłumaczenia (`mf-child`). Własne funkcje mają prefiks `mf_`. Numer telefonu jest **fikcyjny** i służy wyłącznie do demonstracji.

## Licencja
Kod motywu GNU GPL v2 lub nowsza; używa systemowych fontów i nie zawiera zdjęć.
