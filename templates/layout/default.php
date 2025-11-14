<?php

/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link          https://cakephp.org CakePHP(tm) Project
 * @since         0.10.0
 * @license       https://opensource.org/licenses/mit-license.php MIT License
 * @var \App\View\AppView $this
 */

use Cake\Core\Configure;
use Cake\Routing\Router;

$cakeDescription = 'Store Pulse';
// dd(Configure::read('App'));
?>
<!DOCTYPE html>
<html>

<head>
    <?= $this->Html->charset() ?>
    <title>
        <?= $cakeDescription ?>:
        <?= $this->fetch('title') ?>
    </title>
    <?= $this->Html->meta('icon') ?>
    <?= $this->Html->css(['sb-admin-2.min.css', '../fontawesome-free/css/all.min.css', 'normalize.min', 'cake', 'jquery.dataTables.min.css', 'scroller.dataTables.min.css', 'select2.min.css', 'select2-bootstrap.min.css']) ?>
    <?= $this->Html->css(['sb-admin-2.min.css', '../fontawesome-free/css/all.min.css', 'normalize.min', 'cake']) ?>
    <?= $this->Html->script('jquery-3.7.0.min.js') ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Libre+Barcode+EAN13+Text&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Libre+Barcode+EAN13+Text&display=swap" rel="stylesheet">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
    <?= $this->fetch('script') ?>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2-bootstrap-theme/0.1.0-beta.10/select2-bootstrap.min.css" rel="stylesheet" />

</head>

<body id="page-top">
    <?php $authenticatedUser = $this->getRequest()->getAttribute('authentication')->getIdentity() ?>
    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="">
                <div class="sidebar-brand-icon rotate-n-15">
                    <?= $this->Html->image('lg.svg', ['alt' => 'Logo', 'class' => 'side-top-logo', 'width' => '30px']) ?>
                </div>


                <div class="sidebar-brand-text mx-3">STORE <sup>Pulse</sup></div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item active">
                <?= $this->Html->link('<i class="fas fa-fw fa-tachometer-alt"></i> &nbsp;' . __('Dashboard'), [
                    'controller' => 'Dashboard',
                    'action' => 'index',
                ], [
                    'class' => 'nav-link',
                    'escape' => false
                ]) ?>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">
                <?= __('Stock management') ?>
            </div>

            <!-- Nav Item - Pages Collapse Menu -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#product" aria-expanded="true" aria-controls="product">
                    <i class="fas fa-network-wired"></i>
                    <span><?= __('Products') ?></span>
                </a>
                <div id="product" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-gray-300 py-2 collapse-inner rounded">
                        <h6 class="collapse-header"><?= __('Products') ?></h6>
                        <?= $this->Html->link(__('Products list'), [
                            'controller' => 'Products',
                            'action' => 'index',
                        ], [
                            'class' => 'collapse-item',
                        ]) ?>
                        <?= $this->Html->link(__('Add product'), [
                            'controller' => 'Products',
                            'action' => 'add',
                        ], [
                            'class' => 'collapse-item',
                        ]) ?>
                    </div>
                </div>
            </li>
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#order" aria-expanded="true" aria-controls="order">
                    <i class="fas fa-file-invoice"></i>
                    <span><?= __('Orders') ?></span>
                </a>
                <div id="order" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-gray-300 py-2 collapse-inner rounded">
                        <h6 class="collapse-header"><?= __('Orders') ?></h6>
                        <?= $this->Html->link(__('Customer Orders'), [
                            'controller' => 'Orders',
                            'action' => 'index',
                            2
                        ], [
                            'class' => 'collapse-item',
                        ]) ?>
                        <?= $this->Html->link(__('Supplier Orders'), [
                            'controller' => 'Orders',
                            'action' => 'index',
                            1
                        ], [
                            'class' => 'collapse-item',
                        ]) ?>
                    </div>
                </div>
            </li>
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#product-others" aria-expanded="true" aria-controls="product-others">
                    <i class="fas fa-ellipsis-h"></i>
                    <span><?= __('Others') ?></span>
                </a>
                <div id="product-others" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-gray-300 py-2 collapse-inner rounded">
                        <h6 class="collapse-header"><?= __('Others') ?></h6>
                        <?= $this->Html->link(__('Brands'), [
                            'controller' => 'ProductBrands',
                            'action' => 'index',
                        ], [
                            'class' => 'collapse-item',
                        ]) ?>
                        <?= $this->Html->link(__('Models'), [
                            'controller' => 'ProductModels',
                            'action' => 'index',
                        ], [
                            'class' => 'collapse-item',
                        ]) ?>
                        <?= $this->Html->link(__('Categories'), [
                            'controller' => 'ProductCategories',
                            'action' => 'index',
                        ], [
                            'class' => 'collapse-item',
                        ]) ?>
                        <?= $this->Html->link(__('Taxes'), [
                            'controller' => 'Taxes',
                            'action' => 'index',
                        ], [
                            'class' => 'collapse-item',
                        ]) ?>
                    </div>
                </div>
            </li>

            <!-- Heading -->
            <div class="sidebar-heading">
                <?= __('Engagement management') ?>
            </div>

            <!-- Nav Item - Pages Collapse Menu -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#supplier" aria-expanded="true" aria-controls="supplier">
                    <i class="fas fa-dolly"></i>
                    <span><?= __('Suppliers') ?></span>
                </a>
                <div id="supplier" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-gray-300 py-2 collapse-inner rounded">
                        <h6 class="collapse-header"><?= __('Suppliers') ?></h6>
                        <?= $this->Html->link(__('Suppliers list'), [
                            'controller' => 'Suppliers',
                            'action' => 'index',
                        ], [
                            'class' => 'collapse-item',
                        ]) ?>
                        <?= $this->Html->link(__('Add supplier'), [
                            'controller' => 'Suppliers',
                            'action' => 'add',
                        ], [
                            'class' => 'collapse-item',
                        ]) ?>
                    </div>
                </div>
            </li>
            <!-- Nav Item - Pages Collapse Menu -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#customer" aria-expanded="true" aria-controls="customer">
                    <i class="fas fa-handshake"></i>
                    <span><?= __('Customers') ?></span>
                </a>
                <div id="customer" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-gray-300 py-2 collapse-inner rounded">
                        <h6 class="collapse-header"><?= __('Customers') ?></h6>
                        <?= $this->Html->link(__('Customers list'), [
                            'controller' => 'Customers',
                            'action' => 'index',
                        ], [
                            'class' => 'collapse-item',
                        ]) ?>
                        <?= $this->Html->link(__('Add customer'), [
                            'controller' => 'Customers',
                            'action' => 'add',
                        ], [
                            'class' => 'collapse-item',
                        ]) ?>
                    </div>
                </div>
            </li>
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#customer-supplier-others" aria-expanded="true" aria-controls="customer-supplier-others">
                    <i class="fas fa-ellipsis-h"></i>
                    <span><?= __('Others') ?></span>
                </a>
                <div id="customer-supplier-others" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-gray-300 py-2 collapse-inner rounded">
                        <h6 class="collapse-header"><?= __('Others') ?></h6>
                        <?= $this->Html->link(__('Contacts'), [
                            'controller' => 'Contacts',
                            'action' => 'index',
                        ], [
                            'class' => 'collapse-item',
                        ]) ?>
                    </div>
                </div>
            </li>
            <!-- Heading -->
            <div class="sidebar-heading">
                <?= __('Store Management') ?>
            </div>

            <!-- Nav Item - Employees -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#stores" aria-expanded="true" aria-controls="stores">
                    <i class="fas fa-users"></i>
                    <span><?= __('Stores') ?></span>
                </a>
                <div id="stores" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-gray-300 py-2 collapse-inner rounded">
                        <h6 class="collapse-header"><?= __('Stores') ?></h6>
                        <?= $this->Html->link(__('Stores list'), [
                            'controller' => 'Stores',
                            'action' => 'index',
                        ], [
                            'class' => 'collapse-item',
                        ]) ?>
                        <?= $this->Html->link(__('Store Settings'), [
                            'controller' => 'Stores',
                            'action' => 'storeSettings',
                        ], [
                            'class' => 'collapse-item',
                        ]) ?>
                    </div>
                </div>
            </li>
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#employees" aria-expanded="true" aria-controls="employees">
                    <i class="fas fa-users"></i>
                    <span><?= __('Employees') ?></span>
                </a>
                <div id="employees" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-gray-300 py-2 collapse-inner rounded">
                        <h6 class="collapse-header"><?= __('Employees') ?></h6>
                        <?= $this->Html->link(__('Employees list'), [
                            'controller' => 'Users',
                            'action' => 'index',
                        ], [
                            'class' => 'collapse-item',
                        ]) ?>
                        <?= $this->Html->link(__('Add Employee'), [
                            'controller' => 'Users',
                            'action' => 'add',
                        ], [
                            'class' => 'collapse-item',
                        ]) ?>
                    </div>
                </div>
            </li>

            <!-- Nav Item - Roles -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#roles" aria-expanded="true" aria-controls="roles">
                    <i class="fas fa-user-tag"></i>
                    <span><?= __('Roles & Permissions') ?></span>
                </a>
                <div id="roles" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-gray-300 py-2 collapse-inner rounded">
                        <h6 class="collapse-header"><?= __('Roles & Permissions') ?></h6>
                        <?= $this->Html->link(__('Roles list'), [
                            'controller' => 'UserRoles',
                            'action' => 'index',
                        ], [
                            'class' => 'collapse-item',
                        ]) ?>
                        <?= $this->Html->link(__('Add Role'), [
                            'controller' => 'UserRoles',
                            'action' => 'add',
                        ], [
                            'class' => 'collapse-item',
                        ]) ?>
                    </div>
                </div>
            </li>

            <!-- Nav Item - Departments -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#departments" aria-expanded="true" aria-controls="departments">
                    <i class="fas fa-ellipsis-h"></i>
                    <span><?= __('Others') ?></span>
                </a>
                <div id="departments" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-gray-300 py-2 collapse-inner rounded">
                        <h6 class="collapse-header"><?= __('Departments') ?></h6>
                        <?= $this->Html->link(__('Departments'), [
                            'controller' => 'Departments',
                            'action' => 'index',
                        ], [
                            'class' => 'collapse-item',
                        ]) ?>
                    </div>
                </div>
            </li>


            <!-- Heading -->
            <div class="sidebar-heading">
                <?= __('Addons') ?>
            </div>



            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>



        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <!-- Topbar Search -->
                    <form class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
                        <div class="input-group">
                            <input type="text" class="form-control bg-light border-0 small" placeholder="Search for..." aria-label="Search" aria-describedby="basic-addon2">
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="button">
                                    <i class="fas fa-search fa-sm"></i>
                                </button>
                            </div>
                        </div>
                    </form>

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">
                        <li class="nav-item dropdown">
                            <a title="<?= __('Language') ?>" class="nav-link" data-toggle="dropdown" href="#" aria-expanded="false">
                                <i class="far fa-flag"></i>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right p-0" style="left: inherit; right: 0px;">
                                <a href="#" class="dropdown-item" onclick="swicthLanguageAjax('fr_FR');">
                                    <?= 'Français' ?>
                                </a>
                                <a href="#" class="dropdown-item" onclick="swicthLanguageAjax('en_EN');">
                                    <?= 'English' ?>
                                </a>
                                <a href="#" class="dropdown-item" onclick="swicthLanguageAjax('es_ES');">
                                    <?= 'Español' ?>
                                </a>
                                <a href="#" class="dropdown-item" onclick="swicthLanguageAjax('ar_AR');">
                                    <?= 'عربي' ?>
                                </a>
                            </div>
                        </li>
                        <!-- Nav Item - Search Dropdown (Visible Only XS) -->
                        <li class="nav-item dropdown no-arrow d-sm-none">
                            <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-search fa-fw"></i>
                            </a>
                            <!-- Dropdown - Messages -->
                            <div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in" aria-labelledby="searchDropdown">
                                <form class="form-inline mr-auto w-100 navbar-search">
                                    <div class="input-group">
                                        <input type="text" class="form-control bg-light border-0 small" placeholder="Search for..." aria-label="Search" aria-describedby="basic-addon2">
                                        <div class="input-group-append">
                                            <button class="btn btn-primary" type="button">
                                                <i class="fas fa-search fa-sm"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </li>
                        <li class="nav-item dropdown no-arrow mx-1">
                            <a title="<?= __('Point Of Sales') ?>" class="nav-link dropdown-toggle" href="<?= $this->Url->build(['controller' => 'Pos', 'action' => 'index']) ?>">
                                <i class="fas fa-cash-register"></i>
                                <!-- Counter - Alerts -->
                            </a>
                        </li>
                        <!-- Nav Item - Alerts -->
                        <li class="nav-item dropdown no-arrow mx-1">
                            <a title="<?= __('Notifications') ?>" class="nav-link dropdown-toggle" href="#" id="alertsDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-bell fa-fw"></i>
                                <!-- Counter - Alerts -->
                                <span class="badge badge-danger badge-counter"></span>
                            </a>
                            <!-- Dropdown - Alerts -->
                            <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="alertsDropdown">
                                <h6 class="dropdown-header">
                                    <?= __('Alerts Center') ?>
                                </h6>
                                <a class="dropdown-item text-center small text-gray-500" href="#"><?= __('Show All Alerts') ?></a>
                            </div>
                        </li>

                        <!-- Nav Item - Messages -->
                        <li class="nav-item dropdown no-arrow mx-1">
                            <a title="<?= __('Messages') ?>" class="nav-link dropdown-toggle" href="#" id="messagesDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-envelope fa-fw"></i>
                                <!-- Counter - Messages -->
                                <span class="badge badge-danger badge-counter"></span>
                            </a>
                            <!-- Dropdown - Messages -->
                            <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="messagesDropdown">
                                <h6 class="dropdown-header">
                                    <?= __('Message Center') ?>
                                </h6>
                                <a class="dropdown-item text-center small text-gray-500" href="#"><?= __('Read More Messages') ?></a>
                            </div>
                        </li>

                        <div class="topbar-divider d-none d-sm-block"></div>
                        <!-- Store Switcher Dropdown -->
                        <?php if (isset($currentStore) && !empty($currentStore) && !empty($userStores)) {?>
                        <li class="nav-item dropdown no-arrow mx-1">
                            <a class="nav-link dropdown-toggle d-flex align-items-center " href="<?= $this->Url->build(['controller' => 'Stores', 'action' => 'view', $currentStore->id]) ?>" id="storeSwitcher" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <div class="border p-2 rounded">
                                    <span class="d-none d-lg-inline text-gray-600 small mr-1"><?= h($currentStore->name ?? 'Select Store') ?></span>
                                    <i class="fas fa-store fa-fw me-1"></i>
                                </div>
                            </a>
                        </li>
                        <?php }elseif (empty($userStores)){?>
                        <li class="nav-item dropdown no-arrow mx-1">
                            <a class="nav-link dropdown-toggle d-flex align-items-center " href="<?= $this->Url->build(['controller' => 'Stores', 'action' => 'create-first']) ?>" id="" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <div class="border p-2 rounded">
                                    <span class="d-none d-lg-inline text-gray-600 small mr-1"><?= __('Create Store') ?></span>
                                    <i class="fas fa-store fa-fw me-1"></i>
                                </div>
                            </a>
                        </li>
                        <?php }?>
                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small"><?= !empty($authenticatedUser->username) ? $authenticatedUser->username : "" ?></span>
                                <img class="img-profile rounded-circle" src="img/undraw_profile.svg">
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="#">
                                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                    <?= __('Profile') ?>
                                </a>
                                <a class="dropdown-item" href="<?= $this->Url->build(['controller' => 'Settings', 'action' => 'index']) ?>">
                                    <i class="fas fa-cogs fa-sm fa-fw mr-2 text-gray-400"></i>
                                    <?= __('Settings') ?>
                                </a>
                                <a class="dropdown-item" href="#">
                                    <i class="fas fa-list fa-sm fa-fw mr-2 text-gray-400"></i>
                                    <?= __('Activity Log') ?>
                                </a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="<?= $this->Url->build(['controller' => 'Stores', 'action' => 'choseStore']) ?>" data-toggle="modal" data-target="#storeSwitchModal">
                                    <i class="fas fa-exchange-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    <?= __('Switch Store') ?>
                                </a>

                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    <?= __('Logout') ?>
                                </a>
                            </div>
                        </li>

                    </ul>

                </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">
                    <?= $this->Flash->render() ?>
                    <?= $this->fetch('content') ?>
                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <div class="text-success">
                <hr>
            </div>
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="row text-center my-auto">
                        <div class="col-md-6">
                            <div class="copyright">
                                <span><?= __('Copyright') ?> &copy; ZianiMous 2024</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="copyright">
                                <p><strong><?= __('Contact Us') ?>:</strong></p>
                                <p><?= __('Email') ?>: <a href="mailto:zianimpro@gmail.com">zianimpro@gmail.com</a></p>
                                <p><?= __('Phone') ?>: <a href="tel:+213673001563">06 73 00 15 63</a>, <a href="tel:+213673001563">+0 987 654 321</a></p>
                            </div>
                        </div>
                    </div>
                </div>
            </footer>

            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel"><?= __('Ready to Leave?') ?></h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="<?= __('Close') ?>">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <?= __('Select "Logout" below if you are ready to end your current session.') ?>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal"><?= __('Cancel') ?></button>
                    <a class="btn btn-primary" href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'logout']) ?>"><?= __('Logout') ?></a>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="storeSwitchModal" tabindex="-1" role="dialog" aria-labelledby="storeSwitchModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
            <div class="modal-content transparent-modal-content">
                <button type="button" class="close position-absolute text-white" style="top: 10px; right: 20px; z-index: 10;" data-dismiss="modal" aria-label="<?= __('Close') ?>">
                    <span aria-hidden="true" style="font-size: 2rem;">&times;</span>
                </button>

                <div class="modal-body d-flex justify-content-center align-items-center flex-wrap p-4">
                    <?php foreach ($userStores as $store): ?>
                        <?php
                        $isCurrent = isset($currentStore) && $currentStore->id === $store->id;
                        ?>
                        <div class="store-card m-3 position-relative" onclick="window.location.href='<?= $this->Url->build(['controller' => 'Stores', 'action' => 'switchStore', $store->id]) ?>'">
                            <div class="card-body text-center">
                                <h5 class="card-title text-darker">
                                    <?= h($store->name) ?>
                                    <?php if ($isCurrent): ?>
                                        <span class="text-success">&#10003;</span> <!-- Checkmark -->
                                    <?php endif; ?>
                                </h5>
                                <h5 class="card-title text-dark"><?= h($store->description) ?></h5>
                                <p class="card-text text-dark"><?= __('Click to switch to this store') ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>

                </div>
            </div>
        </div>
    </div>


    <!-- Bootstrap core JavaScript-->

    <?php echo $this->Html->script('../jquery/jquery.min.js'); ?>
    <?php echo $this->Html->script('../bootstrap/js/bootstrap.bundle.min.js'); ?>
    <?php echo $this->Html->script('../jquery-easing/jquery.easing.min.js'); ?>
    <?php echo $this->Html->script('../chart.js/Chart.min.js'); ?>
    <?php echo $this->Html->script('sb-admin-2.min.js'); ?>
    <?php echo $this->Html->script('demo/chart-area-demo.js'); ?>
    <?php echo $this->Html->script('demo/chart-pie-demo.js'); ?>
    <?= $this->Html->script('jquery-3.7.0.min.js') ?>
    <?= $this->Html->script('jquery.dataTables.min.js') ?>
    <?= $this->Html->script('dataTables.scroller.min.js') ?>
    <?= $this->Html->script('dataTables.fixedHeader.min.js') ?>
    <?= $this->Html->script('select2.min.js') ?>
    <?= $this->Html->script('sweetalert2.js') ?>

    <?= $this->element('select-2-script'); ?>
    <script>
        function swicthLanguageAjax(chosenLanguage) {
            let url = '<?= Router::url(['controller' => 'App', 'action' => 'switchLanguageAjax']) ?>/' + chosenLanguage;
            jQuery.ajax({
                type: 'GET',
                url: url,
                headers: {
                    'X-CSRF-Token': '<?= h($this->getRequest()->getParam('_csrfToken')); ?>'
                },
                async: !1,
                dataType: 'json',
                success: function(data) {
                    if (data['success']) {
                        location.reload();
                    }
                }
            });
        }
    </script>
</body>

</html>