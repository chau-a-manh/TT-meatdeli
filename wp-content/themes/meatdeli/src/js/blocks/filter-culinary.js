import { select, on, getData } from 'lib/dom';

export default (el) => {
	const form = select('.filter-culinary__form', el);
	if (!form) return;

	const meatSelect = select('#meat-filter', form);
	const dishSelect = select('#dish-filter', form);
	if (!meatSelect || !dishSelect) return;

	const baseURL = getData('page', form)?.replace(/\/$/, '') || '';

	const updateURL = () => {
		const meatValue =
			meatSelect.value ||
			meatSelect.options[0]?.value ||
			meatSelect.options[1]?.value;
		const dishValue =
			dishSelect.value ||
			dishSelect.options[0]?.value ||
			meatSelect.options[1]?.value;
		const newURL = `${baseURL}/${meatValue}/${dishValue}/#filtertool`;
		window.location.href = newURL;
	};

	on(
		'change',
		() => {
			updateURL();
		},
		meatSelect
	);

	on(
		'change',
		() => {
			console.log('áđsadsas');
			updateURL();
		},
		dishSelect
	);
};
