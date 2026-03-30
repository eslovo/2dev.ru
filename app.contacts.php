<?php
/**
 *  Global contacts
 */
$htmlContacts ='
<ul>
	<li><span>по электронке: </span><a class="noanimation" target="_blank" href="'.MAILTO.EMAIL_ENCODED.'">'.EMAIL_ENCODED.'</a></li>
	<li><span>по телефону: </span><a class="noanimation" target="_blank" href="tel:'.PHONE_ENCODED.'" target="_blank" class="noanimation">'.PHONE2_ENCODED.'</a></li>
	<li><span>личная встреча: </span><a class="noanimation" target="_blank" href="https://yandex.ru/maps/-/C6QWaWpk">Лермонтовский пр., 7А</a></li>
</ul>';

$address[]= array(
	'СПБ' => array(
		'city' => 'Санкт-Петербург',
		'index' => '190121',
		'bz-center' => 'ДЦ "Лермонтовский"',
		'street' => 'Лермонтовский пр., дом 7А',
		'phone' => '+7 (812) 981-71-35',
		'phoneLink' => '+78129817135',
		'email' => 'info.spb@2dev.ru',
		'emailLink' => 'mailto:info.spb@2dev.ru',
		'emailCoded' => '&#x69;&#x6E;&#x66;&#x6F;&#x2E;&#x73;&#x70;&#x62;&#x40;&#x32;&#x64;&#x65;&#x76;&#x2E;&#x72;&#x75',
		'emailLinkCoded' => '&#x6D;&#x61;&#x69;&#x6C;&#x74;&#x6F;&#x3A;&#x69;&#x6E;&#x66;&#x6F;&#x2E;&#x73;&#x70;&#x62;&#x40;&#x32;&#x64;&#x65;&#x76;&#x2E;&#x72;&#x75;',
		'yaMap' => 'https://api-maps.yandex.ru/services/constructor/1.0/js/?sid=6INk6NtXmYLKvH9BhWoitfPfbGG0dSGK&amp;width=100%25&amp;height=400&amp;lang=ru_RU&amp;sourceType=constructor&amp;scroll=true',
		'yaMapLink' => 'https://yandex.ru/maps/?um=constructor%3A6INk6NtXmYLKvH9BhWoitfPfbGG0dSGK&source=constructorLink'
		),
	'МСК' => array(
		'city' => 'Москва',
		'index' => '109012',
		'bz-center' => 'ДЦ "Славянский"',
		'street' => 'ул. Никольская, дом 17, стр 1',
		'phone' => '+7 (499) 391-80-07',
		'phoneLink' => '+74993918007',
		'email' => 'info.msk@2dev.ru',
		'emailLink' => 'mailto:info.msk@2dev.ru',
		'emailCoded' => '&#x69;&#x6E;&#x66;&#x6F;&#x2E;&#x6D;&#x73;&#x6B;&#x40;&#x32;&#x64;&#x65;&#x76;&#x2E;&#x72;&#x75;',
		'emailLinkCoded' => '&#x6D;&#x61;&#x69;&#x6C;&#x74;&#x6F;&#x3A;&#x69;&#x6E;&#x66;&#x6F;&#x2E;&#x6D;&#x73;&#x6B;&#x40;&#x32;&#x64;&#x65;&#x76;&#x2E;&#x72;&#x75;',
		'yaMap' => 'https://api-maps.yandex.ru/services/constructor/1.0/js/?um=constructor%3A825528d5c7e57926ad7b896f3a4a10a432b2cec7135d388452b0c190d515f7e9&amp;width=100%25&amp;height=400&amp;lang=ru_RU&amp;scroll=true',
		'yaMapLink' => 'https://yandex.ru/maps/?um=constructor%3A825528d5c7e57926ad7b896f3a4a10a432b2cec7135d388452b0c190d515f7e9&source=constructorLink'
		)
	);