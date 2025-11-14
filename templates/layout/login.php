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
    <nav class="navbar navbar-expand navbar-light topbar mb-4 static-top pr-4">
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
        </ul>
    </nav>
    <div class="login-page">
        <div class="container-fluid">
            <?= $this->Flash->render() ?>
            <?= $this->fetch('content') ?>
        </div>
    </div>
    <br><br>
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

    <!-- Bootstrap core JavaScript-->

    <?php echo $this->Html->script('../jquery/jquery.min.js'); ?>
    <?php echo $this->Html->script('../bootstrap/js/bootstrap.bundle.min.js'); ?>
    <?php echo $this->Html->script('../jquery-easing/jquery.easing.min.js'); ?>
    <?php echo $this->Html->script('../chart.js/Chart.min.js'); ?>
    <?php echo $this->Html->script('sb-admin-2.min.js'); ?>
    <?php echo $this->Html->script('demo/chart-area-demo.js'); ?>
    <?php echo $this->Html->script('demo/chart-pie-demo.js'); ?>
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2-bootstrap-theme/0.1.0-beta.10/select2-bootstrap.min.css" rel="stylesheet" />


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