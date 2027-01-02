@include('partials.google-maps-loader')
<script>
(function () {
    let lastAutoLandmarkKey = '';
    let autoLandmarkTimer = null;

    function maybeAutoFetchLandmarks(lat, lng) {
        const key = Number(lat).toFixed(4) + ',' + Number(lng).toFixed(4);
        if (key === lastAutoLandmarkKey) return;
        lastAutoLandmarkKey = key;

        const btn = document.getElementById('autoFetchLandmarksBtn');
        const container = document.getElementById('landmarksContainer');
        if (!btn || !container) return;

        // Clear debounce and trigger auto-fetch once after pin settles
        if (autoLandmarkTimer) clearTimeout(autoLandmarkTimer);
        autoLandmarkTimer = setTimeout(() => {
            if (!btn.disabled) btn.click();
        }, 450);
    }

    window.initStep2Map = function () {
        if (!window.ApnaGoogleMaps) return;
        const latVal = document.getElementById('adminLatitudeInput')?.value;
        const lngVal = document.getElementById('adminLongitudeInput')?.value;
        if (latVal && lngVal) {
            lastAutoLandmarkKey = Number(latVal).toFixed(4) + ',' + Number(lngVal).toFixed(4);
        }
        window.ApnaGoogleMaps.initPicker({
            mapId: 'adminLocationMap',
            latId: 'adminLatitudeInput',
            lngId: 'adminLongitudeInput',
            addressId: 'adminAddressInput',
            cityId: 'adminCityInput',
            stateId: 'adminStateInput',
            countryId: 'adminCountryInput',
            pincodeId: 'adminPincodeInput',
            searchId: 'adminMapSearchInput',
            searchBtnId: 'adminMapSearchBtn',
            locateBtnId: 'adminLocateMeBtn',
            badgeId: 'adminMapPinBadge',
            defaultLat: 22.7196,
            defaultLng: 75.8577,
            height: '360px',
            onPin: function (lat, lng) {
                maybeAutoFetchLandmarks(lat, lng);
            },
        });
    };
})();
</script>
