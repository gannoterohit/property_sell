@php
    $apnaGMapsKey = trim((string) \App\Models\Setting::get('google_maps_api_key', ''));
@endphp
<script>
(function () {
    if (window.ApnaGoogleMaps && window.ApnaGoogleMaps.__initialized) {
        return;
    }

    const HAS_KEY = {{ $apnaGMapsKey !== '' ? 'true' : 'false' }};
    const MAPS_KEY = @json($apnaGMapsKey);
    let loadPromise = null;
    let authFailed = false;
    const authListeners = new Set();

    function renderUnavailable(target, customMsg) {
        const el = typeof target === 'string' ? document.getElementById(target) : target;
        if (!el) return;
        const msg = customMsg || (HAS_KEY
            ? 'Google Maps could not be loaded. Please verify the API key, billing, and HTTP referrer restrictions in Admin Settings.'
            : 'Google Maps API key is not configured. Add it in Admin Settings → Integrations to enable interactive maps.');
        el.innerHTML =
            '<div style="display:flex;flex-direction:column;align-items:center;justify-content:center;min-height:100%;height:100%;padding:24px;text-align:center;background:#f8fafc;border:1px dashed #cbd5e1;border-radius:12px;color:#334155;font-family:inherit;">' +
            '<div style="width:42px;height:42px;border-radius:9999px;background:#fef3c7;color:#b45309;display:flex;align-items:center;justify-content:center;margin-bottom:10px;font-size:18px;">&#9888;</div>' +
            '<div style="font-size:14px;font-weight:700;color:#0f172a;margin-bottom:4px;">Map Temporarily Unavailable</div>' +
            '<div style="font-size:12px;line-height:1.5;max-width:360px;color:#64748b;">' + msg.replace(/</g, '&lt;').replace(/>/g, '&gt;') + '</div>' +
            '</div>';
    }

    function extractAddressComponents(components) {
        const list = Array.isArray(components) ? components : [];
        const get = (type) => {
            const match = list.find(item => Array.isArray(item.types) && item.types.includes(type));
            return match ? (match.long_name || '') : '';
        };
        const locality = get('sublocality_level_1') || get('sublocality') || get('neighborhood');
        const city = get('locality') || get('administrative_area_level_2') || locality;
        const state = get('administrative_area_level_1');
        const country = get('country') || 'India';
        const pincode = (get('postal_code') || '').replace(/\D+/g, '').slice(0, 6);
        return { city, state, country, pincode, locality };
    }

    window.gm_authFailure = function () {
        authFailed = true;
        console.warn('Google Maps authentication failed. Check API key, billing, and allowed HTTP referrers.');
        authListeners.forEach((fn) => {
            try { fn(); } catch (_) {}
        });
    };

    function load() {
        if (!HAS_KEY) {
            return Promise.reject(new Error('GOOGLE_MAPS_KEY_MISSING'));
        }
        if (authFailed) {
            return Promise.reject(new Error('GOOGLE_MAPS_AUTH_FAILED'));
        }
        if (window.google && window.google.maps && window.google.maps.Map) {
            return Promise.resolve(window.google.maps);
        }
        if (loadPromise) {
            return loadPromise;
        }

        loadPromise = new Promise((resolve, reject) => {
            const existing = document.getElementById('apnaGoogleMapsScript');
            const prevCallback = window.__apnaGoogleMapsReady;

            window.__apnaGoogleMapsReady = function () {
                if (typeof prevCallback === 'function') {
                    try { prevCallback(); } catch (_) {}
                }
                if (authFailed) {
                    reject(new Error('GOOGLE_MAPS_AUTH_FAILED'));
                } else if (window.google && window.google.maps) {
                    resolve(window.google.maps);
                } else {
                    reject(new Error('GOOGLE_MAPS_NOT_AVAILABLE'));
                }
            };

            const onAuthFail = () => reject(new Error('GOOGLE_MAPS_AUTH_FAILED'));
            authListeners.add(onAuthFail);

            if (existing) {
                const check = setInterval(() => {
                    if (authFailed) {
                        clearInterval(check);
                        reject(new Error('GOOGLE_MAPS_AUTH_FAILED'));
                    } else if (window.google && window.google.maps && window.google.maps.Map) {
                        clearInterval(check);
                        authListeners.delete(onAuthFail);
                        resolve(window.google.maps);
                    }
                }, 100);
                setTimeout(() => {
                    clearInterval(check);
                    authListeners.delete(onAuthFail);
                    if (!window.google || !window.google.maps) {
                        reject(new Error('GOOGLE_MAPS_TIMEOUT'));
                    }
                }, 12000);
                return;
            }

            const s = document.createElement('script');
            s.id = 'apnaGoogleMapsScript';
            s.async = true;
            s.defer = true;
            s.src = 'https://maps.googleapis.com/maps/api/js?key=' + encodeURIComponent(MAPS_KEY) + '&libraries=places&callback=__apnaGoogleMapsReady';
            s.onerror = () => {
                authListeners.delete(onAuthFail);
                loadPromise = null;
                reject(new Error('GOOGLE_MAPS_SCRIPT_ERROR'));
            };
            document.head.appendChild(s);
        });

        return loadPromise;
    }

    function reverseGeocodeCity(lat, lng) {
        return load().then((gmaps) => new Promise((resolve) => {
            const geocoder = new gmaps.Geocoder();
            geocoder.geocode({ location: { lat: Number(lat), lng: Number(lng) } }, (results, status) => {
                if (status === 'OK' && results && results[0]) {
                    const parsed = extractAddressComponents(results[0].address_components);
                    resolve(parsed.city || null);
                } else {
                    resolve(null);
                }
            });
        })).catch(() => null);
    }

    function initPicker(cfg) {
        const mapEl = document.getElementById(cfg.mapId);
        if (!mapEl) return Promise.resolve(null);

        const latInput = cfg.latId ? document.getElementById(cfg.latId) : null;
        const lngInput = cfg.lngId ? document.getElementById(cfg.lngId) : null;
        const addrInput = cfg.addressId ? document.getElementById(cfg.addressId) : null;
        const cityInput = cfg.cityId ? document.getElementById(cfg.cityId) : null;
        const stateInput = cfg.stateId ? document.getElementById(cfg.stateId) : null;
        const countryInput = cfg.countryId ? document.getElementById(cfg.countryId) : null;
        const pinInput = cfg.pincodeId ? document.getElementById(cfg.pincodeId) : null;
        const searchInput = cfg.searchId ? document.getElementById(cfg.searchId) : null;
        const searchBtn = cfg.searchBtnId ? document.getElementById(cfg.searchBtnId) : null;
        const locateBtn = cfg.locateBtnId ? document.getElementById(cfg.locateBtnId) : null;
        const badgeEl = cfg.badgeId ? document.getElementById(cfg.badgeId) : null;
        const coordsTextEl = cfg.coordsTextId ? document.getElementById(cfg.coordsTextId) : null;

        if (mapEl.__apnaGoogleMap) {
            const inst = mapEl.__apnaGoogleMap;
            setTimeout(() => {
                if (window.google && window.google.maps) {
                    window.google.maps.event.trigger(inst.map, 'resize');
                    const pos = inst.marker.getPosition();
                    if (pos) inst.map.setCenter(pos);
                }
            }, 120);
            return Promise.resolve(inst);
        }

        const onFail = () => renderUnavailable(mapEl);
        authListeners.add(onFail);

        return load().then((gmaps) => {
            if (mapEl.__apnaGoogleMap) return mapEl.__apnaGoogleMap;

            const hasCoords = Boolean(latInput && latInput.value && lngInput && lngInput.value && !isNaN(parseFloat(latInput.value)) && !isNaN(parseFloat(lngInput.value)));
            const startLat = hasCoords ? parseFloat(latInput.value) : (cfg.defaultLat || 22.7196);
            const startLng = hasCoords ? parseFloat(lngInput.value) : (cfg.defaultLng || 75.8577);

            mapEl.innerHTML = '';
            if (cfg.height) {
                mapEl.style.height = cfg.height;
                mapEl.style.minHeight = cfg.height;
            }
            mapEl.style.display = 'block';

            const geocoder = new gmaps.Geocoder();
            const map = new gmaps.Map(mapEl, {
                center: { lat: startLat, lng: startLng },
                zoom: hasCoords ? (cfg.pinnedZoom || 15) : (cfg.defaultZoom || 12),
                mapTypeControl: false,
                streetViewControl: false,
                fullscreenControl: true,
            });

            const marker = new gmaps.Marker({
                position: { lat: startLat, lng: startLng },
                map: map,
                draggable: true,
            });

            function fillAddress(components, formattedAddress) {
                const parsed = extractAddressComponents(components);
                if (addrInput && formattedAddress && cfg.fillAddress !== false) {
                    addrInput.value = formattedAddress;
                }
                if (cityInput && parsed.city) {
                    cityInput.value = parsed.city;
                }
                if (stateInput && parsed.state) {
                    stateInput.value = parsed.state;
                }
                if (countryInput && parsed.country) {
                    countryInput.value = parsed.country;
                }
                if (pinInput && parsed.pincode.length === 6) {
                    pinInput.value = parsed.pincode;
                }
            }

            function setPin(lat, lng, shouldGeocode) {
                const fLat = Number(lat).toFixed(7);
                const fLng = Number(lng).toFixed(7);
                if (latInput) latInput.value = fLat;
                if (lngInput) lngInput.value = fLng;
                if (coordsTextEl) coordsTextEl.textContent = Number(lat).toFixed(5) + ', ' + Number(lng).toFixed(5);
                if (badgeEl) {
                    badgeEl.classList.remove('hidden');
                    badgeEl.innerHTML = '<i class="fas fa-check-circle mr-1"></i> Location Pinned';
                }
                if (typeof cfg.onPin === 'function') {
                    cfg.onPin(Number(lat), Number(lng));
                }
                if (shouldGeocode) {
                    geocoder.geocode({ location: { lat: Number(lat), lng: Number(lng) } }, (results, status) => {
                        if (status === 'OK' && results && results[0]) {
                            fillAddress(results[0].address_components, results[0].formatted_address);
                            if (typeof cfg.onAddress === 'function') {
                                cfg.onAddress(results[0]);
                            }
                        }
                    });
                }
            }

            if (hasCoords) {
                setPin(startLat, startLng, false);
            }

            marker.addListener('dragend', () => {
                const pos = marker.getPosition();
                if (pos) setPin(pos.lat(), pos.lng(), true);
            });

            map.addListener('click', (e) => {
                if (!e || !e.latLng) return;
                marker.setPosition(e.latLng);
                setPin(e.latLng.lat(), e.latLng.lng(), true);
            });

            if (searchInput && gmaps.places && gmaps.places.Autocomplete && !searchInput.__apnaAcBound) {
                searchInput.__apnaAcBound = true;
                const ac = new gmaps.places.Autocomplete(searchInput, {
                    componentRestrictions: { country: 'in' },
                    fields: ['geometry', 'address_components', 'formatted_address', 'name'],
                });
                ac.addListener('place_changed', () => {
                    const place = ac.getPlace();
                    if (!place || !place.geometry || !place.geometry.location) return;
                    const loc = place.geometry.location;
                    map.setCenter(loc);
                    map.setZoom(16);
                    marker.setPosition(loc);
                    setPin(loc.lat(), loc.lng(), false);
                    fillAddress(place.address_components, place.formatted_address);
                    if (typeof cfg.onAddress === 'function') cfg.onAddress(place);
                    if (typeof toastr !== 'undefined') toastr.success('Location pinned via Google Maps!');
                });
            }

            const runSearch = () => {
                const q = searchInput ? searchInput.value.trim() : '';
                if (!q) return;
                geocoder.geocode({ address: q, componentRestrictions: { country: 'IN' } }, (results, status) => {
                    if (status === 'OK' && results && results[0]) {
                        const loc = results[0].geometry.location;
                        map.setCenter(loc);
                        map.setZoom(16);
                        marker.setPosition(loc);
                        setPin(loc.lat(), loc.lng(), false);
                        fillAddress(results[0].address_components, results[0].formatted_address);
                        if (typeof cfg.onAddress === 'function') cfg.onAddress(results[0]);
                        if (typeof toastr !== 'undefined') toastr.success('Location pinned via Google Maps!');
                    } else if (typeof toastr !== 'undefined') {
                        toastr.warning('Location not found. Try adding city name.');
                    }
                });
            };

            if (searchBtn && !searchBtn.__apnaSearchBound) {
                searchBtn.__apnaSearchBound = true;
                searchBtn.addEventListener('click', runSearch);
            }
            if (searchInput && !searchInput.__apnaEnterBound) {
                searchInput.__apnaEnterBound = true;
                searchInput.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        runSearch();
                    }
                });
            }

            if (locateBtn && !locateBtn.__apnaLocateBound) {
                locateBtn.__apnaLocateBound = true;
                locateBtn.addEventListener('click', () => {
                    if (!navigator.geolocation) {
                        if (typeof toastr !== 'undefined') toastr.warning('Geolocation is not supported by your browser.');
                        return;
                    }
                    navigator.geolocation.getCurrentPosition((pos) => {
                        const lat = pos.coords.latitude;
                        const lng = pos.coords.longitude;
                        map.setCenter({ lat, lng });
                        map.setZoom(16);
                        marker.setPosition({ lat, lng });
                        setPin(lat, lng, true);
                        if (typeof toastr !== 'undefined') toastr.success('Current location pinned!');
                    }, () => {
                        if (typeof toastr !== 'undefined') toastr.warning('Unable to get your current location.');
                    });
                });
            }

            const inst = { map, marker, geocoder, setPin, fillAddress };
            mapEl.__apnaGoogleMap = inst;
            return inst;
        }).catch(() => {
            renderUnavailable(mapEl);
            return null;
        });
    }

    function calcKm(lat1, lng1, lat2, lng2) {
        const toRad = (v) => v * Math.PI / 180;
        const R = 6371;
        const dLat = toRad(lat2 - lat1);
        const dLng = toRad(lng2 - lng1);
        const a = Math.sin(dLat / 2) ** 2 + Math.cos(toRad(lat1)) * Math.cos(toRad(lat2)) * Math.sin(dLng / 2) ** 2;
        return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
    }

    function fetchNearbyLandmarks(lat, lng, opts) {
        const options = opts || {};
        const radius = options.radius || 3000;
        const maxResults = options.maxResults || 4;
        const originLat = Number(lat);
        const originLng = Number(lng);

        if (isNaN(originLat) || isNaN(originLng)) {
            return Promise.reject(new Error('INVALID_COORDS'));
        }

        return load().then((gmaps) => {
            if (!gmaps.places || !gmaps.places.PlacesService) {
                return Promise.reject(new Error('PLACES_LIBRARY_UNAVAILABLE'));
            }
            const container = options.mapInstance || document.createElement('div');
            const service = new gmaps.places.PlacesService(container);
            const location = new gmaps.LatLng(originLat, originLng);

            const noisyPattern = /\b(park|garden|trikon|infertility|dental|eye care|skin|clinic|salon|spa|agency|public relations|private limited|pvt\.?\s*ltd|coaching|tuition|atm)\b/i;

            // 4 focused categories: Market/Mall, Hospital, School/College, Major Transit/Station
            const typeGroups = [
                { type: 'shopping_mall', key: 'market' },
                { type: 'hospital', key: 'hospital' },
                { type: 'university', key: 'education' },
                { type: 'transit_station', key: 'transit' },
            ];

            const queryType = ({ type, key }) => new Promise((resolve) => {
                service.nearbySearch({
                    location,
                    radius,
                    type,
                    rankBy: gmaps.places.RankBy.PROMINENCE,
                }, (results, status) => {
                    if (status === gmaps.places.PlacesServiceStatus.OK && Array.isArray(results)) {
                        resolve({ key, results });
                    } else if (status === gmaps.places.PlacesServiceStatus.REQUEST_DENIED) {
                        resolve({ key, __error: 'REQUEST_DENIED', results: [] });
                    } else {
                        resolve({ key, results: [] });
                    }
                });
            });

            return Promise.all(typeGroups.map(queryType)).then((batches) => {
                if (batches.some(b => b && b.__error === 'REQUEST_DENIED')) {
                    return Promise.reject(new Error('PLACES_REQUEST_DENIED'));
                }

                const scorePlace = (p) => {
                    const reviews = Number(p.user_ratings_total || 0);
                    const rating = Number(p.rating || 0);
                    return reviews * Math.max(rating, 1);
                };

                const normalize = (place, key) => {
                    const pLat = place.geometry.location.lat();
                    const pLng = place.geometry.location.lng();
                    const km = calcKm(originLat, originLng, pLat, pLng);
                    const distLabel = km < 1 ? Math.round(km * 1000) + ' m' : km.toFixed(1) + ' km';
                    return {
                        name: place.name.trim(),
                        key,
                        km,
                        score: scorePlace(place),
                        reviews: Number(place.user_ratings_total || 0),
                        label: place.name.trim() + ' (' + distLabel + ')',
                    };
                };

                const seen = new Set();
                const picked = [];
                const backups = [];

                // Pick the single MOST FAMOUS clean place from each category first
                batches.forEach(({ key, results }) => {
                    const candidates = (results || [])
                        .filter(p => p && p.name && p.geometry && p.geometry.location)
                        .map(p => normalize(p, key))
                        .filter(p => !noisyPattern.test(p.name))
                        .sort((a, b) => (b.reviews - a.reviews) || (b.score - a.score) || (a.km - b.km));

                    const best = candidates.find(c => !seen.has(c.name.toLowerCase()));
                    if (best) {
                        seen.add(best.name.toLowerCase());
                        picked.push(best);
                    }
                    candidates.slice(1, 3).forEach(c => backups.push(c));
                });

                // If any category was empty, fill up to maxResults with the most famous backups
                backups.sort((a, b) => (b.reviews - a.reviews) || (b.score - a.score) || (a.km - b.km));
                for (const b of backups) {
                    if (picked.length >= maxResults) break;
                    const k = b.name.toLowerCase();
                    if (seen.has(k)) continue;
                    seen.add(k);
                    picked.push(b);
                }

                return picked.slice(0, maxResults);
            });
        });
    }

    window.ApnaGoogleMaps = {
        __initialized: true,
        hasKey: HAS_KEY,
        load,
        renderUnavailable,
        extractAddressComponents,
        reverseGeocodeCity,
        fetchNearbyLandmarks,
        initPicker,
    };
})();
</script>
