<?php

/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Address $address
 * @var array $customers
 * @var array $suppliers
 */

?>

<div class="card shadow mb-4 col-md-12">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary"><?= __('Add Order Address') ?></h6>
    </div>
    <div class="card-body">
        <?= $this->Form->create($address) ?>
        <div class="row">
            <div class="col">
                <?= $this->Form->control('customer_id', [
                    'type' => 'select',
                    'options' => $customers,
                    'empty' => __('Select a customer'),
                    'class' => 'form-control select2 bg-light border-0 small'
                ]); ?>
            </div>
            <div class="col">
                <?= $this->Form->control('supplier_id', [
                    'type' => 'select',
                    'options' => $suppliers,
                    'empty' => __('Select a supplier'),
                    'class' => 'form-control select2 bg-light border-0 small'
                ]); ?>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <?= $this->Form->control('country', [
                    'type' => 'select',
                    'empty' => __('Select a country'),
                    'class' => 'form-control select2 bg-light border-0 small',
                    'id' => 'country'
                ]); ?>
            </div>
            <div class="col">
                <div class="form-group">
                    <label for="state"><?= __('State/Province') ?></label>
                    <select name="state" id="state" class="form-control select2">
                        <option value=""><?= __('Select a state...') ?></option>
                        <option value="manual-entry"><?= __('Enter manually...') ?></option>
                    </select>
                    <input type="text" name="state_manual" id="state_manual" class="form-control d-none" placeholder="<?= __('Enter state manually') ?>">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="city"><?= __('City') ?></label>
                    <select name="city" id="city" class="form-control select2">
                        <option value=""><?= __('Select a city...') ?></option>
                        <option value="manual-entry"><?= __('Enter manually...') ?></option>
                    </select>
                    <input type="text" name="city_manual" id="city_manual" class="form-control d-none" placeholder="<?= __('Enter city manually') ?>">
                </div>
            </div>
            <div class="col"><?= $this->Form->control('street', ['class' => 'form-control bg-light border-0 small']); ?></div>
        </div>
        <div class="row align-items-center">
            <div class="col-sm-8">
                <?= $this->Form->control('zipcode', [
                    'class' => 'form-control bg-light border-0 small'
                ]); ?>
            </div>
            <div class="col-sm-4 d-flex align-items-center">
                <div class="form-check mt-2 mb-0 pt-4">
                    <?= $this->Form->control('is_default', [
                        'type' => 'checkbox',
                        'label' => __('Set as default address'),
                        'class' => 'form-check-input me-2',
                        'labelOptions' => ['class' => 'form-check-label']
                    ]) ?>
                </div>
            </div>
        </div>

        <br>
        <div class="row">
            <div class="col-sm-12">
                <button id="submit-info" type="submit" class="btn btn-success btn-icon-split">
                    <span class="icon text-white-50">
                        <i class="fas fa-check"></i>
                    </span>
                    <span class="text"><?= __('Submit') ?></span>
                </button>
                <a id="cancel-info" href="<?= $this->Url->build(['action' => 'index']) ?>" class="btn btn-danger btn-icon-split">
                    <span class="icon text-white-50">
                        <i class="fas fa-times"></i>
                    </span>
                    <span class="text"><?= __('Cancel') ?></span>
                </a>
            </div>
        </div>
        <?= $this->Form->end() ?>
    </div>
</div>


<!-- Include jQuery and Select2 -->
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" />

<script>
$(document).ready(function() {
    $('.select2').select2();

    // Load Countries from RestCountries API
    $.get("https://restcountries.com/v3.1/all", function(data) {
        let countrySelect = $("#country");
        data.sort((a, b) => a.name.common.localeCompare(b.name.common));
        countrySelect.append('<option value="">Select a country</option>');
        data.forEach(country => {
            countrySelect.append(`<option value="${country.cca2}" data-name="${country.name.common}">${country.name.common}</option>`);
        });
    }).fail(() => {
        alert("Failed to load countries. Please check your internet connection.");
    });

    $("#country").change(function() {
        let countryCode = $(this).val();
        let countryName = $(this).find(':selected').data('name');
        resetDropdown("#state", "Select a state");
        resetDropdown("#city", "Select a city");

        if (!countryCode) return;

        fetchGeoNamesId(countryName).then(geonameId => {
            if (geonameId) {
                fetchStates(geonameId);
            } else {
                enableManualInput("#state", "Enter state/province");
            }
        }).catch(() => enableManualInput("#state", "Enter state/province"));
    });

    $("#state").change(function() {
        let stateName = $(this).val();
        let countryCode = $("#country").val();
        resetDropdown("#city", "Select a city");

        if (!stateName || !countryCode) return;

        fetchCities(countryCode, stateName).then(cities => {
            if (cities.length > 0) {
                populateDropdown("#city", cities);
            } else {
                enableManualInput("#city", "Enter city");
            }
        }).catch(() => enableManualInput("#city", "Enter city"));
    });
});

function fetchGeoNamesId(countryName) {
    const username = 'zianimous'; // Replace with your Geonames username
    return $.get(`https://secure.geonames.org/searchJSON?name=${encodeURIComponent(countryName)}&maxRows=1&username=${username}`)
        .then(response => response.geonames?.[0]?.geonameId || null)
        .catch(() => null);
}

function fetchStates(geonameId) {
    const username = 'zianimous';
    return $.get(`https://secure.geonames.org/childrenJSON?geonameId=${geonameId}&username=${username}`)
        .then(response => {
            let states = response.geonames.map(state => state.name);
            if (states.length > 0) {
                populateDropdown("#state", states);
            } else {
                enableManualInput("#state", "Enter state/province");
            }
        }).catch(() => enableManualInput("#state", "Enter state/province"));
}

function fetchCities(countryCode, stateName) {
    const username = 'zianimous';
    return $.get(`https://secure.geonames.org/searchJSON?country=${countryCode}&adminName1=${encodeURIComponent(stateName)}&featureCode=PPL&maxRows=100&username=${username}`)
        .then(response => response.geonames.map(city => city.name) || [])
        .catch(() => []);
}

function resetDropdown(selector, placeholder) {
    $(selector).html(`<option value="">${placeholder}</option>`);
}

function populateDropdown(selector, options) {
    let select = $(selector);
    select.html(`<option value="">Select an option</option>`);
    options.forEach(option => {
        select.append(`<option value="${option}">${option}</option>`);
    });
}

function toggleManualInput(selectId, inputId) {
        $(selectId).on("change", function() {
            if ($(this).val() === "manual-entry") {
                $(this).addClass("d-none");  // Hide the select dropdown
                $(inputId).removeClass("d-none").focus();  // Show the input field
            }
        });

        $(inputId).on("blur", function() {
            if ($(this).val().trim() === "") {
                $(this).addClass("d-none");  // Hide input if empty
                $(selectId).removeClass("d-none").val("");  // Show dropdown again
            }
        });
    }

    toggleManualInput("#state", "#state_manual");
    toggleManualInput("#city", "#city_manual");
</script>