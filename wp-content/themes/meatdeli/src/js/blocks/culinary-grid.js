import { select, on , getData} from 'lib/dom';

export default (el) => {
  const wrapper = select('.js-culinary-grid-main', el);
  const pagination = select('.js-culinary-grid-pagination', el);
  if (!wrapper || !pagination) return;

  const postsPerPage = getData('posts-per-page', pagination);
  const meat= getData('meat', pagination);
  const dish= getData('dish', pagination);
  const postNotIn= getData('post-not-in', pagination);

  pagination.addEventListener('click', async (e) => {
    if (e.target.closest('.js-page-number')) {
      e.preventDefault();
      const page = getData('page', e.target)
      try {
				const formData = new FormData();
			  formData.append('action', 'load_culinary_grid');
        formData.append('page', page);
        formData.append('posts_per_page', postsPerPage);
        formData.append('dish', dish);
        formData.append('meat', meat);
         formData.append('post_not_in', postNotIn);
				const response = await fetch(theme_params.ajax_url, {
					method: 'POST',
					body: formData,
				});

				const result = await response.json();

				 if (result.success) {
        wrapper.innerHTML = result.data.posts_html;
        pagination.innerHTML = result.data.pagination_html;
        pagination.dataset.currentPage = result.data.paged;
        pagination.dataset.totalPages = result.data.total_pages;
       }
			} catch (error) {
			} finally {
      el.classList.remove('is-loading');
      }
    }}
  )
};
