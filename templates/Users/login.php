<!-- in /templates/Users/login.php -->
<div class="users form">
    <?= $this->Flash->render() ?>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card mt-5">
                    <div class="card-body">
                        <h3 class="card-title mb-4"><?=__('Login')?></h3>
                        <?= $this->Form->create(null, ['class' => 'needs-validation', 'novalidate' => true]) ?>
                        <fieldset>
                            <div class="mb-3">
                                <?= $this->Form->control('username', [
                                    'class' => 'form-control',
                                    'required' => true
                                ]) ?>
                            </div>
                            <div class="mb-3">
                                <?= $this->Form->control('password', [
                                    'class' => 'form-control',
                                    'required' => true
                                ]) ?>
                            </div>
                        </fieldset>
                        <?= $this->Form->button(__('Login'), ['class' => 'btn btn-primary']); ?>
                        <?= $this->Html->link(__('Register'), ['action' => 'register'], ['class' => 'btn btn-secondary ms-2']) ?>
                        <?= $this->Form->end() ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
