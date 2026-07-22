<h1>Design Cart Utilities (<code>dc_utilities</code>)</h1>

<p>Free PrestaShop 9 module. Paste shortcodes into product descriptions, CMS pages, category text or theme HTML blocks — you get Tabs, Accordions and Featured benefit boxes on the front office.</p>

<p>No page builder. One CSS file, one JS file, loaded only on pages that actually use the components.</p>

<p>
  <strong>Author:</strong> <a href="https://www.designcart.pl/pawel-nosko.html">Paweł Nosko</a> / <a href="https://www.designcart.pl">Design Cart</a><br>
  <strong>Full guide (PL):</strong> <a href="https://www.designcart.pl/laboratorium/340-jak-stworzyc-atrakcyjna-karte-produktu-w-prestashop-gotowe-narzedzie.html">How to build a better product page in PrestaShop — Design Cart Utilities</a><br>
  <strong>Compatible with:</strong> PrestaShop 9.0+<br>
  <strong>License:</strong> see module package
</p>

<hr>

<h2>What it does</h2>

<table border="1" cellpadding="8" cellspacing="0">
  <thead>
    <tr>
      <th>Component</th>
      <th>Shortcode</th>
      <th>Use case</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td><strong>Tab</strong></td>
      <td><code>{ dc-tab }</code></td>
      <td>Split long product copy into Description / Specs / Delivery panels</td>
    </tr>
    <tr>
      <td><strong>Accordion</strong></td>
      <td><code>{ dc-accordion }</code></td>
      <td>FAQ without a wall of text</td>
    </tr>
    <tr>
      <td><strong>Featureds</strong></td>
      <td><code>{ dc-featureds }</code></td>
      <td>Icon + title + text + CTA grid (USP / benefits)</td>
    </tr>
  </tbody>
</table>

<p>Shortcodes also work when content comes from other modules — the module hooks into content filters and <code>actionOutputHTMLBefore</code>, so it scans the final page HTML.</p>

<hr>

<h2>Install</h2>

<ol>
  <li>Upload the <code>dc_utilities</code> ZIP via <strong>Modules → Module Manager → Upload a module</strong>, or copy the folder to <code>/modules/dc_utilities/</code>.</li>
  <li>Install / enable <strong>Design Cart Utilities</strong>.</li>
  <li>Open <strong>Configure</strong> — four tiles: Tab, Accordion, Featureds, Documentation.</li>
  <li>Clear PrestaShop cache (and theme CCC if you use it).</li>
  <li>Paste a test shortcode into a product description (preferably via TinyMCE <strong>HTML / source</strong> mode).</li>
</ol>

<p>Step-by-step install notes, admin settings and Polish examples: <a href="https://www.designcart.pl/laboratorium/340-jak-stworzyc-atrakcyjna-karte-produktu-w-prestashop-gotowe-narzedzie.html">project article on Design Cart</a>.</p>

<hr>

<h2>Quick shortcode examples</h2>

<h3>Tab</h3>
<pre><code>{ dc-tab }
{ dc-tab-menu }Description{ /dc-tab-menu }
{ dc-tab-body }Your HTML here{ /dc-tab-body }
{ dc-tab-menu }Specs{ /dc-tab-menu }
{ dc-tab-body }More content{ /dc-tab-body }
{ /dc-tab }</code></pre>

<h3>Accordion</h3>
<pre><code>{ dc-accordion }
{ dc-accordion-header h="3" }Question?{ /dc-accordion-header }
{ dc-accordion-body }Answer.{ /dc-accordion-body }
{ /dc-accordion }</code></pre>

<h3>Featureds</h3>
<pre><code>{ dc-featureds cols="4" }
{ dc-featured }
{ dc-featured icon="top" width="64" align="center" src="/img/icon.webp" }{ /dc-featured }
{ dc-featured-header h="3" align="center" }Title{ /dc-featured-header }
{ dc-featured-body align="center" }Short text.{ /dc-featured-body }
{ dc-featured-btn href="/contact" align="center" }More{ /dc-featured-btn }
{ /dc-featured }
{ /dc-featureds }</code></pre>

<p>Icon <code>width</code> and <code>align</code> go on the icon tag only:</p>
<pre><code>{ dc-featured icon="top" width="80" align="center" src="..." }
{ /dc-featured }</code></pre>

<hr>

<h2>Admin settings</h2>

<p>Each of Tab / Accordion / Featureds has its own form (colors, border radius, typography). Save is per section — change Accordion without overwriting Featureds.</p>

<p>Built-in <strong>Documentation</strong> tile: shortcode structure and attribute reference inside BO.</p>

<hr>

<h2>TinyMCE tips</h2>

<ul>
  <li>Paste shortcodes in <strong>HTML / source</strong> mode.</li>
  <li>Avoid the editor “Code” format — it wraps content in <code>&lt;code&gt;</code> and breaks layout. The module cleans some of that automatically, but better not to create the mess.</li>
  <li>Put each shortcode line in its own <code>&lt;p&gt;</code> if the editor collapses everything into one line.</li>
</ul>

<hr>

<h2>Troubleshooting</h2>

<table border="1" cellpadding="8" cellspacing="0">
  <thead>
    <tr>
      <th>Issue</th>
      <th>Check</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td>Raw shortcode on front</td>
      <td>Module enabled? Correct open/close tags?</td>
    </tr>
    <tr>
      <td>Styles look outdated</td>
      <td>Clear PS cache + theme CCC, hard refresh</td>
    </tr>
    <tr>
      <td>Icon size / center wrong</td>
      <td><code>width</code> and <code>align</code> must be on the <strong>icon</strong> tag</td>
    </tr>
    <tr>
      <td>Monospace / broken font on page</td>
      <td>TinyMCE wrapped shortcodes in <code>&lt;code&gt;</code></td>
    </tr>
  </tbody>
</table>

<hr>

<h2>Roadmap</h2>

<p>More shortcode components, theme style presets, better editor insert helpers. Backward compatibility for existing shortcodes stays a priority.</p>

<hr>

<h2>Links</h2>

<ul>
  <li>Project article: <a href="https://www.designcart.pl/laboratorium/340-jak-stworzyc-atrakcyjna-karte-produktu-w-prestashop-gotowe-narzedzie.html">Jak stworzyć atrakcyjną kartę produktu w Prestashop — gotowe narzędzie</a></li>
  <li>Author: <a href="https://www.designcart.pl/pawel-nosko.html">Paweł Nosko</a></li>
  <li>Website: <a href="https://www.designcart.pl">www.designcart.pl</a></li>
  <li>Issues / feedback: use GitHub Issues on this repo</li>
</ul>
