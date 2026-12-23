<?php if (erLhcoreClassUser::instance()->hasAccessTo('lhpageloader', 'configure')) : ?>
<div role="tabpanel" class="tab-pane" id="pageloader">
    <?php
    include_once 'extension/pageloader/classes/pageloadersettings.php';
    $plSettingsTemplate = erLhcoreClassTemplate::getInstance('lhpageloader/settings.tpl.php');
    $plSettingsTemplate->set('options', erLhcorePageLoaderSettings::get());
    echo $plSettingsTemplate->fetch();
    ?>
</div>
<?php endif; ?>
