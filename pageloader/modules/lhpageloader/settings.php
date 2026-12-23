<?php

include_once 'extension/pageloader/classes/pageloadersettings.php';

$tpl = erLhcoreClassTemplate::getInstance('lhpageloader/settings.tpl.php');

if (isset($_POST['StoreOptions'])) {
    if (!isset($_POST['csfr_token']) || !$currentUser->validateCSFRToken($_POST['csfr_token'])) {
        erLhcoreClassModule::redirect('pageloader/settings');
        exit;
    }
    erLhcorePageLoaderSettings::save($_POST);
    erConfigClassLhCacheConfig::getInstance()->expireCache(true);
    $tpl->set('updated', true);
}

$tpl->set('options', erLhcorePageLoaderSettings::get());

$Result['content'] = $tpl->fetch();
$plEnglish = (bool)preg_match('/^en([_-]|$)/i', (string)erLhcoreClassModelUserSetting::getSetting('user_language', 'en_EN'));
$Result['path'] = array(
    array(
        'url' => erLhcoreClassDesign::baseurl('system/configuration'),
        'title' => erTranslationClassLhTranslation::getInstance()->getTranslation('system/settings', 'System configuration')
    ),
    array('title' => $plEnglish ? 'Page loader' : 'Loader di pagina')
);
