<?php

return array(
    'icon' => 'fa-circle-check',
    'client_tabs' => array(
        'apple-software' => array(
            'view' => 'install_history_tab',
            'view_vars' => array('apple'=> 1),
            'i18n' => 'installhistory.apple_software',
            'badge' => 'history-cnt-1',
            'icon' => 'fa-circle-check',
          ),
        'third-party-software' => array(
            'view' => 'install_history_tab',
            'view_vars' => array('apple'=> 0),
            'i18n' => 'installhistory.third_party_software',
            'badge' => 'history-cnt-0',
            'icon' => 'fa-align-justify',
          ),
    ),
);
