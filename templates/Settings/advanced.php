<div class="row">
    <div class="col-md-12">

        <!-- Exercise Passage Settings Card -->
        <div class="card shadow mb-4">
            <a href="#collapseExercisePassage" class="d-block card-header py-3 collapsed" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="collapseExercisePassage">
                <h6 class="m-0 font-weight-bold text-primary"><?= __('Exercise Passage Settings') ?></h6>
            </a>
            <div class="collapse show" id="collapseExercisePassage">
                <div class="card-body">
                <?= $this->Form->create(null, ['url' => ['action' => 'save'], 'class' => 'user']) ?>
                    <fieldset>
                        <div class="form-group">
                            <?= $this->Form->control('settings.exercise_database_name', [
                                'label' => 'New Database Name',
                                'type' => 'text',
                                'class' => 'form-control form-control-user',
                                'value' => $settings['exercise_database_name']
                            ]) ?>
                        </div>

                        <div class="form-group d-flex align-items-center">
                            <label class="form-check-label mr-2" for="settings-auto_passage"><?= __('Auto Passage') ?></label>
                            <?= $this->Form->control('settings.auto_passage', [
                                'label' => false,
                                'type' => 'checkbox',
                                'class' => 'form-check-input',
                                'id' => 'autoPassageCheckbox',
                                'checked' => $settings['auto_passage']
                            ]) ?>
                        </div>

                        <!-- Date Field for Auto Passage -->
                        <div class="form-group" id="autoPassageDateField" style="display: none;">
                            <?= $this->Form->control('settings.auto_passage_date', [
                                'label' => 'Passage Date',
                                'type' => 'date',
                                'class' => 'form-control form-control-user',
                                'value' => $settings['auto_passage_date']
                            ]) ?>
                        </div><br>
                        
                        <!-- Start Now button triggers the AJAX request -->
                        <a id="startPassageBtn" type="button" class="btn btn-info">
                            <span class="text"><?= __('Start Now') ?></span>
                        </a>

                    </fieldset>
                </div>
            </div>
        </div>

        <!-- Save Button -->
        <div class="col-sm-12">
            <button id="submit-info" type="submit" class="btn btn-primary btn-icon-split">
                <span class="icon text-white-50">
                <i class="fas fa-save"></i>
                </span>
                <span class="text"><?= __('Save Settings') ?></span>
            </button>
            <button id="submit-info" type="link" href="<?= $this->Url->build(['action' => 'index']) ?>" class="btn btn-secondary btn-icon-split">
                <span class="icon text-white-50">
                <i class="fas fa-arrow-left"></i>
                </span>
                <span class="text"><?= __('Normal Settings') ?></span>
            </button>
            <?= $this->Form->end() ?>
        </div><br>

    </div>
</div>

<script>
    // JavaScript to toggle date field visibility based on checkbox status
    document.addEventListener('DOMContentLoaded', function () {
        const autoPassageCheckbox = document.getElementById('autoPassageCheckbox');
        const autoPassageDateField = document.getElementById('autoPassageDateField');
        const startPassageBtn = document.getElementById('startPassageBtn');

        // Show or hide date field based on checkbox status
        const toggleDateField = () => {
            autoPassageDateField.style.display = autoPassageCheckbox.checked ? 'block' : 'none';
        };

        // Initialize visibility
        toggleDateField();

        // Add event listener to toggle date field on change
        autoPassageCheckbox.addEventListener('change', toggleDateField);

        // Handle the Start Passage button click event
        startPassageBtn.addEventListener('click', function () {
            Swal.fire({
                title: 'Starting Passage...',
                text: 'Please wait while the process completes.',
                icon: 'info',
                allowOutsideClick: false,
                showConfirmButton: false,
                willOpen: () => {
                    Swal.showLoading();
                }
            });

            // Perform AJAX request to start the passage process
            fetch('<?= $this->Url->build(['controller' => 'Passage', 'action' => 'start']) ?>', {
                method: 'GET', // or POST if needed
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        title: 'Success!',
                        text: 'The passage was successful. The app will reload now.',
                        icon: 'success',
                        showConfirmButton: true
                    }).then(() => {
                        location.reload(); // Reload the page after user confirmation
                    });
                } else {
                    Swal.fire({
                        title: 'Error',
                        text: data.message,
                        icon: 'error',
                        showConfirmButton: true
                    });
                }
            })
            .catch(error => {
                Swal.fire({
                    title: 'Error',
                    text: 'An unexpected error occurred.',
                    icon: 'error',
                    showConfirmButton: true
                });
            });
        });
    });
</script>
