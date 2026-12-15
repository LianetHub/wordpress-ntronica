const REDUCT_SCROLL_PX = 48;
const MIN_TITLE_MS = 150;

/** Page hero: Text → Title → Reduct, plus the homepage navbar reveal. */
export class PageHero {
	constructor(el) {
		this.initFontSteps(el);

		if (el.classList.contains("page-hero--home")) {
			this.initHomeNavbar(el);
		}
	}

	initFontSteps(hero) {
		let titleTimer = null;

		const update = () => {
			const y = window.scrollY;
			// A single wheel tick can cross both thresholds.
			if (y <= 0) {
				window.clearTimeout(titleTimer);
				titleTimer = null;
			} else if (hero.dataset.heroFont === "text") {
				titleTimer = window.setTimeout(() => {
					titleTimer = null;
					update();
				}, MIN_TITLE_MS);
			}

			const reduct = y >= REDUCT_SCROLL_PX && titleTimer === null;
			const font = y <= 0 ? "text" : reduct ? "reduct" : "title";
			if (hero.dataset.heroFont !== font) hero.dataset.heroFont = font;
		};

		update();
		window.addEventListener("scroll", update, { passive: true });
		window.addEventListener("pageshow", update);
	}

	initHomeNavbar(hero) {
		const navbar = document.querySelector(".sticky-navbar[data-reveal-after-hero]");
		if (!navbar) return;

		this.updateNavbar = () => {
			navbar.classList.toggle(
				"is-visible",
				hero.getBoundingClientRect().bottom <= 0,
			);
		};

		this.updateNavbar();
		window.addEventListener("scroll", this.updateNavbar, { passive: true });
		window.addEventListener("resize", this.updateNavbar);
		window.addEventListener("pageshow", this.updateNavbar);
		this.resizeObserver = new ResizeObserver(this.updateNavbar);
		this.resizeObserver.observe(hero);
	}
}
