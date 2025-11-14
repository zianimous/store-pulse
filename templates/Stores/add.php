<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Store $store
 * @var string[]|\Cake\Collection\CollectionInterface $users
 */
?>
<div class="card shadow mb-4 col-md-12">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary"><?= __('Add New Store') ?></h6>
    </div>
    <div class="card-body">
        <?= $this->Form->create($store, ['type' => 'file']) ?>
        <div class="row">
            <div class="col"><?= $this->Form->control('user_id', ['options' => $users, 'empty' => __('Select Owner'), 'class' => 'form-control bg-light border-0 small select-2']); ?></div>
            <div class="col"><?= $this->Form->control('name', ['class' => 'form-control bg-light border-0 small', 'placeholder' => __('Store Name')]); ?></div>
        </div>
        <div class="row">
            <div class="col"><?= $this->Form->control('slug', ['class' => 'form-control bg-light border-0 small', 'placeholder' => __('Store Slug')]); ?></div>
            <div class="col"><?= $this->Form->control('custom_domain', ['class' => 'form-control bg-light border-0 small', 'placeholder' => __('Custom Domain')]); ?></div>
        </div>
        <div class="row">
            <div class="col"><?= $this->Form->control('currency', ['class' => 'form-control bg-light border-0 small', 'placeholder' => __('Currency (e.g. USD, DZD)')]); ?></div>
            <div class="col"><?= $this->Form->control('timezone', ['class' => 'form-control bg-light border-0 small', 'placeholder' => __('e.g. Africa/Algiers')]); ?></div>
        </div>
        <div class="row">
            <div class="col"><?= $this->Form->control('is_active', ['class' => 'form-control bg-light border-0 small']); ?></div>
            <div class="col"><?= $this->Form->control('type', [
                'class' => 'form-control bg-light border-0 small',
                'options' => ['in_app' => 'In-App', 'ecommerce' => 'E-Commerce'],
                'empty' => __('Select Type')
            ]); ?></div>
        </div>
        <div class="row">
            <div class="col-sm-6"><?= $this->Form->control('description', ['class' => 'form-control bg-light border-0 small', 'placeholder' => __('Short Description')]); ?></div>
            <div class="col-sm-6">
                <?= $this->Form->control('logo_url', ['class' => 'bg-light border-0 small form-control form-control-lg', 'placeholder' => __('Logo URL')]) ?>
                <?= $this->Form->control('cover_image_url', ['class' => 'bg-light border-0 small form-control form-control-lg', 'placeholder' => __('Cover Image URL')]) ?>
            </div>
        </div>

        <hr />
        <h6 class="m-0 font-weight-bold text-primary mb-3"><?= __('Theme Settings') ?></h6>
        <div class="theme-preview mb-3" style="border:1px solid #e5e7eb;border-radius:10px;overflow:hidden;">
            <div class="preview-navbar" style="background: var(--color-primary, #4f46e5); color: var(--color-on-primary, #fff); padding: 10px 14px; display:flex; align-items:center; justify-content:space-between;">
                <strong><?= __('Preview') ?></strong>
                <button type="button" class="btn btn-sm btn-primary" style="background: var(--color-button, #4f46e5); border:none; color: var(--color-on-primary, #fff);"><?= __('Button') ?></button>
            </div>
            <div class="p-3" style="background: var(--color-surface, #fff); color: var(--color-on-surface, #1f2937);">
                <small class="text-muted"><?= __('Live preview updates as you change colors below.') ?></small>
            </div>
        </div>

        <div class="row">
            <div class="col"><?= $this->Form->control('store_settings.theme', [
                'label' => __('Theme Preset'),
                'type' => 'select',
                'options' => ['default' => 'Default', 'minimal' => 'Minimal', 'bold' => 'Bold'],
                'empty' => __('Select a Theme'),
                'id' => 'theme-preset',
                'class' => 'form-control bg-light border-0 small'
            ]); ?></div>
            <div class="col"><?= $this->Form->control('store_settings.theme_primary_color', [
                'label' => __('Primary Color'),
                'type' => 'color',
                'id' => 'theme-primary',
                'class' => 'form-control bg-light border-0 small'
            ]); ?></div>
        </div>

        <div class="row">
            <div class="col"><?= $this->Form->control('store_settings.theme_secondary_color', [
                'label' => __('Secondary Color'),
                'type' => 'color',
                'id' => 'theme-secondary',
                'class' => 'form-control bg-light border-0 small'
            ]); ?></div>
            <div class="col"><?= $this->Form->control('store_settings.theme_background_color', [
                'label' => __('Background Color'),
                'type' => 'color',
                'id' => 'theme-background',
                'class' => 'form-control bg-light border-0 small'
            ]); ?></div>
        </div>

        <div class="row">
            <div class="col"><?= $this->Form->control('store_settings.theme_text_color', [
                'label' => __('Text Color'),
                'type' => 'color',
                'id' => 'theme-text',
                'class' => 'form-control bg-light border-0 small'
            ]); ?></div>
            <div class="col"><?= $this->Form->control('store_settings.theme_button_color', [
                'label' => __('Button Color'),
                'type' => 'color',
                'id' => 'theme-button',
                'class' => 'form-control bg-light border-0 small'
            ]); ?></div>
        </div>

        <br>
        <div class="row">
            <div class="col-sm-12">
                <button type="submit" class="btn btn-success btn-icon-split">
                    <span class="icon text-white-50"><i class="fas fa-check"></i></span>
                    <span class="text"><?= __('Create Store') ?></span>
                </button>
                <a href="<?= $this->Url->build(['action' => 'index']) ?>" class="btn btn-danger btn-icon-split">
                    <span class="icon text-white-50"><i class="fas fa-times"></i></span>
                    <span class="text"><?= __('Cancel') ?></span>
                </a>
            </div>
        </div>
        <?= $this->Form->end() ?>
    </div>
</div>

<script>
(function() {
    function setVar(name, value) { document.documentElement.style.setProperty(name, value); }
    function hexToRgb(hex){const h=hex.replace('#','');return{r:parseInt(h.substring(0,2),16),g:parseInt(h.substring(2,4),16),b:parseInt(h.substring(4,6),16)}}
    function bestOnColor(hex){const {r,g,b}=hexToRgb(hex);const br=(r*299+g*587+b*114)/1000;return br>140?'#000':'#fff'}
    function updatePreview(){
        const p=document.getElementById('theme-primary')?.value||'#4f46e5';
        const s=document.getElementById('theme-secondary')?.value||'#4338ca';
        const bg=document.getElementById('theme-background')?.value||'#ffffff';
        const t=document.getElementById('theme-text')?.value||'#1f2937';
        const b=document.getElementById('theme-button')?.value||p;
        setVar('--color-primary', p);
        setVar('--color-secondary', s);
        setVar('--color-surface', bg);
        setVar('--color-on-surface', t);
        setVar('--color-button', b);
        setVar('--color-on-primary', bestOnColor(p));
    }
    function applyPreset(preset){
        const presets={
            minimal:{p:'#2563eb',s:'#1d4ed8',bg:'#ffffff',t:'#111827',b:'#2563eb'},
            bold:{p:'#ef4444',s:'#b91c1c',bg:'#0f172a',t:'#e5e7eb',b:'#ef4444'},
            default:{p:'#4f46e5',s:'#4338ca',bg:'#ffffff',t:'#1f2937',b:'#4f46e5'}
        };
        if(!presets[preset]) return;
        const th=presets[preset];
        const ids=['theme-primary','theme-secondary','theme-background','theme-text','theme-button'];
        const vals=[th.p,th.s,th.bg,th.t,th.b];
        ids.forEach((id,i)=>{const el=document.getElementById(id); if(el){el.value=vals[i];}});
        updatePreview();
    }
    document.addEventListener('input', function(e){
        if(['theme-primary','theme-secondary','theme-background','theme-text','theme-button'].includes(e.target.id)){
            updatePreview();
        }
    });
    const presetEl=document.getElementById('theme-preset');
    if(presetEl){ presetEl.addEventListener('change', function(){ applyPreset(this.value); }); }
    updatePreview();
})();
</script>
