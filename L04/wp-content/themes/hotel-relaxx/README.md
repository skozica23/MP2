# Hotel Relaxx – motyw blokowy (L04)

Motyw WordPress Full Site Editing, rozbudowany na bazie wykonanej witryny MP1.

## Najważniejsze pliki
- `style.css` – metadane motywu oraz drobne poprawki dostępności i RWD.
- `theme.json` – paleta marki, typografia, odstępy, przyciski i szerokości.
- `templates/index.html` – awaryjny szablon wpisów.
- `templates/home.html` – widok listy aktualności, jeśli strona „Aktualności” jest stroną wpisów.
- `templates/single.html` – pojedynczy wpis.
- `templates/page.html` – zwykła strona.
- `templates/page-o-nas.html` – specjalny szablon strony o slugu `o-nas`.
- `templates/archive.html` – lista archiwalna.
- `templates/404.html` – błędny adres.
- `templates/front-page.html` – strona główna korzystająca z treści WordPressa z MP1.
- `templates/page-landing.html` – opcjonalny szablon demonstracyjny z 3 wzorcami.
- `parts/header.html`, `parts/footer.html` – części szablonu przeniesione z rzeczywistego MP1.
- `patterns/*.php` – wzorce hero, oferta, opinie z tłumaczonymi tekstami.
- `styles/ciemny.json` – wariant ciemny; należy go ręcznie obejrzeć pod kątem kontrastu.

## Instalacja i demonstracja
1. Zainstaluj ZIP motywu przez **Wygląd → Motywy → Dodaj motyw → Wyślij motyw**.
2. Aktywuj motyw **Hotel Relaxx**.
3. Jeśli pracujesz na WordPressie z MP1, zachowasz treść strony głównej z bazy danych.
4. Aby zobaczyć wzorce z plików, utwórz stronę i wybierz szablon „Hotel Relaxx – strona demonstracyjna” lub wstaw wzorce z biblioteki bloków.
5. W edytorze: **Wygląd → Edytor → Style** znajdź wariant „Nocny relaks”.
6. Możesz użyć oficjalnej wtyczki **Create Block Theme** do zapisania modyfikacji z edytora w plikach motywu i utworzenia osobnego eksportu.

## Licencje zdjęć
Materiały ilustracyjne w `assets/images` pochodzą z przekazanego eksportu MP1. Zgodnie z dokumentacją MP1 podano źródła:
- Pokoje – Max Vakhtbovych, Pexels: https://www.pexels.com/photo/interior-of-room-with-bed-in-hotel-6186822/
- SPA – Ansar Muhammad, Pexels: https://www.pexels.com/photo/pool-in-room-23916836/
- Pakiety – Kampus Production, Pexels: https://www.pexels.com/photo/a-couple-having-breakfast-in-bed-7556639/
- Warunki: https://www.pexels.com/license/

Uwaga: zdjęcia w motywie są kopiami plików dostarczonych w eksporcie MP1. Dopasowanie każdego pliku do wskazanej strony Pexels należy potwierdzić przed publikacją. Zdjęcia nie są własnością fikcyjnego hotelu.

## Dostępność
Widoczny fokus, alternatywne teksty ilustracji, kolejność H1/H2/H3, przyciski min. 44 px, ustawienie `prefers-reduced-motion`. Pełen audyt wymaga sprawdzenia działającej instalacji WordPressa.
