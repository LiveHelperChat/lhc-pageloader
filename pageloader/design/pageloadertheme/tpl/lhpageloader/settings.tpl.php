<h1>Loader di pagina</h1>

<?php if (isset($updated)) : ?><div class="alert alert-success">Impostazioni salvate.</div><?php endif; ?>

<form action="<?php echo erLhcoreClassDesign::baseurl('pageloader/settings')?>" method="post" style="max-width:32rem">
    <?php include(erLhcoreClassDesign::designtpl('lhkernel/csfr_token.tpl.php'));?>

    <label class="mb-3 d-block"><input type="checkbox" name="enabled" value="1" <?php if ($options['enabled']) : ?>checked<?php endif; ?>> Mostra il loader</label>

    <label class="form-label d-block">Tipo di loader
        <select class="form-select" name="style" id="pl-style">
            <?php foreach (erLhcorePageLoaderSettings::styles() as $key => $name) : ?>
                <option value="<?php echo $key?>" <?php if ($options['style'] == $key) : ?>selected<?php endif; ?>><?php echo htmlspecialchars($name)?></option>
            <?php endforeach; ?>
        </select>
    </label>

    <label class="form-label d-block">Colore
        <input class="form-control form-control-color" type="color" name="color" id="pl-color" value="<?php echo htmlspecialchars($options['color'])?>">
    </label>

    <label class="form-label d-block">Opacità dello sfondo (10–95%)
        <input class="form-control" type="number" min="10" max="95" name="opacity" id="pl-opacity" value="<?php echo (int)$options['opacity']?>">
    </label>

    <label class="form-label d-block">Mostra “Chiudi” dopo (secondi)
        <input class="form-control" type="number" min="5" max="600" name="close_after" value="<?php echo (int)$options['close_after']?>">
    </label>

    <label class="form-label d-block">Messaggio
        <input class="form-control" type="text" maxlength="100" name="message" id="pl-message" value="<?php echo htmlspecialchars($options['message'])?>">
    </label>

    <button type="button" class="btn btn-secondary" id="pl-preview">Anteprima</button>
    <input type="submit" class="btn btn-primary" name="StoreOptions" value="Salva">
</form>

<script>
document.getElementById('pl-preview').addEventListener('click', function () {
    var v = function (id) { return document.getElementById(id).value; };
    window.lhcPageLoader.preview({style: v('pl-style'), color: v('pl-color'), opacity: v('pl-opacity'), message: v('pl-message')});
});
</script>
