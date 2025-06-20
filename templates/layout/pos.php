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
use Cake\Routing\Router;

$cakeDescription = 'CakePHP: the rapid development php framework';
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

    <?= $this->Html->css(['sb-admin-2.min.css', '../fontawesome-free/css/all.min.css', 'normalize.min', 'cake']) ?>
    <?= $this->Html->script('https://code.jquery.com/jquery-3.7.0.js') ?>
    <?= $this->Html->script('https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js') ?>
    <?= $this->Html->css('https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css') ?>
    <?= $this->Html->css('https://cdn.datatables.net/scroller/2.0.4/css/scroller.dataTables.min.css') ?>
    <?= $this->Html->script('https://cdn.datatables.net/scroller/2.0.4/js/dataTables.scroller.min.js') ?>
    <?= $this->Html->script('https://cdn.datatables.net/fixedheader/3.1.9/js/dataTables.fixedHeader.min.js') ?>
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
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
<?php $authenticatedUser = $this->getRequest()->getAttribute('authentication')->getIdentity()?>
    <!-- Page Wrapper -->
    <div id="wrapper">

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
                            <a title="<?= __('Exit') ?>" class="nav-link dropdown-toggle" href="<?= $this->Url->build(['controller' => 'Dashboard', 'action' => 'index'])?>" >
                            <i class="fas fa-times-circle"></i>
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
                        <li class="nav-item dropdown no-arrow mx-1">
                            <a class="nav-link dropdown-toggle d-flex align-items-center " href="#" id="storeSwitcher" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <div class="border p-2 rounded">
                                    <span class="d-none d-lg-inline text-gray-600 small mr-1"><?= h($currentStore->name ?? 'Select Store') ?></span>
                                    <i class="fas fa-store fa-fw me-1"></i>
                                </div>
                            </a>
                        </li>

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
                <div class="container-fluid ">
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
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; Your Website 2021</span>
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
                        <div class="store-card m-3" onclick="window.location.href='<?= $this->Url->build(['controller' => 'Stores', 'action' => 'switchStore', $store->id]) ?>'">
                            <div class="card-body text-center">
                                <h5 class="card-title text-darker"><?= h($store->name) ?></h5>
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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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