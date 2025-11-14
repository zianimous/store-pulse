<?php
declare(strict_types=1);

/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link      https://cakephp.org CakePHP(tm) Project
 * @since     0.2.9
 * @license   https://opensource.org/licenses/mit-license.php MIT License
 */
namespace App\Controller;

use Cake\Controller\Controller;
use Cake\Core\Configure;
use Cake\Http\Exception\NotFoundException;
use Cake\I18n\I18n;

/**
 * Application Controller
 *
 * Add your application-wide methods in the class below, your controllers
 * will inherit them.
 *
 * @link https://book.cakephp.org/4/en/controllers.html#the-app-controller
 */
class AppController extends Controller
{
    public $ChosenLanguage;
    public $Settings;
    public $AuthenticatedUserid;
    public $SelectedStoreId;
    public $CurrentStore;
    /**
     * Initialization hook method.
     *
     * Use this method to add common initialization code like loading components.
     *
     * e.g. `$this->loadComponent('FormProtection');`
     *
     * @return void
     */
    public function initialize(): void
    {
        parent::initialize();

        $this->loadComponent('Flash');
        $this->loadComponent('DataTableUtility');
        $this->loadComponent('CodeUtilities');
        $this->loadComponent('Stats');
        $this->viewBuilder()->setHelpers(['DataTableView', 'Math']);
        $this->loadComponent('Authentication.Authentication');
        $this->Authentication->addUnauthenticatedActions(['register', 'switchLanguageAjax', 'login']);

        $this->AuthenticatedUserid = $this->request->getAttribute('identity')->id ?? null;
        $settingsFile = CONFIG . 'settings.json';
            if (!file_exists($settingsFile)) {
                throw new NotFoundException(__('Settings file not found.'));
            }
            $defaultSettings = json_decode(file_get_contents($settingsFile), true);
        $this->Settings = $defaultSettings;
        if ($this->AuthenticatedUserid) {
            
            $this->loadComponent('StoreSettings');
            $this->Settings = $this->StoreSettings->getAll();
        }
        $this->set('settings', $this->Settings);
        $chosenLanguage = $this->getRequest()->getQuery('lan');
            if (empty($chosenLanguage)){
                $chosenLanguage = $this->getRequest()->getSession()->read('chosen-language');
            } else {
                $this->getRequest()->getSession()->write('chosen-language', $chosenLanguage);
            }
            $this->ChosenLanguage = $chosenLanguage;
            if (!empty($chosenLanguage)) {
                I18n::setLocale($chosenLanguage);
            }
            $this->set('chosenLanguage', $chosenLanguage);
        // $this->loadComponent('RequestHandler');
        // $this->loadComponent('Csrf');

        /*
         * Enable the following component for recommended CakePHP form protection settings.
         * see https://book.cakephp.org/4/en/controllers/components/form-protection.html
         */
        //$this->loadComponent('FormProtection');
    }

    public function beforeFilter(\Cake\Event\EventInterface $event)
{
    parent::beforeFilter($event);
    // for all controllers in our application, make index and view
    // actions public, skipping the authentication check
    $this->Authentication->addUnauthenticatedActions([]);
    $authenticatedUserid = $this->request->getAttribute('identity')->id ?? null;
    $userStores = [];
    if ($authenticatedUserid !== null) {
        $userStores = $this->fetchTable('Stores')
            ->find('all')
            ->where(['user_id' => $authenticatedUserid])
            ->toArray();
    }
    $selectedStoreId = $this->getRequest()->getSession()->read('store_id');
    $this->SelectedStoreId = $selectedStoreId;
    if ($selectedStoreId) {
        $this->CurrentStore = $this->fetchTable('Stores')->get($selectedStoreId);
        $this->set('currentStore', $this->CurrentStore);
    }
    $this->set(compact('authenticatedUserid', 'userStores'));
}

    public function beforeRender(\Cake\Event\EventInterface $event)
{
    parent::beforeRender($event);
    // for all controllers in our application, make index and view
    // actions public, skipping the authentication check
    if ($this->getRequest()->getSession()->read('chosen-language')) :
        Configure::write('App.defaultLocale', env('APP_DEFAULT_LOCALE', $this->getRequest()->getSession()->read('chosen-language')));
    endif;
}


public function switchLanguageAjax($chosenLanguage)
{
    $this->autoRender = false;
    $response['success'] = 0;
    if (!empty($chosenLanguage)) {
        $this->getRequest()->getSession()->write('chosen-language', $chosenLanguage);
        $response['success'] = 1;
    }
    echo json_encode($response);
    exit();
}



}
