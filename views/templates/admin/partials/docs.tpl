<div class="panel dc-ut-panel">
  <div class="panel-heading">
    <i class="material-icons">menu_book</i> Dokumentacja
  </div>

  <div class="dc-ut-docs">
    <div class="dc-ut-docs-intro">
      <h3>Design Cart Utilities</h3>
      <p>Komponenty UI (Tabs, Accordions, Featured boxes) wstawiasz shortcode’ami z prefixem <code>dc-</code> w dowolnej treści HTML na froncie.</p>
      <p>Shortcode’y działają m.in. w:</p>
      <ul>
        <li>stronach CMS i kategoriach CMS,</li>
        <li>opisach produktów i kategorii,</li>
        <li>Custom text / blokach HTML motywów,</li>
        <li>zakładce „Szczegóły produktu” i innych polach WYSIWYG.</li>
      </ul>
      <p class="help-block">Moduł skanuje cały HTML strony (<code>actionOutputHTMLBefore</code>), więc shortcode działa nawet gdy treść pochodzi z innego modułu.</p>
      <div class="alert alert-info" style="margin-top:12px;">
        <strong>Wskazówka TinyMCE:</strong> wklejaj shortcode’y w trybie HTML albo jako zwykły tekst — unikaj formatowania „Kod”. Edytor lubi owijać je w <code>&lt;code&gt;</code>, co psuje layout.
      </div>
    </div>

    <div class="dc-ut-accordion-docs" data-dc-docs-accordion>

      {* ─── TAB ─── *}
      <div class="dc-ut-docs-item">
        <button type="button" class="dc-ut-docs-header" aria-expanded="false">
          <span>Tab</span>
          <i class="material-icons">expand_more</i>
        </button>
        <div class="dc-ut-docs-body">
          <h4>Struktura</h4>
<pre><code>{literal}{ dc-tab }
{ dc-tab-menu }Home{ /dc-tab-menu }
{ dc-tab-menu }Projekty{ /dc-tab-menu }

{ dc-tab-body }Treść zakładki Home{ /dc-tab-body }
{ dc-tab-body }Treść zakładki Projekty{ /dc-tab-body }
{ /dc-tab }{/literal}</code></pre>

          <h4>Zasady</h4>
          <ul>
            <li>Każdy <code>dc-tab-menu</code> = jeden przycisk nawigacji.</li>
            <li>Każdy <code>dc-tab-body</code> = treść panelu.</li>
            <li>Kolejność menu i body musi być zgodna (1. menu → 1. body).</li>
            <li>Domyślnie aktywna jest pierwsza zakładka.</li>
          </ul>
          <p>Style globalne: zakładka <strong>Tab</strong> w konfiguracji modułu (kolory, radius, typografia menu/body).</p>
        </div>
      </div>

      {* ─── ACCORDION ─── *}
      <div class="dc-ut-docs-item">
        <button type="button" class="dc-ut-docs-header" aria-expanded="false">
          <span>Accordion</span>
          <i class="material-icons">expand_more</i>
        </button>
        <div class="dc-ut-docs-body">
          <h4>Struktura</h4>
<pre><code>{literal}{ dc-accordion }

{ dc-accordion-header h="3" }Nagłówek 1{ /dc-accordion-header }
{ dc-accordion-body }Treść 1{ /dc-accordion-body }

{ dc-accordion-header }Nagłówek 2{ /dc-accordion-header }
{ dc-accordion-body }Treść 2{ /dc-accordion-body }

{ /dc-accordion }{/literal}</code></pre>

          <h4>Atrybuty — header</h4>
          <table class="table">
            <thead><tr><th>Atrybut</th><th>Wartość</th><th>Opis</th></tr></thead>
            <tbody>
              <tr><td><code>h</code></td><td>1–6</td><td>Tag nagłówka HTML (domyślnie <code>h3</code>)</td></tr>
            </tbody>
          </table>

          <h4>Ustawienia globalne</h4>
          <ul>
            <li><strong>Single open</strong> — otwarcie jednej sekcji zwija pozostałe</li>
            <li><strong>First open</strong> — pierwsza sekcja domyślnie rozwinięta</li>
            <li>Kolory header/body, border-radius, typografia — zakładka <strong>Accordion</strong></li>
          </ul>
        </div>
      </div>

      {* ─── FEATUREDS ─── *}
      <div class="dc-ut-docs-item">
        <button type="button" class="dc-ut-docs-header" aria-expanded="false">
          <span>Featureds</span>
          <i class="material-icons">expand_more</i>
        </button>
        <div class="dc-ut-docs-body">
          <h4>Struktura</h4>
<pre><code>{literal}{ dc-featureds cols="4" }

{ dc-featured }
{ dc-featured icon="left" width="48" src="/img/icon.svg" }{ /dc-featured }
{ dc-featured-header h="3" align="left" }Tytuł{ /dc-featured-header }
{ dc-featured-body align="left" }Krótki opis bez pogrubienia.{ /dc-featured-body }
{ dc-featured-btn href="/link" align="left" }Więcej{ /dc-featured-btn }
{ /dc-featured }

{ dc-featured }
{ dc-featured icon="top" width="64" src="/img/icon.svg" }{ /dc-featured }
{ dc-featured-header align="center" }Drugi box{ /dc-featured-header }
{ dc-featured-body align="center" }Opis wyśrodkowany.{ /dc-featured-body }
{ dc-featured-btn href="/link" align="center" }Więcej{ /dc-featured-btn }
{ /dc-featured }

{ /dc-featureds }{/literal}</code></pre>

          <h4>Atrybuty — kontener <code>dc-featureds</code></h4>
          <table class="table">
            <thead><tr><th>Atrybut</th><th>Wartość</th><th>Opis</th></tr></thead>
            <tbody>
              <tr><td><code>cols</code></td><td>1–6</td><td>Liczba kolumn (domyślnie z ustawień, zwykle 4)</td></tr>
            </tbody>
          </table>

          <h4>Atrybuty — ikona <code>dc-featured …</code></h4>
          <table class="table">
            <thead><tr><th>Atrybut</th><th>Wartość</th><th>Opis</th></tr></thead>
            <tbody>
              <tr><td><code>icon</code></td><td><code>left</code> / <code>top</code> / <code>right</code></td><td><code>left</code> = ikona obok treści; <code>top</code> = ikona nad treścią; <code>right</code> = ikona po prawej</td></tr>
              <tr><td><code>src</code></td><td>URL</td><td>Ścieżka do ikony. Puste <code>src</code> — możesz wstawić HTML (np. <code>&lt;img&gt;</code>) w treści tagu</td></tr>
              <tr><td><code>width</code></td><td>px, np. <code>48</code></td><td>Max-width ikony (domyślnie 48)</td></tr>
            </tbody>
          </table>

          <h4>Atrybuty — header / body / btn</h4>
          <table class="table">
            <thead><tr><th>Atrybut</th><th>Gdzie</th><th>Wartość</th><th>Opis</th></tr></thead>
            <tbody>
              <tr><td><code>h</code></td><td>header</td><td>1–6</td><td>Tag nagłówka (domyślnie h3)</td></tr>
              <tr><td><code>align</code></td><td>ikona, header, body, btn</td><td>left / center / right</td><td>Ikona: tylko w tagu <code>{ dc-featured icon="..." align="center" }</code></td></tr>
              <tr><td><code>href</code></td><td>btn</td><td>URL</td><td>Link przycisku</td></tr>
            </tbody>
          </table>

          <h4>Domyślna typografia (Featureds)</h4>
          <ul>
            <li><strong>Header</strong> — 18px, weight 700, kolor <code>#111827</code></li>
            <li><strong>Body</strong> — 15px, weight <strong>400</strong> (bez pogrubienia), kolor <code>#4b5563</code></li>
          </ul>
          <p>Możesz to zmienić w zakładce <strong>Featureds</strong> w konfiguracji modułu (kolory boxa, radius, kolumny, typografia).</p>
        </div>
      </div>

    </div>
  </div>
</div>
