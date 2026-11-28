<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(Installhistory_model::class, function (Faker\Generator $faker) {
    $packages = [
        ['Google Chrome', '131.0.6778.85', 'com.google.Chrome', 'installer'],
        ['Slack', '4.41.105', 'com.tinyspeck.slackmacgap', 'installer'],
        ['Zoom', '6.2.6', 'us.zoom.xos', 'installer'],
        ['Microsoft Office 365', '16.89', 'com.microsoft.office', 'installer'],
        ['CrowdStrike Falcon', '7.18.0', 'com.crowdstrike.falcon.Agent', 'installer'],
        ['Okta Verify', '9.27.0', 'com.okta.mobile', 'installer'],
        ['macOS Sequoia 15.2', '15.2', 'com.apple.pkg.update.os.15.2', 'softwareupdated'],
        ['Command Line Tools for Xcode', '16.2', 'com.apple.pkg.CLTools_Executables', 'installer'],
        ['Python 3', '3.12.7', 'org.python.Python.PythonFramework-3.12', 'installer'],
        ['Adobe Creative Cloud', '6.4.0', 'com.adobe.acc.AdobeCreativeCloud', 'installer'],
        ['FileMaker Pro 21', '21.0.2', 'com.filemaker.client.pro12', 'installer'],
        ['Managed Software Center', '6.6.5', 'com.googlecode.munki.ManagedSoftwareCenter', 'managedsoftwareupdate'],
        ['munkitools', '6.6.5', 'com.googlecode.munki.core', 'installer'],
        ['Security Update 2024-001', '15.2', 'com.apple.pkg.update.security', 'softwareupdated'],
        ['Rosetta 2', '14.0', 'com.apple.pkg.RosettaUpdateAuto', 'softwareupdated'],
    ];

    list($display, $version, $pkgId, $process) = $faker->randomElement($packages);

    return [
        'date' => $faker->dateTimeBetween('-18 months')->format('Y-m-d H:i:s'),
        'displayName' => $display,
        'displayVersion' => $version,
        'packageIdentifiers' => json_encode([$pkgId]),
        'processName' => $process,
    ];
});
