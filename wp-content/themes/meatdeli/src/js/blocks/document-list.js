import { select, on } from 'lib/dom';

export default (el) => {
	const loadMoreBtn = select('.js-load-more-button', el);
	if (!loadMoreBtn) return;

	const footerEl = select('.js-document-list-footer', el);
	const mainContainer = select('.js-document-list', el);
  const loadMoreText =  loadMoreBtn.innerHTML;
	let paged = parseInt(el.dataset.paged);
	const postsPerPage = parseInt(el.dataset.postsPerPage);
	const pageTotal = parseInt(el.dataset.pageTotal);

	on(
		'click',
		async (e) => {
			e.preventDefault();

			if (paged >= pageTotal) return;
			paged++;

			loadMoreBtn.setAttribute('disabled', true);
			loadMoreBtn.innerHTML = 'Loading...';

			try {
				const formData = new FormData();
				formData.append('action', 'load_more_documents');
				formData.append('_ajax_nonce', theme_params.ajax_nonce);
				formData.append('paged', paged);
				formData.append('posts_per_page', postsPerPage);

				const response = await fetch(theme_params.ajax_url, {
					method: 'POST',
					body: formData,
				});

				const result = await response.json();

				if (result.success && result.data?.html) {
					mainContainer.insertAdjacentHTML('beforeend', result.data.html);
					el.dataset.paged = paged;
				}

				if (paged >= pageTotal) {
					footerEl?.remove();
				} else {
					loadMoreBtn.removeAttribute('disabled');
					loadMoreBtn.innerHTML = loadMoreText;
				}
			} catch (error) {
				loadMoreBtn.removeAttribute('disabled');
				loadMoreBtn.innerHTML = loadMoreText;
			}
		},
		loadMoreBtn
	);
};
