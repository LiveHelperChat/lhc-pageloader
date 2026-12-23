<?php

class erLhcorePageLoaderSettings
{
    const KEY = 'pageloader_options';

    public static function styles($english = false)
    {
        if ($english) {
            return array(
                'spinner' => 'Spinner',
                'dots'    => 'Three dots',
                'bar'     => 'Progress bar',
                'pulse'   => 'Pulsing circle',
            );
        }
        return array(
            'spinner' => 'Anello rotante',
            'dots'    => 'Tre punti',
            'bar'     => 'Barra di avanzamento',
            'pulse'   => 'Cerchio pulsante',
        );
    }

    public static function defaults()
    {
        return array(
            'enabled'     => 1,
            'style'       => 'spinner',
            'color'       => '#2f80ed',
            'opacity'     => 60,
            'close_after' => 120,
            'message'     => '',
        );
    }

    public static function get()
    {
        $record = erLhcoreClassModelChatConfig::fetch(self::KEY);
        $data = $record->identifier === self::KEY ? (array)$record->data : array();
        return array_merge(self::defaults(), $data);
    }

    public static function save(array $input)
    {
        $d = self::defaults();
        $style = isset($input['style']) ? (string)$input['style'] : '';
        $color = isset($input['color']) ? (string)$input['color'] : '';
        $message = isset($input['message']) ? trim(strip_tags((string)$input['message'])) : '';

        $data = array(
            'enabled'     => empty($input['enabled']) ? 0 : 1,
            'style'       => array_key_exists($style, self::styles()) ? $style : $d['style'],
            'color'       => preg_match('/^#[0-9a-fA-F]{6}$/', $color) ? $color : $d['color'],
            'opacity'     => max(10, min(95, (int)(isset($input['opacity']) ? $input['opacity'] : $d['opacity']))),
            'close_after' => max(5, min(600, (int)(isset($input['close_after']) ? $input['close_after'] : $d['close_after']))),
            'message'     => mb_substr($message, 0, 100),
        );

        $record = erLhcoreClassModelChatConfig::fetch(self::KEY);
        $record->identifier = self::KEY;
        $record->type = 0;
        $record->hidden = 1;
        $record->explain = '';
        $record->value = serialize($data);
        $record->saveThis();

        return $data;
    }
}
