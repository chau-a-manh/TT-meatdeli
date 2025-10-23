import { select, addClass, removeClass, on } from 'lib/dom';

export default (el) => {
	const citySelect = select('.js-select-city', el);
	const districtSelect = select('.js-select-district', el);
	const storesEl = select('.js-store-list', el);
	const countEl = select('.js-number-location', el);
	const defaultDistricts = districtSelect?.innerHTML;
	const nearMeBtn = select('.js-btn-near-me', el);
	const distanceLabel = select('.js-distance-label', el);
	const formSearchEL = select('.js-search-form', el);

	if (!citySelect || !districtSelect || !nearMeBtn) return;

	let userLocation = { lat: null, lng: null };

	const request = async (action, params = {}) => {
		const formData = new FormData();
		formData.append('action', action);
		formData.append('_ajax_nonce', theme_params.ajax_nonce);

		for (const [key, value] of Object.entries(params)) {
			formData.append(key, value);
		}

		const response = await fetch(theme_params.ajax_url, {
			method: 'POST',
			body: formData,
		});

		return response.json();
	};

	const updateStores = (data) => {
		storesEl.innerHTML = data?.stores_html || '';
		countEl.textContent = data?.count || '0';
	};

	const getUserLocation = (callback) => {
		if (!navigator.geolocation) {
			if (distanceLabel) addClass('d-none', distanceLabel);
			return callback(null);
		}

		navigator.geolocation.getCurrentPosition(
			(position) => {
				userLocation = {
					lat: position.coords.latitude,
					lng: position.coords.longitude,
				};

				if (distanceLabel) removeClass('d-none', distanceLabel);
				callback(userLocation);
			},
			(error) => {
				if (distanceLabel) addClass('d-none', distanceLabel);
				callback(null);
			},
			{ enableHighAccuracy: true, timeout: 8000 }
		);
	};

	const loadCityData = async (cityId) => {
		districtSelect.innerHTML = defaultDistricts;

		try {
			const result = await request('change_city', {
				city_id: cityId,
				lat: userLocation.lat,
				lng: userLocation.lng,
			});

			if (!result.success) return console.warn('Failed to load districts');

			const districts = result.data?.districts || [];
			const districtOptions = districts
				.map((d) => `<option value="${d.id}">${d.name}</option>`)
				.join('');

			districtSelect.innerHTML = defaultDistricts + districtOptions;
			updateStores(result.data);
		} catch (error) {
			console.error('Failed to load districts', error);
			districtSelect.innerHTML = defaultDistricts;
		}
	};

	const loadDistrictData = async (cityId, districtId) => {
		try {
			const result = await request('change_district', {
				city_id: cityId,
				district_id: districtId,
				lat: userLocation.lat,
				lng: userLocation.lng,
			});
			updateStores(result.data);
		} catch (error) {
			console.error('Failed to load stores', error);
		}
	};

	citySelect.addEventListener('change', () => {
		const cityId = citySelect.value;
		if (!cityId) {
			districtSelect.innerHTML = defaultDistricts;
		}
		loadCityData(cityId);
	});

	districtSelect.addEventListener('change', () => {
		const cityId = citySelect.value;
		const districtId = districtSelect.value;
		if (cityId) loadDistrictData(cityId, districtId);
	});

	nearMeBtn.addEventListener('click', () => {
		getUserLocation((coords) => {
			if (!coords) return;
			const cityId = citySelect.value || 0;
			const districtId = districtSelect.value || 0;
			loadDistrictData(cityId, districtId);
		});
	});

	on(
		'submit',
		async (e) => {
			e.preventDefault();
			const input = select('input', e.target);
			if (!input) return;
			const keyword = input.value.trim();
			if (!keyword) return;

			try {
				const result = await request('find_store', {
					keyword: keyword,
					lat: userLocation.lat,
					lng: userLocation.lng,
				});

        citySelect.value = ''
        districtSelect.innerHTML = defaultDistricts
        districtSelect.value = ''
				updateStores(result.data)
			} catch (error) {
				console.error('Failed to load stores', error);
			}
		},
		formSearchEL
	);

	getUserLocation((coords) => {
		const cityId = citySelect.value || 0;
		const districtId = districtSelect.value || 0;

		if (cityId) {
			loadCityData(cityId).then(() => {
				if (districtId) loadDistrictData(cityId, districtId);
			});
		} else {
			request('change_city', {
				city_id: 0,
				lat: coords?.lat,
				lng: coords?.lng,
			}).then((result) => {
				if (result.success) updateStores(result.data);
			});
		}
	});
};
