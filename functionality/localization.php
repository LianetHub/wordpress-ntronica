<?php

/** Language helpers shared by templates and frontend controls. */
function ntronica_current_language()
{
	$language = apply_filters('wpml_current_language', null);
	if (! is_string($language) || '' === $language) {
		$language = substr(get_locale(), 0, 2);
	}
	return 'ru' === $language ? 'ru' : 'en';
}

add_filter('body_class', function ($classes) {
	$classes[] = 'lang-' . ntronica_current_language();
	return $classes;
});

function ntronica_ui_text($english)
{
	if ('ru' !== ntronica_current_language()) {
		return $english;
	}
	static $translations = array(
		'Move up' => 'Переместить вверх',
		'Move down' => 'Переместить вниз',
		'Move left' => 'Переместить влево',
		'Move right' => 'Переместить вправо',
		'Zoom in' => 'Увеличить',
		'Zoom out' => 'Уменьшить',
		'Rotate counterclockwise' => 'Повернуть против часовой стрелки',
		'Rotate clockwise' => 'Повернуть по часовой стрелке',
		'Flip horizontally' => 'Отразить по горизонтали',
		'Flip vertically' => 'Отразить по вертикали',
		'Fit horizontally' => 'Вписать по ширине',
		'Fit vertically' => 'Вписать по высоте',
		'Reset' => 'Сбросить',
		'Toggle fullscreen' => 'Полноэкранный режим',
		'Go to slide #%d' => 'Перейти к слайду №%d',
		'It may require more than one hundred tools to produce a single modern chip. Our goal is to cover at least half of those tools — whether you are performing research & development or running mass production. We are currently present across multiple stages of chip production, such as etching and deposition, epitaxy, thermal operations, and Chemical Mechanical Planarization (CMP).' => 'Для производства одной современной микросхемы может потребоваться более сотни установок. Наша цель — обеспечить оборудование как минимум для половины этих операций, от исследований и разработок до массового производства. Мы работаем на нескольких этапах производства микросхем: травление, осаждение, эпитаксия, термическая обработка и химико-механическая планаризация (ХМП).',
		'It may require more than one hundred tools to produce a single modern chip. Our goal is to cover at least half of those tools — whether you are performing research & development or running mass production.' => 'Для производства одной современной микросхемы может потребоваться более сотни установок. Наша цель — обеспечить оборудование как минимум для половины этих операций, от исследований и разработок до массового производства.',
		'Previous media publications' => 'Предыдущие публикации в СМИ',
		'Next media publications' => 'Следующие публикации в СМИ',
		'Previous view' => 'Предыдущее изображение',
		'Next view' => 'Следующее изображение',
		'Previous: %s' => 'Предыдущие: %s',
		'Next: %s' => 'Следующие: %s',
		'Next' => 'Далее',
		'Previous' => 'Назад',
		'Error Loading Page' => 'Не удалось загрузить страницу',
		'RESULTS: ' => 'НАЙДЕНО: ',
		'Nothing found.' => 'Ничего не найдено.',
		'Results' => 'Результаты',
		'Sorry, we couldn’t find anything matching your search' => 'К сожалению, по вашему запросу ничего не найдено',
		'No products found in this category.' => 'В этой категории пока нет оборудования.',
		'Error 404' => 'Ошибка 404',
		'Sorry, we can’t find the page you are looking for. It may have been moved, deleted or the address may be incorrect' => 'Не удалось найти страницу. Возможно, она была перемещена или удалена, либо в адресе допущена ошибка.',
		'BACK TO HOMEPAGE' => 'НА ГЛАВНУЮ',
		'Front Page' => 'Главная',
		'Home' => 'Главная',
		'Hero' => 'Начало страницы',
		'About' => 'О компании',
		'About us' => 'О нас',
		'Company overview' => 'О компании',
		'Our goal' => 'Наша цель',
		'Company information' => 'Информация о компании',
		'Technology' => 'Технологии',
		'Technological processes' => 'Технологические процессы',
		'All about microchips' => 'О микроэлектронике',
		'Chip making processes' => 'Процессы производства микросхем',
		'Products' => 'Разработки',
		'Thin films equipment' => 'Оборудование для тонкоплёночных процессов',
		'Wet process equipment' => 'Оборудование для жидкостной обработки',
		'Process control' => 'Контроль технологических процессов',
		'News' => 'Новости',
		'Events & news' => 'События и новости',
		'Press releases' => 'Пресс-релизы',
		'Media publications' => 'Публикации в СМИ',
		'Mass media publications' => 'Публикации в СМИ',
		'Careers' => 'Карьера',
		'Our team' => 'Наша команда',
		'Open positions' => 'Открытые вакансии',
		'Immediate vacancies' => 'Открытые вакансии',
		'Contacts' => 'Контакты',
		'Contact us' => 'Связаться с нами',
		'CONTACT US' => 'СВЯЗАТЬСЯ С НАМИ',
		'Our representative' => 'Наше представительство',
		'Uncategorized' => 'Без категории',
		'Machine Characteristics' => 'Характеристики оборудования',
		'Parameter' => 'Параметр',
		'Process description' => 'Описание процесса',
		'TEAM' => 'КОМАНДА',
		'WORK EXPERIENCE' => 'ОПЫТ РАБОТЫ',
		'EDUCATION BACKGROUND' => 'ОБРАЗОВАНИЕ',
		'Responsibilities' => 'Обязанности',
		'Requirements' => 'Требования',
		'LEARN MORE' => 'ПОДРОБНЕЕ',
		'SHARE THIS ARTICLE' => 'ПОДЕЛИТЬСЯ СТАТЬЁЙ',
		'Share this article' => 'Поделиться статьёй',
		'Show more' => 'Показать больше',
		'Show less' => 'Свернуть',
		'Breadcrumb' => 'Навигационная цепочка',
		'Page navigation' => 'Навигация по странице',
		'About sections' => 'Разделы страницы о компании',
		'Technology sections' => 'Разделы страницы технологий',
		'Products sections' => 'Разделы страницы оборудования',
		'Careers sections' => 'Разделы страницы карьеры',
		'Contacts sections' => 'Разделы страницы контактов',
		'Sections: %s' => 'Разделы: %s',
		'Switch to %s' => 'Переключить язык на %s',
		'Previous machine' => 'Предыдущее оборудование',
		'Next machine' => 'Следующее оборудование',
		'Previous image' => 'Предыдущее изображение',
		'Next image' => 'Следующее изображение',
		'Previous news' => 'Предыдущие новости',
		'Next news' => 'Следующие новости',
		'Previous publications' => 'Предыдущие публикации',
		'Next publications' => 'Следующие публикации',
		'Laboratory equipment' => 'Лабораторное оборудование',
		'Engineer in a cleanroom suit operating laboratory equipment' => 'Инженер в защитном костюме работает с лабораторным оборудованием',
		'Laboratory technicians working at microscopes in a sterile facility' => 'Специалисты работают с микроскопами в чистом помещении',
		'Technicians in cleanroom suits in a semiconductor facility' => 'Специалисты в защитных костюмах на производстве полупроводников',
		'Map of N-tronica representative location' => 'Карта расположения представительства Нанотроники',
		'Key features:' => 'Ключевые особенности:',
		'We develop innovative equipment to enable the full cycle of microelectronics production and complex r&d activities' => 'Мы разрабатываем инновационное оборудование для полного цикла производства микроэлектроники и комплексных научных исследований',
		'Enter your name' => 'Введите ваше имя',
		'Enter a valid e-mail' => 'Введите корректный адрес электронной почты',
		'Enter a valid phone number' => 'Введите корректный номер телефона',
		'ADD FILE' => 'ДОБАВИТЬ ФАЙЛ',
		'REPLACE FILE' => 'ЗАМЕНИТЬ ФАЙЛ',
		'Remove item' => 'Удалить файл',
		'SENDING...' => 'ОТПРАВКА...',
		'Previous slide' => 'Предыдущий слайд',
		'Next slide' => 'Следующий слайд',
		'This is the first slide' => 'Это первый слайд',
		'This is the last slide' => 'Это последний слайд',
		'Go to slide {{index}}' => 'Перейти к слайду {{index}}',
		'Close' => 'Закрыть',
		'You can close this modal content with the ESC key' => 'Чтобы закрыть окно, нажмите Escape',
		'Something Went Wrong, Please Try Again Later' => 'Произошла ошибка. Попробуйте позже.',
		'Image Not Found' => 'Изображение не найдено',
		'HTML Element Not Found' => 'Содержимое не найдено',
		'Error Loading AJAX : Not Found' => 'Запрашиваемое содержимое не найдено',
		'Error Loading AJAX : Forbidden' => 'Нет доступа к запрашиваемому содержимому',
		'Toggle zoom level' => 'Изменить масштаб',
		'Toggle slideshow' => 'Запустить или остановить слайд-шоу',
		'Toggle full-screen mode' => 'Полноэкранный режим',
		'Toggle thumbnails' => 'Показать или скрыть миниатюры',
		'Download' => 'Скачать',
		'Mail' => 'Почта',
		'Eml' => 'Почта',
		'Tel' => 'Тел.',
		'Web' => 'Сайт',
		'Add' => 'Адрес',
		'Search' => 'Поиск',
		'Clear' => 'Очистить',
		'Privacy policy' => 'Политика конфиденциальности',
		'Terms of use' => 'Условия использования',
		'Copyright (c) 2025-2026' => '© 2025–2026',
		'Previous process' => 'Предыдущий процесс',
		'Next process' => 'Следующий процесс',
		'This site uses cookies to improve service.' => 'Этот сайт использует файлы cookie для улучшения работы.',
		'Click to agree, personalize your experience and make your future visit even better' => 'Вы можете принять все файлы cookie или настроить свои предпочтения.',
		'Manage cookies' => 'Настроить cookie',
		'Accept all' => 'Принять все',
		'Close cookie settings' => 'Закрыть настройки cookie',
		'Manage cookie preferences' => 'Настройки файлов cookie',
		'Configure cookie settings and confirm to save your settings. You can change consent at any time on our cookie consent page' => 'Выберите категории файлов cookie и подтвердите настройки. Вы можете изменить своё согласие в любое время в настройках cookie.',
		'Functional Cookies' => 'Функциональные cookie',
		'Performance Cookies' => 'Аналитические cookie',
		'Targeting Cookies' => 'Рекламные cookie',
		'Confirm' => 'Подтвердить',
		'These cookies enable the website to provide enhanced functionality and personalization. They may be set by us or third-party providers whose services we added to our pages. If you do not allow these cookies, some or all of these services may not function properly.' => 'Эти файлы cookie обеспечивают дополнительные функции и персонализацию сайта. Их можем устанавливать мы или сторонние поставщики сервисов, добавленных на наши страницы. Если вы отключите эти файлы cookie, некоторые сервисы могут работать некорректно.',
		'These cookies collect anonymous data about how visitors use our website. They help track visits and traffic sources, allowing us to measure and improve site performance. If you disable them, we won\'t know when you visited or be able to analyze how the website performs.' => 'Эти файлы cookie собирают анонимные данные об использовании сайта. Они помогают учитывать посещения и источники трафика, оценивать и улучшать работу сайта. Если вы их отключите, мы не сможем учитывать ваше посещение при анализе работы сайта.',
		'These cookies enable the website to provide enhanced functionality and personalization. They may be set by us or by third-party providers whose services are added to our pages. If you disable these cookies, some or all of these services may not function properly.' => 'Эти файлы cookie обеспечивают дополнительные функции и персонализацию сайта. Их можем устанавливать мы или сторонние поставщики сервисов, добавленных на наши страницы. Если вы отключите эти файлы cookie, некоторые сервисы могут работать некорректно.',
		'Necessary Cookies' => 'Обязательные cookie',
		'Cookie notice' => 'Уведомление о файлах cookie',
		'These cookies are necessary for the website to function and cannot be switched off. They are set in response to your actions, like preferences or logging in. You can block or alert them in your browser, but parts of the site may not work. They do not store personal data.' => 'Эти файлы cookie необходимы для работы сайта и не отключаются в его настройках. Они устанавливаются в ответ на ваши действия, например выбор настроек или вход в систему. Вы можете заблокировать их в браузере, но тогда некоторые функции сайта могут не работать. Они не хранят персональные данные.',
	);
	return $translations[$english] ?? $english;
}

// Keep WPML translations when present; supply Russian UI copy otherwise.
add_filter('gettext_ntronica', function ($translation, $text) {
	return $translation === $text ? ntronica_ui_text($text) : $translation;
}, 10, 2);

/** Labels used by JS components, from the same catalog as the PHP templates. */
function ntronica_frontend_translations()
{
	$labels = array(
		'form' => array(
			'nameError' => 'Enter your name', 'emailError' => 'Enter a valid e-mail',
			'phoneError' => 'Enter a valid phone number', 'addFile' => 'ADD FILE',
			'replaceFile' => 'REPLACE FILE', 'removeFile' => 'Remove item', 'sending' => 'SENDING...',
		),
		'swiper' => array(
			'prevSlideMessage' => 'Previous slide', 'nextSlideMessage' => 'Next slide',
			'firstSlideMessage' => 'This is the first slide', 'lastSlideMessage' => 'This is the last slide',
			'paginationBulletMessage' => 'Go to slide {{index}}',
		),
		'fancybox' => array(
			'PANUP' => 'Move up', 'PANDOWN' => 'Move down', 'PANLEFT' => 'Move left', 'PANRIGHT' => 'Move right',
			'ZOOMIN' => 'Zoom in', 'ZOOMOUT' => 'Zoom out', 'TOGGLEZOOM' => 'Toggle zoom level',
			'TOGGLE1TO1' => 'Toggle zoom level', 'ITERATEZOOM' => 'Toggle zoom level',
			'ROTATECCW' => 'Rotate counterclockwise', 'ROTATECW' => 'Rotate clockwise',
			'FLIPX' => 'Flip horizontally', 'FLIPY' => 'Flip vertically',
			'FITX' => 'Fit horizontally', 'FITY' => 'Fit vertically', 'RESET' => 'Reset',
			'TOGGLEFS' => 'Toggle fullscreen', 'GOTO' => 'Go to slide #%d',
			'CLOSE' => 'Close', 'NEXT' => 'Next', 'PREV' => 'Previous',
			'MODAL' => 'You can close this modal content with the ESC key',
			'ERROR' => 'Something Went Wrong, Please Try Again Later', 'IMAGE_ERROR' => 'Image Not Found',
			'ELEMENT_NOT_FOUND' => 'HTML Element Not Found', 'AJAX_NOT_FOUND' => 'Error Loading AJAX : Not Found',
			'AJAX_FORBIDDEN' => 'Error Loading AJAX : Forbidden', 'IFRAME_ERROR' => 'Error Loading Page',
			'TOGGLE_ZOOM' => 'Toggle zoom level', 'TOGGLE_THUMBS' => 'Toggle thumbnails',
			'TOGGLE_SLIDESHOW' => 'Toggle slideshow', 'TOGGLE_FULLSCREEN' => 'Toggle full-screen mode',
			'DOWNLOAD' => 'Download',
		),
	);
	return array_map(static function ($group) { return array_map('ntronica_ui_text', $group); }, $labels);
}

/** Resolve the translated page rather than appending an English slug to /ru/. */
function ntronica_page_url($slug)
{
	$page = get_page_by_path($slug);
	if ($page) {
		$id = apply_filters('wpml_object_id', $page->ID, 'page', true, ntronica_current_language());
		return get_permalink($id);
	}
	return home_url('/' . trim($slug, '/') . '/');
}
