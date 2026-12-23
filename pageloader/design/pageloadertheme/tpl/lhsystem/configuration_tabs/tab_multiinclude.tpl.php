<?php if (erLhcoreClassUser::instance()->hasAccessTo('lhpageloader', 'configure')) : ?>
<?php $plEnglish = (bool)preg_match('/^en([_-]|$)/i', (string)erLhcoreClassModelUserSetting::getSetting('user_language', 'en_EN')); ?>
<li role="presentation" class="nav-item"><a class="nav-link" href="#pageloader" aria-controls="pageloader" role="tab" data-bs-toggle="tab"><?php echo $plEnglish ? 'Page loader' : 'Loader di pagina'?></a></li>
<?php endif; ?>
