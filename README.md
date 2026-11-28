iCloud Module
==============

Gets data about iCloud accounts that are on the clients.

On macOS 27 and later, `MobileMeAccounts.plist` is often absent. Some upgraded Macs still have a leftover copy without an `Accounts` array. The client script uses that plist when it still contains accounts, otherwise each user's `Library/Accounts/Accounts4.sqlite` (enabled dataclasses and account properties) plus the existing Finder / Photos / Messages / Siri preference files.

Accounts4 dataclass names that differ from MobileMe service names: `Shoebox` → Wallet, `Boards` → Freeform, `PhoneFaceTime` → FaceTime/Phone, `CloudPhotos` (and `Photos`) → iCloud Photos.

Table Schema
---

* account_alternate_dsid - VARCHAR(255) - Account alternate DS ID
* account_description - VARCHAR(255) - Description of account
* account_dsid - INT(11) - Account ID number
* account_id - VARCHAR(255) - Account username
* account_uuid - VARCHAR(255) - Account UUID
* beta - BOOLEAN - iCloud Beta
* bookmarks_enabled - BOOLEAN - Bookmarks enabled
* calendar_enabled - BOOLEAN - Calendar enabled
* cloud_photo_enabled - BOOLEAN - iCloud Photo Library enabled
* cloud_photo_only_keep_thumbnail - BOOLEAN - iCloud Photo Library optimize photos
* clouddesktop_declined_upgrade - BOOLEAN - User declined to upgrade to iCloud Desktop/Documents
* clouddesktop_desktop_enabled - BOOLEAN - iCloud Desktop enabled
* clouddesktop_documents_enabled - BOOLEAN - iCloud Documents enabled
* clouddesktop_drive_enabled - BOOLEAN - iCloud Drive enabled
* clouddesktop_first_sync_down_complete - BOOLEAN - iCloud Drive first sync down complete
* contacts_enabled - BOOLEAN - Contacts enabled
* display_name - VARCHAR(255) - iCloud user's name
* family_show_manage_family - BOOLEAN - Show Manage Family button
* find_my_mac_enabled - BOOLEAN - Find My Mac enabled
* is_managed_apple_id - BOOLEAN - Is managed Apple ID
* keychain_sync_enabled - BOOLEAN - Keychain Sync enabled
* logged_in - BOOLEAN - Is currently logged in and using services
* mail_and_notes_dot_mac_mail_supported - BOOLEAN - Mail supports dot Mac accounts
* mail_and_notes_email_address - VARCHAR(255) - iCloud Mail email address
* mail_and_notes_enabled - BOOLEAN - Mail enabled
* mail_and_notes_full_user_name - VARCHAR(255) - iCloud Mail sender name
* mail_and_notes_username - VARCHAR(255) -  iCloud Mail username
* mobile_documents_enabled - BOOLEAN - Mobile Documents/iCloud Drive enabled
* notes_enabled - BOOLEAN - Notes enabled
* prefpath - VARCHAR(255) - User's home folder name/location
* primary_email_verified - BOOLEAN - Primary email address verified
* reminders_enabled - BOOLEAN - Reminders enabled
* shared_streams_enabled - BOOLEAN - Shared Photo Streams enabled
* should_configure - BOOLEAN - Should configure account
* siri_enabled - BOOLEAN - Siri enabled
* imessage_syncing_enabled - BOOLEAN - Messages in iCloud enabled
* imessage_currently_syncing - BOOLEAN - Messages in iCloud currently syncing
* home_enabled - BOOLEAN - If Homes are in iCloud
* news_enabled - BOOLEAN - If News is synced with iCloud
* stocks_enabled - BOOLEAN - Stocks stored in iCloud
* private_relay_enabled - BOOLEAN - iCloud Private Relay enabled (macOS 12+)
* wallet_enabled - BOOLEAN - iCloud Wallet sync enabled
* phonefacetime_enabled - BOOLEAN - iCloud Facetime/phone sync enabled
* freeform_enabled - BOOLEAN - iCloud Freeform sync enabled