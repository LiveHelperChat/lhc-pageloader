<?php
$plLanguage = (string)erLhcoreClassModelUserSetting::getSetting('user_language', 'en_EN');
$plEnglish = (bool)preg_match('/^en([_-]|$)/i', $plLanguage);
$plStyles = erLhcorePageLoaderSettings::styles($plEnglish);
$plMessage = $options['message'];
if ($plEnglish && $plMessage === 'Caricamento in corso…') { $plMessage = 'Loading…'; }
$plText = $plEnglish ? array('title'=>'Page loader','saved'=>'Settings saved.','enabled'=>'Show loader','style'=>'Loader type','color'=>'Color','opacity'=>'Background opacity (10–95%)','close'=>'Show “Close” after (seconds)','message'=>'Message (optional)','placeholder'=>'Leave empty to show only the animation.','preview'=>'Preview','restore'=>'Restore default','save'=>'Save') : array('title'=>'Loader di pagina','saved'=>'Impostazioni salvate.','enabled'=>'Mostra il loader','style'=>'Tipo di loader','color'=>'Colore','opacity'=>'Opacità dello sfondo (10–95%)','close'=>'Mostra “Chiudi” dopo (secondi)','message'=>'Messaggio (facoltativo)','placeholder'=>'Lascia vuoto per mostrare solo l’animazione.','preview'=>'Anteprima','restore'=>'Ripristina predefinito','save'=>'Salva');
?>
<h1><?php echo htmlspecialchars($plText['title'])?></h1>

<?php if (isset($updated)) : ?><div class="alert alert-success"><?php echo htmlspecialchars($plText['saved'])?></div><?php endif; ?>

<form action="<?php echo erLhcoreClassDesign::baseurl('pageloader/settings')?>" method="post" style="max-width:32rem">
    <?php include(erLhcoreClassDesign::designtpl('lhkernel/csfr_token.tpl.php'));?>

    <label class="mb-3 d-block"><input type="checkbox" name="enabled" value="1" <?php if ($options['enabled']) : ?>checked<?php endif; ?>> <?php echo htmlspecialchars($plText['enabled'])?></label>

    <label class="form-label d-block"><?php echo htmlspecialchars($plText['style'])?>
        <select class="form-select" name="style" id="pl-style">
            <?php foreach ($plStyles as $key => $name) : ?>
                <option value="<?php echo $key?>" <?php if ($options['style'] == $key) : ?>selected<?php endif; ?>><?php echo htmlspecialchars($name)?></option>
            <?php endforeach; ?>
        </select>
    </label>

    <label class="form-label d-block"><?php echo htmlspecialchars($plText['color'])?>
        <input class="form-control form-control-color" type="color" name="color" id="pl-color" value="<?php echo htmlspecialchars($options['color'])?>">
    </label>

    <label class="form-label d-block"><?php echo htmlspecialchars($plText['opacity'])?>
        <input class="form-control" type="number" min="10" max="95" name="opacity" id="pl-opacity" value="<?php echo (int)$options['opacity']?>">
    </label>

    <label class="form-label d-block"><?php echo htmlspecialchars($plText['close'])?>
        <input class="form-control" type="number" min="5" max="600" name="close_after" value="<?php echo (int)$options['close_after']?>">
    </label>

    <label class="form-label d-block"><?php echo htmlspecialchars($plText['message'])?>
        <input class="form-control" type="text" maxlength="100" name="message" id="pl-message" placeholder="<?php echo htmlspecialchars($plText['placeholder'])?>" value="<?php echo htmlspecialchars($plMessage)?>">
    </label>

    <button type="button" class="btn btn-secondary" id="pl-restore"><?php echo htmlspecialchars($plText['restore'])?></button>
    <button type="button" class="btn btn-secondary" id="pl-preview"><?php echo htmlspecialchars($plText['preview'])?></button>
    <input type="submit" class="btn btn-primary" name="StoreOptions" value="<?php echo htmlspecialchars($plText['save'])?>">
</form>

<script>
document.getElementById('pl-restore').addEventListener('click', function () {
    document.getElementById('pl-message').value = <?php echo json_encode($plEnglish ? 'Loading…' : 'Caricamento in corso…', JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT)?>;
});
document.getElementById('pl-preview').addEventListener('click', function () {
    var v = function (id) { return document.getElementById(id).value; };
    window.lhcPageLoader.preview({style: v('pl-style'), color: v('pl-color'), opacity: v('pl-opacity'), message: v('pl-message')});
});
</script>
