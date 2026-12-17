/**
 * Theme frontend entry (ntronica).
 */
import { CookieNotice } from "./modules/cookieNotice.js";
import { FormController } from "./modules/formController.js";
import { Microchips } from "./modules/microchips.js";
import { PageHero } from "./modules/pageHero.js";
import { SearchForm } from "./modules/searchForm.js";
import { ShareArticle } from "./modules/shareArticle.js";
import { SiteMenu } from "./modules/siteMenu.js";
import { Slider } from "./modules/sliders.js";
import { initProductSpecPairs } from "./modules/productSpecs.js";
import { ProductTagline } from "./modules/productTagline.js";

const components = {
	".product__tagline": ProductTagline,
	".tech-microchips": Microchips,
	".sidebar": SiteMenu,
	".page-hero": PageHero,
	".news-article__share": ShareArticle,
	".search-form": SearchForm,
	".wpcf7 form": FormController,
};

// A page-specific widget failure must not prevent the consent check.
document.addEventListener("DOMContentLoaded", () => {
	const notice = document.querySelector(".cookie-notice");
	if (notice) new CookieNotice(notice);
});

document.addEventListener("DOMContentLoaded", () => {
	if (typeof Fancybox !== "undefined") {
		Fancybox.bind(".product [data-fancybox]", {
			l10n: window.ntronicaI18n?.fancybox || {},
		});
	}

	Slider.init();
	document.querySelectorAll(".product-specs__pairs").forEach(initProductSpecPairs);

	for (const [selector, Component] of Object.entries(components)) {
		document.querySelectorAll(selector).forEach((el) => new Component(el));
	}
});
