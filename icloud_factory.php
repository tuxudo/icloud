<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(Icloud_model::class, function (Faker\Generator $faker) {
    $tf = function () use ($faker) {
        return $faker->boolean(70) ? 'True' : 'False';
    };
    $dsid = (string) $faker->numberBetween(1000000001, 1999999999);

    return [
        'account_alternate_dsid' => $dsid,
        'account_description' => 'iCloud',
        'account_dsid' => $dsid,
        'account_id' => 'demo.user@example.invalid',
        'account_uuid' => $faker->uuid(),
        'beta' => 'False',
        'bookmarks_enabled' => $tf(),
        'calendar_enabled' => $tf(),
        'cloud_photo_enabled' => $tf(),
        'cloud_photo_only_keep_thumbnail' => 'False',
        'clouddesktop_declined_upgrade' => 'False',
        'clouddesktop_desktop_enabled' => $tf(),
        'clouddesktop_documents_enabled' => $tf(),
        'clouddesktop_drive_enabled' => $tf(),
        'clouddesktop_first_sync_down_complete' => 'True',
        'contacts_enabled' => $tf(),
        'display_name' => 'Demo User',
        'family_show_manage_family' => 'False',
        'find_my_mac_enabled' => $tf(),
        'is_managed_apple_id' => $faker->boolean(20) ? 'True' : 'False',
        'keychain_sync_enabled' => $tf(),
        'logged_in' => '1',
        'mail_and_notes_dot_mac_mail_supported' => 'True',
        'mail_and_notes_email_address' => 'demo.user@example.invalid',
        'mail_and_notes_enabled' => $tf(),
        'mail_and_notes_full_user_name' => 'Demo User',
        'mail_and_notes_username' => 'demo.user',
        'mobile_documents_enabled' => $tf(),
        'notes_enabled' => $tf(),
        'prefpath' => '/Users/demo/Library/Preferences',
        'primary_email_verified' => 'demo.user@example.invalid',
        'reminders_enabled' => $tf(),
        'shared_streams_enabled' => $tf(),
        'should_configure' => 'False',
        'siri_enabled' => $tf(),
        'imessage_syncing_enabled' => $tf(),
        'imessage_currently_syncing' => 'False',
        'home_enabled' => $tf(),
        'news_enabled' => $tf(),
        'stocks_enabled' => $tf(),
        'private_relay_enabled' => $faker->boolean(30) ? 'True' : 'False',
        'wallet_enabled' => $tf(),
        'phonefacetime_enabled' => $tf(),
        'freeform_enabled' => $tf(),
    ];
});
