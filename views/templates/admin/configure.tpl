<div class="dc-ut-admin">
  <div class="dc-ut-header">
    <h2>Design Cart Utilities</h2>
    <p>Shortcode-based UI components: Tabs, Accordions, Featured boxes.</p>
  </div>

  <div class="dc-ut-tiles">
    <a class="dc-ut-tile{if $dc_ut_current_section === 'tab'} is-active{/if}" href="{$dc_ut_current|escape:'htmlall':'UTF-8'}&configure={$dc_ut_module_name|escape:'htmlall':'UTF-8'}&section=tab">
      <i class="material-icons">tab</i>
      <span>Tab</span>
    </a>
    <a class="dc-ut-tile{if $dc_ut_current_section === 'accordion'} is-active{/if}" href="{$dc_ut_current|escape:'htmlall':'UTF-8'}&configure={$dc_ut_module_name|escape:'htmlall':'UTF-8'}&section=accordion">
      <i class="material-icons">view_day</i>
      <span>Accordion</span>
    </a>
    <a class="dc-ut-tile{if $dc_ut_current_section === 'featureds'} is-active{/if}" href="{$dc_ut_current|escape:'htmlall':'UTF-8'}&configure={$dc_ut_module_name|escape:'htmlall':'UTF-8'}&section=featureds">
      <i class="material-icons">dashboard</i>
      <span>Featureds</span>
    </a>
    <a class="dc-ut-tile{if $dc_ut_current_section === 'docs'} is-active{/if}" href="{$dc_ut_current|escape:'htmlall':'UTF-8'}&configure={$dc_ut_module_name|escape:'htmlall':'UTF-8'}&section=docs">
      <i class="material-icons">menu_book</i>
      <span>Dokumentacja</span>
    </a>
  </div>

  {if $dc_ut_current_section === 'tab'}
    {include file="module:dc_utilities/views/templates/admin/partials/settings_tab.tpl"}
  {elseif $dc_ut_current_section === 'accordion'}
    {include file="module:dc_utilities/views/templates/admin/partials/settings_accordion.tpl"}
  {elseif $dc_ut_current_section === 'featureds'}
    {include file="module:dc_utilities/views/templates/admin/partials/settings_featureds.tpl"}
  {elseif $dc_ut_current_section === 'docs'}
    {include file="module:dc_utilities/views/templates/admin/partials/docs.tpl"}
  {else}
    {include file="module:dc_utilities/views/templates/admin/partials/settings_tab.tpl"}
  {/if}
</div>
