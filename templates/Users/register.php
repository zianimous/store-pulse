<!-- /templates/Users/register.php -->
<div class="users form">
    <?= $this->Flash->render() ?>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card mt-2">
                    <div class="card-body">
                        <h3 class="card-title mb-4"><?=__('Register')?></h3>
                        <?= $this->Form->create($user, ['class' => 'needs-validation', 'novalidate' => true]) ?>
                        <fieldset>
                            <div class="mb-3">
                                <?= $this->Form->control('username', [
                                    'class' => 'form-control',
                                    'required' => true
                                ]) ?>
                            </div>
                            <div class="mb-3">
                                <?= $this->Form->control('email', [
                                    'class' => 'form-control',
                                    'required' => true,
                                ]) ?>
                            </div>
                            <div class="mb-3">
                                <?= $this->Form->control('password', [
                                    'class' => 'form-control',
                                    'required' => true,
                                ]) ?>
                            </div>
                        </fieldset>
                        <?= $this->Form->button(__('Register'), ['class' => 'btn btn-primary']) ?>
                        <?= $this->Html->link(__('Back to login'), ['action' => 'login'], ['class' => 'btn btn-link']) ?>
                        <?= $this->Form->end() ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
