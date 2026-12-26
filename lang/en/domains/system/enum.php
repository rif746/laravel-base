<?php

use App\Domains\System\Enums\LifecycleStatus;
use App\Domains\System\Enums\SystemSettingKey;

return [
    'lifecycle_status' => [
        LifecycleStatus::ACTIVE->value => 'Active',
        LifecycleStatus::INACTIVE->value => 'Inactive',
    ],
    'system_setting_key' => [
        SystemSettingKey::WEB_NAME->value => 'Website Name',
        SystemSettingKey::WEB_DESCRIPTION->value => 'Website Description',
        SystemSettingKey::WEB_LOGO->value => 'Website Logo',
        SystemSettingKey::WEB_FAVICON->value => 'Website Favicon',
        SystemSettingKey::WEB_PHONE->value => 'Website Phone',
        SystemSettingKey::WEB_EMAIL->value => 'Website Email',
        SystemSettingKey::WEB_ADDRESS->value => 'Website Address',
        SystemSettingKey::DEFAULT_LANGUAGE->value => 'Default Language',
        SystemSettingKey::TIMEZONE->value => 'Timezone',
        SystemSettingKey::GOOGLE_TAG_MANAGER_ID->value => 'Google Tag Manager ID',
        SystemSettingKey::GOOGLE_WEBMASTER_ID->value => 'Google Webmaster ID',
        SystemSettingKey::BING_WEBMASTER_ID->value => 'Bing Webmaster ID',
        SystemSettingKey::YANDEX_WEBMASTER_ID->value => 'Yandex Webmaster ID',
    ],
    'system_setting_key_options' => [
        'default_language' => [
            'en' => 'English',
            'id' => 'Indonesian',
        ],
        'timezone' => [
            'UTC' => 'UTC',
            'Asia/Jakarta' => 'Western Indonesia Time (Jakarta)',
            'Asia/Makassar' => 'Central Indonesia Time (Makassar)',
            'Asia/Jayapura' => 'Eastern Indonesia Time (Jayapura)',
        ],
        'boolean' => [
            'enabled' => 'Enabled',
            'disabled' => 'Disabled',
        ],
    ],
];
