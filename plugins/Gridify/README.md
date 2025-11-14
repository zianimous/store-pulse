Perfect 👍 Here’s a complete **`README.md`** you can use for your GitHub repo — it includes installation (Composer and manual), setup, usage, and customization instructions:

---

````markdown
# Gridify

**Gridify** is a CakePHP 5 plugin that helps you easily create dynamic, AJAX-powered data tables with a clean, modern UI/UX.  
It automatically reads your table schema and generates a fully functional DataTable with minimal setup.  

---

## ✨ Features

- 🚀 Automatic table generation from database schema  
- ⚡ AJAX data loading for performance  
- ✅ Checkbox selection for bulk actions  
- 🧭 Built-in Edit, View, and Delete action buttons  
- 🔍 Optional filtering modal  
- 🔗 Supports foreign key display mapping  
- 💎 Works out of the box with CakePHP 5  
- ♻️ Reusable in future projects (Composer-ready)  

---

## 📦 Installation

### 1. Using Composer (Recommended)

In your project `composer.json`, add a path repository for development:

```json
"repositories": [
    {
        "type": "path",
        "url": "plugins/Gridify",
        "options": {
            "symlink": true
        }
    }
]
````

Then install it:

```bash
composer require zianimous/gridify:dev-main
```

---

### 2. Manual Installation

Clone the plugin inside your CakePHP app’s `plugins/` directory:

```bash
cd plugins
git clone https://github.com/zianimous/Gridify.git
```

Then load it in your `Application.php`:

```php
$this->addPlugin('Gridify');
```

---

## ⚙️ Setup

In your controller:

```php
public function index()
{
    $columns = $this->DataTableUtility->getTableColumns('user_roles');
    $columns = array_slice($columns, 0, count($columns) - 2);

    $associatedDatas = []; // Add related data mapping if needed

    $this->set(compact('columns', 'associatedDatas'));
}

public function ajaxData()
{
    $this->autoRender = false;
    $data = $this->UserRoles->find('all')->toArray();

    $this->response = $this->response->withType('application/json')
        ->withStringBody(json_encode(['data' => $data]));

    return $this->response;
}
```

---

## 🖥️ Usage

In your template file (`index.php`):

```php
<div class="card">
    <div class="card-body">
        <table id="rolesTable" class="table table-striped w-100"></table>
    </div>
</div>

<?= $this->Html->script('Gridify.gridify', ['plugin' => 'Gridify']) ?>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const grid = new Gridify('#rolesTable', {
        columns: <?= json_encode($columns) ?>,
        ajaxUrl: "<?= $this->Url->build(['action' => 'ajaxData']) ?>",
        entityName: "user-roles",
        associatedDatas: <?= json_encode($associatedDatas) ?>,
        csrfToken: "<?= $this->request->getAttribute('csrfToken') ?>"
    });
});
</script>
```

---

## 🎨 Styling

Make sure Bootstrap 5 and DataTables assets are loaded in your layout:

```php
<?= $this->Html->css('https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css') ?>
<?= $this->Html->script('https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js') ?>
<?= $this->Html->script('https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js') ?>
```

You can override the appearance using your own CSS to match your theme.

---

## 🔗 Example Output

Gridify automatically builds:

* A **checkbox** column for selection
* **Action buttons** (Edit, View, Delete)
* **DataTable** search, sort, and pagination

---

## 🧩 Configuration Options

| Option            | Description               | Default  |
| ----------------- | ------------------------- | -------- |
| `columns`         | List of table columns     | Required |
| `ajaxUrl`         | URL for AJAX data         | Required |
| `entityName`      | Used for action URLs      | `null`   |
| `associatedDatas` | Map of foreign key values | `{}`     |
| `csrfToken`       | Optional CSRF token       | `null`   |

---

## 🧠 Example with Foreign Keys

```php
$associatedDatas = [
    'role_id' => [
        1 => 'Admin',
        2 => 'Editor',
        3 => 'User'
    ]
];
```

Gridify will automatically replace `role_id` values with names.

---

## 🧰 Roadmap

* [ ] Laravel adapter for cross-framework support
* [ ] Column formatting options
* [ ] Inline editing support
* [ ] Built-in export (CSV, Excel, PDF)

---

## 📜 License

MIT © [zianimous](https://github.com/zianimous)

---

## 💡 Contributing

Pull requests are welcome!
If you have ideas to make **Gridify** better, open an issue or PR.

```

---

Would you like me to add a **Laravel integration section** too (for when you make it cross-compatible later)?  
It can be just a placeholder in the README (“Laravel support coming soon”).
```
