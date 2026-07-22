<div class="panel dc-ut-panel">
  <div class="panel-heading">
    <i class="material-icons">view_day</i> Ustawienia Accordion
  </div>

  <form method="post" action="{$dc_ut_current|escape:'htmlall':'UTF-8'}&configure={$dc_ut_module_name|escape:'htmlall':'UTF-8'}&section=accordion" class="dc-ut-form">
    <input type="hidden" name="token" value="{$dc_ut_token|escape:'htmlall':'UTF-8'}">
    <input type="hidden" name="section" value="accordion">

    <div class="dc-ut-grid-settings">
      <div class="dc-ut-field">
        <label>Tło header</label>
        <input type="color" class="form-control dc-ut-color" name="acc_header_bg" value="{$dc_ut_settings.acc_header_bg|escape:'htmlall':'UTF-8'}">
      </div>
      <div class="dc-ut-field">
        <label>Border header</label>
        <input type="color" class="form-control dc-ut-color" name="acc_header_border" value="{$dc_ut_settings.acc_header_border|escape:'htmlall':'UTF-8'}">
      </div>
      <div class="dc-ut-field">
        <label>Tło body</label>
        <input type="color" class="form-control dc-ut-color" name="acc_body_bg" value="{$dc_ut_settings.acc_body_bg|escape:'htmlall':'UTF-8'}">
      </div>
      <div class="dc-ut-field">
        <label>Border body</label>
        <input type="color" class="form-control dc-ut-color" name="acc_body_border" value="{$dc_ut_settings.acc_body_border|escape:'htmlall':'UTF-8'}">
      </div>
      <div class="dc-ut-field">
        <label>Border radius (px)</label>
        <input type="number" class="form-control" name="acc_border_radius" min="0" max="40" value="{$dc_ut_settings.acc_border_radius|intval}">
      </div>
    </div>

    <div class="dc-ut-grid-settings dc-ut-check-grid">
      <div class="dc-ut-field dc-ut-checkbox-field">
        <label>
          <input type="checkbox" name="acc_single_open" value="1" {if $dc_ut_settings.acc_single_open}checked{/if}>
          Rozwinięcie jednej harmonijki zwija pozostałe
        </label>
      </div>
      <div class="dc-ut-field dc-ut-checkbox-field">
        <label>
          <input type="checkbox" name="acc_first_open" value="1" {if $dc_ut_settings.acc_first_open}checked{/if}>
          Pierwsza harmonijka domyślnie rozwinięta
        </label>
      </div>
    </div>

    {assign var=typoLabels value=['acc_header' => 'Typography header', 'acc_body' => 'Typography body']}

    <div class="dc-ut-typography-sections">
      {foreach from=$typoLabels key=typoKey item=typoLabel}
        <div class="dc-ut-typo-card">
          <h4>{$typoLabel|escape:'htmlall':'UTF-8'}</h4>
          <div class="dc-ut-grid-settings">
            <div class="dc-ut-field">
              <label>Wielkość czcionki (px)</label>
              <input class="form-control" type="number" min="10" max="72" name="{$typoKey|escape:'htmlall':'UTF-8'}_font_size" value="{$dc_ut_settings.typography[$typoKey].font_size|intval}">
            </div>
            <div class="dc-ut-field">
              <label>Grubość czcionki</label>
              <input class="form-control" type="number" min="100" max="900" step="100" name="{$typoKey|escape:'htmlall':'UTF-8'}_font_weight" value="{$dc_ut_settings.typography[$typoKey].font_weight|intval}">
            </div>
            <div class="dc-ut-field">
              <label>Kolor</label>
              <input class="form-control dc-ut-color" type="color" name="{$typoKey|escape:'htmlall':'UTF-8'}_color" value="{$dc_ut_settings.typography[$typoKey].color|escape:'htmlall':'UTF-8'}">
            </div>
            <div class="dc-ut-field">
              <label>Wyrównanie</label>
              <select class="form-control" name="{$typoKey|escape:'htmlall':'UTF-8'}_align">
                <option value="left" {if $dc_ut_settings.typography[$typoKey].align === 'left'}selected{/if}>Do lewej</option>
                <option value="center" {if $dc_ut_settings.typography[$typoKey].align === 'center'}selected{/if}>Do środka</option>
                <option value="right" {if $dc_ut_settings.typography[$typoKey].align === 'right'}selected{/if}>Do prawej</option>
              </select>
            </div>
            <div class="dc-ut-field dc-ut-checkbox-field">
              <label>
                <input type="checkbox" name="{$typoKey|escape:'htmlall':'UTF-8'}_uppercase" value="1" {if $dc_ut_settings.typography[$typoKey].uppercase}checked{/if}>
                Uppercase
              </label>
            </div>
          </div>
        </div>
      {/foreach}
    </div>

    <div class="dc-ut-actions">
      <button type="submit" name="submitDcUtSaveSettings" class="btn btn-primary">
        <i class="material-icons">check_circle</i> Zapisz ustawienia
      </button>
    </div>
  </form>
</div>
