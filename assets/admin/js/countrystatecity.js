$(document).ready(function () {
    const jsonUrl = "../js/countriesstatescities.json"; // Update the path as needed

    // Load countries
    function loadCountries() {
        $.getJSON(jsonUrl, function (data) {
            const countries = data.countries;
            countries.forEach((country) => {
                $("#country").append(
                    `<option value="${country.id}">${country.name}</option>`
                );
            });
        });
    }

    // Load states based on selected country
    function loadStates(countryId) {
        $.getJSON(jsonUrl, function (data) {
            const states = data.states.filter((state) => state.country_id === countryId);
            $("#state").html('<option value="">Select State</option>'); // Reset state dropdown
            $("#city").html('<option value="">Select City</option>'); // Reset city dropdown
            states.forEach((state) => {
                $("#state").append(
                    `<option value="${state.id}">${state.name}</option>`
                );
            });
        });
    }

    // Load cities based on selected state
    function loadCities(stateId) {
        $.getJSON(jsonUrl, function (data) {
            const cities = data.cities.filter((city) => city.state_id === stateId);
            $("#city").html('<option value="">Select City</option>'); // Reset city dropdown
            cities.forEach((city) => {
                $("#city").append(
                    `<option value="${city.id}">${city.name}</option>`
                );
            });
        });
    }

    // Event listeners for dropdown changes
    $("#country").change(function () {
        const countryId = $(this).val();
        if (countryId) {
            loadStates(countryId);
        } else {
            $("#state").html('<option value="">Select State</option>');
            $("#city").html('<option value="">Select City</option>');
        }
    });

    $("#state").change(function () {
        const stateId = $(this).val();
        if (stateId) {
            loadCities(stateId);
        } else {
            $("#city").html('<option value="">Select City</option>');
        }
    });

    // Initialize the country dropdown on page load
    loadCountries();
});
