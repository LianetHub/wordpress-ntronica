/** Keep short product taglines on at least two lines without changing ACF content. */
export class ProductTagline {
	constructor(el) {
		this.el = el;
		this.update = this.update.bind(this);
		this.observer = new ResizeObserver(this.update);
		this.observer.observe(el.parentElement);
		document.fonts.ready.then(this.update);
		document.fonts.addEventListener("loadingdone", this.update);
		this.update();
	}

	update() {
		const el = this.el;
		if (!el.isConnected || !/\S\s+\S/u.test(el.textContent.trim())) return;
		const style = getComputedStyle(el);
		const padding = parseFloat(style.paddingLeft) + parseFloat(style.paddingRight);
		const available = el.parentElement.clientWidth
			- parseFloat(getComputedStyle(el.parentElement).paddingLeft)
			- parseFloat(getComputedStyle(el.parentElement).paddingRight);
		const previous = el.style.whiteSpace;
		el.style.whiteSpace = "nowrap";
		const range = document.createRange();
		range.selectNodeContents(el);
		const textWidth = range.getBoundingClientRect().width;
		el.style.whiteSpace = previous;
		// Balance the two lines only when the complete phrase would otherwise fit.
		el.style.setProperty("--tagline-max-width", textWidth + padding <= available
			? `${Math.ceil(textWidth * 0.75 + padding)}px`
			: "100%");
	}
}
