<!-- in /templates/Users/login.php -->
<div class="users form">
    <?= $this->Flash->render() ?>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card mt-5">
                    <div class="card-body">
                        <h3 class="card-title mb-4">Login</h3>
                        <?= $this->Form->create(null, ['class' => 'needs-validation', 'novalidate' => true]) ?>
                        <fieldset>
                            <legend><?= __('Please enter your username and password') ?></legend>
                            <div class="mb-3">
                                <?= $this->Form->control('username', [
                                    'class' => 'form-control',
                                    'required' => true,
                                    'placeholder' => 'Username'
                                ]) ?>
                            </div>
                            <div class="mb-3">
                                <?= $this->Form->control('password', [
                                    'class' => 'form-control',
                                    'required' => true,
                                    'placeholder' => 'Password'
                                ]) ?>
                            </div>
                        </fieldset>
                        <?= $this->Form->button(__('Login'), ['class' => 'btn btn-primary']); ?>
                        <?= $this->Form->end() ?>
                        <?= $this->Html->link("Add User", ['action' => 'add'], ['class' => 'btn btn-secondary mt-3']) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
