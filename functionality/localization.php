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
		'Products' => 'Оборудование',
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
		'What a chip is' => 'Что такое чип',
		'How chips are made' => 'Как делают чипы',
		'Why nanometers matter' => 'Почему нанометры важны',
		'Moore’s law today' => 'Закон Мура сегодня',
		'An integrated circuit is a network of transistors and passive elements formed in and on a single-crystal silicon. The transistor is the switch; enough of them create logic and memory. The structure is built by repeating deposition, lithography, etching, and heat treatment across the wafer. A modern die packs tens of billions of switches into a few square centimeters.' => 'Интегральная схема — это сеть транзисторов и элементов, сформированных в срезе кремния и на нём. Транзистор — это переключатель; соберите их вместе, и вы получите логику и память. Структура строится путём повторения осаждения, литографии, травления и термообработки по всей пластине сразу. Современный кристалл вмещает десятки миллиардов таких переключателей на нескольких сантиметрах.',
		'A wafer enters the fab bare and leaves carrying hundreds of finished dies. Between those points lie epitaxy, deposition, lithography, etching, doping, annealing, planarization and cleaning — each repeated for every layer. An advanced device takes 500 to 1,000 steps to complete and the wafer travels tens of kilometers inside the fab before diced.' => 'Пластина попадает на фабрику голой, а покидает её, неся сотни готовых кристаллов. Между этими точками лежат эпитаксия, осаждение, литография, травление, легирование, отжиг, планаризация и очистка — каждая операция повторяется для каждого слоя. Передовое устройство требует от 500 до 1000 отдельных операций, и пластина преодолевает десятки километров внутри фабрики, прежде чем её разрежут.',
		'Printed features are smaller than the wavelength of visible light: a transistor gate is a few dozen atoms across, while a human hair is 100,000 nm wide. At that scale, one particle, a fraction of a degree of drift, or a nanometer of misalignment turns a working die into scrap. Metrology is part of the process, and equipment is specified by how little it drifts rather than by how fast it runs.' => 'Печатаемые элементы меньше длины волны видимого света: затвор транзистора — это несколько десятков атомов в поперечнике, тогда как человеческий волос имеет ширину 100 тыс. нм. В таком масштабе одна частица, доли градуса дрейфа или нанометр несовмещения превращают рабочий кристалл в брак. Метрология — часть процесса, а оборудование характеризуется тем, насколько мало оно дрейфует, а не тем, насколько быстро работает.',
		'In 1965, Gordon Moore noticed that transistor counts per chip were doubling every year, and the industry has tracked that curve ever since. Geometric shrink is slowing, so density now also comes from new architectures, materials, and stacking: 3D integration, GaN & SiC power devices, advanced packaging. Being first with a denser generation has always paid for the chipmakers.' => 'В 1965 году Гордон Мур предсказал регулярное удвоение числа транзисторов на чипе. Полвека индустрия шла по этому тренду, но чистое геометрическое масштабирование исчерпало себя. Теперь производительность улучшают иначе — трёхмерной интеграцией, компоновкой, новыми технологиями и материалами (GaN, SiC). Лидерство в новых поколениях по-прежнему окупается, однако цена разработки и риск ошибки выросли.',
		'Microchips are the smallest structures humanity makes in volume — and the foundation of everything from a phone to a power grid. Here is what a chip is, how it is built layer by layer, and where our equipment fits into that flow.' => 'Интегральные схемы (чипы) — это самые маленькие структуры, которые массово производит человечество, и основа всего: от смартфона до энергосистемы. Что такое чип, как он создается слой за слоем и как наше оборудование встроено в него?',
		'A single die holds billions of transistors, formed through hundreds of steps on a wafer under a millimetre thick. Each step is spans the wafer with nanometre accuracy and needs dedicated equipment, process control and metrology.' => 'Один кристалл содержит десятки миллиардов транзисторов, сформированных за несколько сотен последовательных операций на пластине толщиной менее миллиметра. Каждая операция повторяется по всей пластине с нанометровой точностью.',
		'Chips are classified in two ways: by what they do and by the circuitry inside them. By circuitry, a chip is analogue, digital, or mixed-signal. Digital circuits work with binary levels; analogue circuits handle continuous signals using resistors, capacitors, and inductors. By function, the main families are logic, memory, application-specific circuits (ASIC), and systems-on-chip (SoC), which combine analogue and digital blocks on one die. Power and RF devices on GaN and SiC form a class of their own — built on dedicated equipment and judged by breakdown voltage and thermal behaviour rather than by transistor count.' => 'Чипы классифицируются двумя способами: по тому, что они делают, и по схемотехнике внутри них. По схемотехнике чип бывает аналоговым, цифровым или смешанным. Цифровые схемы работают с бинарными уровнями; аналоговые схемы обрабатывают непрерывные сигналы с помощью резисторов, конденсаторов и индуктивностей. По функциям основные семейства — это логика, память, специализированные схемы и системы на кристалле, которые объединяют аналоговые и цифровые блоки на одном кристалле. Силовые и ВЧ-приборы на GaN и SiC образуют отдельный класс — они создаются на специализированном оборудовании и оцениваются по пробивному напряжению и тепловому поведению.',
		'Manufacturing is a cycle repeated for every layer: deposit a&nbsp;film, print the pattern, etch it, clean, planarize, then measure. An advanced device stacks up to a hundred layers, each aligned to the one beneath it within a few nanometers. Several hundred steps and about three months separate a bare wafer from packaged chips — so yield depends less on any single tool than on how tightly the whole sequence is held. That is why metrology and inspection sit between the process steps rather than after them, and why a fab is kept thousands of times cleaner than outside air.' => 'Производство — это цикл, повторяемый для каждого слоя: осадить плёнку, напечатать рисунок, протравить, очистить, планаризировать, затем измерить. Передовое устройство насчитывает до ста слоёв, каждый из которых совмещён с нижележащим с точностью до нескольких нанометров. Несколько сотен операций и около трёх месяцев отделяют голую пластину от упакованных чипов — поэтому выход годных зависит не столько от отдельного инструмента, сколько от того, насколько строго выдержана вся последовательность. Именно поэтому метрология и инспекция находятся между этапами процесса, а не после них, и поэтому фабрика содержится в тысячи раз чище наружного воздуха.',
		'Every day at N-tronica, we create tools that enable the production of the chips powering our world. From large-scale manufacturing to advanced R&D, our work helps accelerate innovation and bring new technologies to life faster. We take pride in contributing to devices that are faster, smarter, and more efficient.' => 'Каждый день в Нанотронике мы создаём оборудование для производства микросхем, на которых работает современный мир. От массового производства до передовых исследований — наша работа помогает ускорять разработку и внедрение новых технологий. Мы гордимся своим вкладом в создание более быстрых, интеллектуальных и эффективных устройств.',
		'We design and manufacture etching, deposition, and epitaxy tools— key elements in the semiconductor production process.' => 'Мы разрабатываем и производим установки травления, осаждения и эпитаксии — оборудование для ключевых этапов производства полупроводников.',
		'At the same time, we are growing into chemical mechanical planarization, metrology, and analytics to offer a broader and more integrated set of solutions.' => 'Одновременно мы развиваем направления химико-механической планаризации, метрологии и аналитики, чтобы предложить более широкий и комплексный набор решений.',
		'We are a team of passionate individuals dedicated to advancing the remarkable world of semiconductors. Our people bring experience from every angle — not only as developers, engineers, and constructors, but also as technologists and highly qualified equipment users.' => 'Наша команда стремится развивать технологии полупроводников. Мы объединяем опыт разработчиков, инженеров, конструкторов, технологов и специалистов по эксплуатации оборудования.',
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
