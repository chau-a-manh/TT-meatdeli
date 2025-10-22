import { select } from 'lib/dom';

export default (el) => {
  const citySelect = select('.js-select-city', el);
  const districtSelect = select('.js-select-district', el);
  const storesEl = select('.js-store-list', el);
  const countEl = select('.js-number-location', el);
  const defaultDistricts = districtSelect?.innerHTML;

  if (!citySelect || !districtSelect) return;

  const updateStores = (data) => {
    storesEl.innerHTML = data?.stores_html || '';
    countEl.textContent = data?.count || '0';
  };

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

  const loadCityData = async (cityId) => {
    districtSelect.innerHTML = defaultDistricts;

    try {
      const result = await request('change_city', { city_id: cityId });
      if (!result.success) {
        console.warn('Failed to load districts');
        return;
      }

      const districts = result.data?.districts || [];
      const districtOptions = districts
        .map(d => `<option value="${d.id}">${d.name}</option>`)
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
      });
      updateStores(result.data);
    } catch (error) {
      console.error('Failed to load stores', error);
    }
  };

  citySelect.addEventListener('change', () => {
    const cityId = citySelect.value;
    if(!cityId) {
      districtSelect.innerHTML = defaultDistricts;
    }
    loadCityData(cityId);
  });

  districtSelect.addEventListener('change', () => {
    const cityId = citySelect.value;
    const districtId = districtSelect.value;
    if (cityId) loadDistrictData(cityId, districtId);
  });

  const initialCity = citySelect.value;
  const initialDistrict = districtSelect.value;

  if (initialCity) {

    loadCityData(initialCity).then(() => {
      if (initialDistrict) loadDistrictData(initialCity, initialDistrict);
    });
  } else {
    request('change_city', { city_id: 0 }).then(result => {
      if (result.success) updateStores(result.data);
    });
  }
};
