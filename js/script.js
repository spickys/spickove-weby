/////
/// Menu a Burger 
////////

document.addEventListener('DOMContentLoaded', () => {
	const burger = document.querySelector('.header__burger');
	const menu = document.querySelector('.header__menu');

	if (!burger || !menu) return;

	const toggleMenu = (forceState = null) => {
		const isOpen =
		forceState !== null
			? forceState
			: !burger.classList.contains('header__burger--open');

		burger.classList.toggle('header__burger--open', isOpen);
		menu.classList.toggle('header__menu--open', isOpen);

		burger.setAttribute('aria-expanded', String(isOpen));
		burger.setAttribute(
		'aria-label',
		isOpen ? 'Zavřít menu' : 'Otevřít menu'
		);
	};

	burger.addEventListener('click', () => toggleMenu());

	menu.addEventListener('click', () => {
		if (menu.classList.contains('header__menu--open')) {
		toggleMenu(false);
		}
	});

	menu.querySelectorAll('a').forEach(link => {
		link.addEventListener('click', () => {
		toggleMenu(false);
		});
	});
});



////////////
// Header height to CSS var
////////////
document.addEventListener('DOMContentLoaded', () => {
	const header = document.querySelector('header');
	const root = document.documentElement;

	if (!header) return;

	const updateHeaderHeight = () => {
		root.style.setProperty(
		'--header-height',
		`${header.offsetHeight}px`
		);
	};

	updateHeaderHeight();
	window.addEventListener('resize', updateHeaderHeight);
});


////////////
// Projects carts
////////////
document.querySelectorAll('.projects__cards').forEach(initCards);

	function initCards(cardsEl) {
	const cards = Array.from(cardsEl.querySelectorAll('.projects__card'));
	
	if (!cards.length) return;

	let currentIndex = cards.findIndex(c =>
		c.classList.contains('projects__card--current')
	);

	if (currentIndex === -1) currentIndex = 0;

	const clearClasses = () => {
		cards.forEach(card =>
		card.classList.remove(
			'projects__card--current',
			'projects__card--next',
			'projects__card--out'
		)
		);
	};

  	const render = () => {
		clearClasses();
		cards[currentIndex].classList.add('projects__card--current');
		cards[(currentIndex + 1) % cards.length].classList.add('projects__card--next');
	};

	const goTo = (newIndex) => {
		const prevIndex = currentIndex;
		currentIndex = (newIndex + cards.length) % cards.length;

		clearClasses();
		cards[prevIndex].classList.add('projects__card--out');
		cards[currentIndex].classList.add('projects__card--current');
		cards[(currentIndex + 1) % cards.length].classList.add('projects__card--next');
	};

	const nextCard = () => goTo(currentIndex + 1);

	cards.forEach((card, index) => {
		card.addEventListener('click', () => {
			if (index === currentIndex) nextCard();
		});
	});

	render();
}






