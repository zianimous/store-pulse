<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Collection $collection
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Collection'), ['action' => 'edit', $collection->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Collection'), ['action' => 'delete', $collection->id], ['confirm' => __('Are you sure you want to delete # {0}?', $collection->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Collections'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Collection'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="collections view content">
            <h3><?= h($collection->title) ?></h3>
            <table>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= h($collection->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Store') ?></th>
                    <td><?= $collection->hasValue('store') ? $this->Html->link($collection->store->name, ['controller' => 'Stores', 'action' => 'view', $collection->store->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Title') ?></th>
                    <td><?= h($collection->title) ?></td>
                </tr>
                <tr>
                    <th><?= __('Banner') ?></th>
                    <td><?= h($collection->banner) ?></td>
                </tr>
                <tr>
                    <th><?= __('Created') ?></th>
                    <td><?= h($collection->created) ?></td>
                </tr>
                <tr>
                    <th><?= __('Modified') ?></th>
                    <td><?= h($collection->modified) ?></td>
                </tr>
                <tr>
                    <th><?= __('Is Active') ?></th>
                    <td><?= $collection->is_active ? __('Yes') : __('No'); ?></td>
                </tr>
            </table>
            <div class="text">
                <strong><?= __('Description') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($collection->description)); ?>
                </blockquote>
            </div>
            <div class="related">
                <h4><?= __('Related Collection Products') ?></h4>
                <?php if (!empty($collection->collection_products)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Collection Id') ?></th>
                            <th><?= __('Product Id') ?></th>
                            <th><?= __('Created') ?></th>
                            <th><?= __('Modified') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($collection->collection_products as $collectionProducts) : ?>
                        <tr>
                            <td><?= h($collectionProducts->collection_id) ?></td>
                            <td><?= h($collectionProducts->product_id) ?></td>
                            <td><?= h($collectionProducts->created) ?></td>
                            <td><?= h($collectionProducts->modified) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'CollectionProducts', 'action' => 'view', $collectionProducts->]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'CollectionProducts', 'action' => 'edit', $collectionProducts->]) ?>
                                <?= $this->Form->postLink(__('Delete'), ['controller' => 'CollectionProducts', 'action' => 'delete', $collectionProducts->], ['confirm' => __('Are you sure you want to delete # {0}?', $collectionProducts->)]) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
