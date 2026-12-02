# Rozšiřování child šablony

Tento dokument je pro vývojáře agentur. Závazná pravidla názvů a umístění kódu jsou v [projektových standardech](project-standards.md); tento návod je doplňuje o konkrétní architekturu Glenmark Product.

## 1. Dědičnost a rozhodnutí, kam změna patří

| Potřeba | Doporučené místo |
| --- | --- |
| Společné chování všech webů Glenmark v ČR | Rodičovská šablona, vlastní modul pod `inc/` |
| Barvy, výška hlavičky, varianty header/footer | Parent `config/theme-config.php` jako výchozí hodnota; child `site-specific/config/theme-config.php` jako override |
| Nastavení spravované redakcí | WordPress Customizer, nastavení stránky nebo Elementor Site Settings |
| Centrální sdílený obsah | Samostatný modul `inc/shared-content/`; API klient, shortcody a editorové kopie |
| Vzhled jednoho konkrétního webu | Child SCSS/CSS v `site-specific/assets/css/` |
| Specifická logika jednoho webu | Child `functions.php`; větší soubor lze vytvořit v child `site-specific/` a explicitně jej načíst z child `functions.php` |
| Změna HTML hlavičky, zápatí či detailu produktu | Child template part nebo child template stejné relativní cesty |
| Nový obsah / produktová data | WordPress záznamy a ACF, ne pevný text v šabloně |

Rodičovská šablona se načítá jako základ. Child `functions.php` se spouští navíc; nevytvářejte v něm znovu obecné funkce rodiče. WordPress při `get_template_part()` a `locate_template()` hledá odpovídající soubor v child šabloně před rodičem. Produktový detail explicitně používá `single-gln_product.php`; child může dodat soubor stejného jména.

Soubory assetů vyhledávané přes `glenmark_get_theme_file_path()` a `glenmark_get_theme_file_uri()` mohou být přepsány stejnou relativní cestou v child. Tato možnost se týká jen míst, která dané helpery používají.

## 2. `theme-config.php`

Rodič načte `config/theme-config.php` a následně, pokud existuje, sloučí `site-specific/config/theme-config.php` z aktivního stylesheet (child) adresáře. Sloučení používá `array_replace_recursive()`: child hodnoty přepisují odpovídající klíče rodiče, zatímco neuvedené klíče zůstávají zachované.

K hodnotám přistupujte přes `glenmark_config('cesta.k.hodnote', $default)`. Nepřistupujte přímo k souboru konfigurace z náhodného modulu. Hlavní aktuální skupiny jsou:

- `layout.container_width`;
- `layout.header_variants` a `layout.footer_variants` s popiskem a relativní cestou k template partu;
- výchozí hodnoty hlavičky v `layout.header`;
- `colors` a `typography.font_family`.

Do konfigurace patří hodnoty, ne algoritmy. WordPress Customizer hodnoty se ukládají jako `theme_mod` a jsou jiným mechanismem než `theme-config.php`.

**Pozor:** klíče `modules.acf`, `modules.cpt` a `modules.elementor` jsou nyní pouze deklarativní. `inc/bootstrap.php` je načítá bez kontroly těchto hodnot, takže jejich změna funkce modulů nevypne.

### Přidání varianty hlavičky nebo zápatí

1. Přidejte template part do child `site-specific/template-parts/header/` nebo `footer/`.
2. Přidejte variantu do odpovídajícího `layout.header_variants` nebo `layout.footer_variants` v child configu.
3. Template zapisujte jako přenositelné PHP: data escapujte přes příslušné WordPress funkce a vzhled ponechte v CSS.
4. Variantu ověřte v **Vzhled → Přizpůsobit** a také jako výchozí i transparentní režim.

Rodičovské varianty jsou v `template-parts/header/` a `template-parts/footer/`. K vykreslení se používá `glenmark_get_template_part()`.

## 3. Barvy, písma a kaskáda CSS

Globální barvy a typografii nastavte v Elementor Site Settings a odpovídající Elementor Kit importujte pro daný web. JSON exporty jsou v `elementor-site-settings/`; Kit je samostatný importní artefakt, nikoli živá synchronizace s PHP konfigurací.

Při psaní CSS/SCSS dodržujte tuto prioritu:

1. Elementor globální tokeny jsou základ (`--e-global-color-*`, `--e-global-typography-*`).
2. Rodičovské SCSS přidává obecné layouty a komponenty.
3. Child CSS se načítá po stylu rodiče a může upravit vzhled konkrétního webu.
4. Vyšší CSS specificita může přebít obecné nastavení Elementoru; selektory proto držte co nejužší a `!important` používejte jen výjimečně.

Viz [referenci Elementor CSS proměnných](elementor-css-variables.md). Nevytvářejte vlastní aliasy pro Elementor barvy a písma, pokud už lze použít `--e-*` token. Hodnota fallback patří přímo do CSS vlastnosti.

Barvy Elementoru se mění v **Elementor → Nastavení webu → Globální barvy**. Standardní Elementor widgety mohou mít navíc vlastní volby v záložce **Styl**. U vlastních widgetů jsou individuální ovladače dostupné pouze tam, kde je implementace výslovně registruje; jejich vzhled jinak určuje rodičovské CSS. Rodičovské styly používají `--e-global-color-*` a `--e-global-typography-*` tam, kde mají reagovat na Elementor Kit. Některé dekorativní hodnoty mohou být pevné a změna globální barvy se jich nemusí dotknout.

V child šabloně lze upravit konkrétní vlastní prvek přes jeho vykreslené třídy, obvykle `.elementor-widget-gln-*` na obalu widgetu a `.gln-*` uvnitř HTML. Child stylesheet se načítá po rodičovském, proto může cíleným selektorem přepsat barvu, pozadí, rámeček, radius, stín, typografii i stavy hover/focus. Zachovejte úzkou specificitu a používejte Elementor tokeny přímo; vlastní aliasy pro globální barvy a písma nezavádějte.

Parent source SCSS je v `assets/css/`; hlavní vstup je `theme.scss`, výstup je `theme.css`. U referenčního Cetalgenu je source `site-specific/assets/css/site.scss` a načítaný výstup `site-specific/assets/css/site.css`. `site.css` je načten až po `glenmark-theme`. CSS neupravujte bez odpovídající úpravy SCSS. Child `functions.php` načítá CSS, nikoli SCSS; produkční web potřebuje aktuální zkompilovaný výstup.

Rodičovský `config/theme-config.php` předává vybrané barvy do inline CSS. Rodič nenačítá vlastní ani externí fonty a používá systémové Arial/Helvetica. Typografii v CSS určují Elementor tokeny se systémovým fallbackem; konfigurační `typography.font_family` sám font nenačítá. Konfigurace a Elementor Kit se automaticky nesynchronizují. Existující web po změně upravte v Site Settings a přegenerujte Elementor CSS.

### Konkrétní podklady a lékárny

Rodič neobsahuje produktové obrázky, ale poskytuje univerzální výchozí sadu ikon Glenmark v `assets/icon/`. Pro vlastní ikony přidejte stejně pojmenované soubory do `assets/icon/` child šablony; každý soubor se hledá nejprve v child a potom v rodiči. Standardní ikona webu ve WordPressu má přednost. Cetalgen je aktuální referenční a vývojová child šablona.

Seznam lékáren včetně URL a cest k logům je v rodičovském `config/theme-config.php`. Aktivní položky pro konkrétní child vyberete v **Vzhled → Přizpůsobit → Lékárny**; výběr řídí ACF odkazy ve variantách, produktový detail, feed i widgety. Klíče seznamu neměňte bez migrace existujících ACF dat.

Plovoucí tlačítko (modul `inc/floating-button.php`) zapnete v **Vzhled → Přizpůsobit → Plovoucí tlačítko**; nastavíte text, variantu vzhledu (celé tlačítko nebo záložka mírně zajetá za levý/pravý okraj obrazovky se svislým nápisem, která při hoveru vyjede celá k okraji), umístění (vlevo/vpravo, nahoře/uprostřed/dole — u záložky určuje svislou polohu podél boční hrany) a akci. Akcí je přechod na vlastní URL nebo modální okno s lékárnami hlavního produktu, které sdílí markup a styly `gln-product-buy-modal` s produktovým detailem. Hlavní produkt řeší helper `glenmark_get_main_product_id()` (ACF `product_main_product`, jinak první publikovaný produkt).

## 4. PHP a hooky

Při aktivaci rodičovské nebo odvozené šablony hook `after_switch_theme` doplní do taxonomie `gln_product_category` pět výchozích kategorií: Kosmetika, Doplňky stravy, Léky na předpis, Volně prodejné léky a Zdravotnické prostředky. Existující kategorie rozpoznává podle slugu nebo názvu a nepřepisuje je ani nemaže další kategorie. Pole ACF `product_category` používá přímo tuto taxonomii. Na již aktivním webu samotná aktualizace souborů doplnění nespustí; je potřeba šablonu znovu aktivovat.

- Každý PHP modul začíná ochranou `ABSPATH`.
- Obecné funkce používají prefix `glenmark_`; child-only funkce mají jasný site prefix.
- Obecný modul patří do jediného odpovědného souboru pod `inc/` a musí být explicitně připojen v `inc/bootstrap.php`.
- Kód pro konkrétní web patří do child `functions.php` nebo do child souboru, který je z něj explicitně načten.
- Vstupy validujte, výstupy escapujte (`esc_html`, `esc_attr`, `esc_url`, `wp_kses_post`) a používejte nonce/capability check u zápisových endpointů.
- Pro sdílenou odchylku přidejte pojmenovaný filtr nebo akci; v child hooku zachovejte priority a počet argumentů.
- Nepřidávejte produktové výjimky do obecných helperů nebo widgetů.

Rodičovská šablona má například filtr `gln-pharma-product/elementor/theme_style_scope`. Ne každý modul má rozšiřovací filtr. Pokud child potřebuje upravit interní ACF mapping, schema nebo výstup feedu, nejprve posuďte, zda je změna obecná; pro sdílený use case doplňte filtr do rodiče místo kopírování celého modulu.

## 5. Elementor a obsahové moduly

Widgety se registrují v `inc/elementor/register-widgets.php`; konkrétní implementace jsou v `inc/elementor/widgets/`. Při přidání widgetu:

1. vytvořte třídu podle okolního vzoru a ověřte, že Elementor je dostupný;
2. přidejte soubor i třídu do registrátoru;
3. použijte stabilní ACF/CPT data, escaping a vlastní názvy kontrol;
4. otestujte editor, front-end, prázdný stav a mobil;
5. obecný widget neváževejte na jednu stránku nebo jeden Elementor Kit.

Zvláštní logika hlavičky a expert gate rozšiřuje nastavení Elementor dokumentu. Custom element Scalable Canvas se registruje jen při dostupné podpoře Container. Widget Product Filters je v registrátoru, ale odpovídající shortcode `gln_product_filters` nyní vrací prázdný řetězec; před rozšířením nebo použitím jej považujte za nedokončený.

Widget **Rozbalovací infobox** obsahuje nadpis, textové shrnutí a WYSIWYG obsah. Výchozí stav je sbalený; kliknutí nebo klávesnice přepíná obsah a ikony pro rozbalení a sbalení. Ikony se vybírají v záložce Obsah, vzhled boxu, textu a ikon v záložce Styl. Widget používá nativní HTML `details` a nepotřebuje JavaScript.

Soubor `inc/elementor-json-editor.php` přidává administrační editor Elementor JSON s REST endpointy chráněnými oprávněním `manage_options`. Při práci s ním zálohujte dokument; nejde o veřejné API.

## 6. Pluginy a integrace

Požadavky a doporučení udržujte v `inc/plugin-activation.php`. TGM nabízí povinné pluginy Elementor a WPConsent a volitelný Git Updater. Upozornění TGM na neaktivní pluginy a dostupné aktualizace jsou vypnutá; stav pluginů lze kontrolovat ve standardní správě pluginů WordPressu. ACF PRO je samostatná licencovaná závislost pro repeater a galerii použitou produktovým modelem; při chybějící PRO verzi se administrátorům zobrazí upozornění a ACF Free není dostačující. Plugin ani jeho ZIP/licenční klíč se do repozitáře nevkládá. Git Updater je doporučený plugin pro aktualizace rodičovské šablony z veřejného GitHub repozitáře; jeho TGM zdroj je instalační ZIP konkrétního vydání a případně je potřeba posunout jej při změně vydávané verze. Git Updater vyžaduje PHP 8.0+. WPConsent spravuje consent banner a blokování skriptů; funkčnost vložených Elementor videí ověřte na stagingu.

### Vydání aktualizace rodičovské šablony

1. Zvyšte `Version` v hlavičce `style.css` (například z `1.0.0` na `1.0.1`).
2. Vytvořte na GitHubu release s odpovídajícím tagem, například `v1.0.1`; nevydávejte jej jako prerelease.
3. Na webu s aktivním Git Updaterem spusťte kontrolu aktualizací nebo vyčkejte na pravidelnou kontrolu. Git Updater porovnává verzi šablony s vydáním v propojeném GitHub repozitáři.
4. Novou verzi nejprve ověřte na stagingu. Aktualizace přepisuje soubory rodičovské šablony, proto vlastní úpravy patří do child šablony.

Při přidávání pluginu rozlišujte závislost od doporučení. Ověřte kompatibilitu a konflikty s vlastními hlavičkami/zápatími, Elementor, SEO, cache a cookie consent. Plugin nesmí být považován za součást šablony jen proto, že je nainstalovaný v místním workspace.

## 7. Produkty a feed

CPT, ACF pole, rodičovský single template, JSON-LD i veřejný feed jsou popsány v [návodu k produktům a feedu](product-content-and-feed.md). Změna názvu ACF pole může ovlivnit více vrstev najednou; před refaktorem vyhledejte všechna jeho použití.

Feed je veřejný a obsahuje všechny publikované produkty. Expert gate není přístupová kontrola. Feed nemá cenu ani dostupnost a není Merchant Center XML exportem.

## 8. Kontrola změny

Před předáním ověřte:

- aktivní child theme, žádné úpravy ztracené v rodiči;
- PHP syntaxi, lint a testy dostupné v daném projektu;
- mobil/desktop, editor Elementor i front-end;
- Customizer globální hodnoty a page-specific override;
- produkt s vyplněnými i prázdnými ACF poli;
- JSON-LD stránky a REST feed, veřejnou dostupnost obrázků a dokumentů;
- consent video, SEO duplicity a cache;
- že dokumentace odpovídá skutečné cestě zdroje a generovaného souboru.

## 9. Nasazení po změně prefixů

Aktuální kód používá dlouhý prefix `glenmark` a krátký prefix `gln`, včetně variant `Glenmark` a `GLN`. Změna se týká také uložených identifikátorů, nikoli jen PHP funkcí a CSS. Šablona neprovádí automatickou migraci databáze a neposkytuje aliasy původního API.

U nové instalace použijte aktuální rodičovskou i child šablonu společně. U existujícího webu nejprve připravte a ověřte migraci na stagingu; samotné nahrání nových souborů nestačí.

### Data a integrace k migraci

| Oblast | Aktuální identifikátory / požadovaná kontrola |
| --- | --- |
| Produkty | `post_type` hodnota `gln_product`; zachovejte ID záznamů a jejich obsah. Lékárny jsou nyní statickou konfigurací, ne CPT. |
| Produktové kategorie | Taxonomie `gln_product_category`; zachovejte term ID a vztahy k produktům. |
| Customizer a metadata | Klíče `glenmark_*` v `theme_mods` a metadata `_glenmark_*`, včetně nastavení hlavičky a expert gate. |
| Elementor | Názvy vlastních widgetů `gln-*`, prvek `gln-hero`, nastavení `gln_animation_*`, `gln_transform_*`, `gln_canvas_*` a `glenmark_*`; také seznam podporovaných CPT v nastavení pluginu. |
| ACF | Identifikátory skupin `group_gln_*` a odkazy na CPT/taxonomii; neprovádějte plošné přejmenování polí `product_*`, jejichž názvy zůstaly zachované. |
| Vlastní obsah | Uložené shortcode názvy, CSS třídy, vlastní CSS a atributy používající předchozí prefixy. |
| Navazující kód | Vlastní PHP hooky, callbacky, třídy a enqueue závislosti mimo tyto tři šablony. |
| REST integrace | Veřejný feed nyní používá `/wp-json/gln-pharma-product/v1/product-feed`; změňte také klienty a odkazy na endpointy administračního JSON editoru. |

### Postup pro existující web

1. Zálohujte databázi i původní soubory a připravte staging se stejnými pluginy. Uchovejte exporty Elementor dokumentů, Site Settings a Customizer hodnot.
2. Zmapujte skutečně uložené identifikátory podle původní verze šablony. Náhrady omezte na její data; neměňte běžná slova, vestavěné tokeny Elementoru ani data cizích pluginů.
3. Migrujte strukturální hodnoty CPT a taxonomie a následně uložená nastavení. Pro serializované hodnoty použijte WordPress API nebo nástroj, který bezpečně pracuje s PHP serializací, například WP-CLI `search-replace --precise`. Nejprve ověřte rozsah přes `--dry-run`; SQL `REPLACE()` nad serializovanými hodnotami není bezpečné. Elementor JSON upravujte jako strukturovaná data.
4. Nasaďte aktualizovaný parent a příslušnou child šablonu společně s migrací. Obnovte přepisovací pravidla, přegenerujte Elementor CSS/data a vyprázdněte cache. Názvy adresářů šablon ani veřejný slug `produkty` se touto změnou nemění.
5. Ověřte počty produktů a lékáren, jejich kategorie a ACF pole, vlastní widgety v editoru i na front-endu, nastavení hlavičky, animace, expert gate, videa a nový REST feed. Při rollbacku obnovte společně původní soubory i databázi.
