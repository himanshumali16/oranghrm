<?php


class userPermisionrigtsAction extends baseAdminAction {

    private $systemUserService;
   

    public function getSystemUserService() {
      
        $this->systemUserService = new SystemUserService();
        return $this->systemUserService;
    }
   

    public function setForm(sfForm $form) {


        if (is_null($this->form)) {
          
            $this->form = $form;
        }
    }

    /**
     *
     * @param <type> $request
     */
    public function execute($request) {

       
        
  
        $conn = Doctrine_Manager::connection();

        $this->setForm(new BaseForm()); // Dummy form if needed for POST validation
        
        // Pagination & Sorting (from your second example)
        $isPaging  = $request->getParameter('pageNo');
        $sortField = $request->getParameter('sortField');
        $sortOrder = $request->getParameter('sortOrder');
        $pageNumber = !empty($isPaging) ? $isPaging : 1;
        $limit = 50; // Adjust if needed
        $offset = ($pageNumber - 1) * $limit;
    
        // Get roles & screens
        $this->roles = $conn->fetchAll("SELECT id, name FROM ohrm_user_role ORDER BY id ASC");
        $this->screens = $conn->fetchAll("SELECT id, name, action_url FROM ohrm_screen ORDER BY module_id");
    
        $existing = $conn->fetchAll("SELECT * FROM ohrm_user_role_screen");
       
    $this->permissions = [];
    foreach ($existing as $row) {
        $this->permissions[$row['user_role_id']][$row['screen_id']] = $row;
    }
   
    if ($request->isMethod('post')) {
        $data = $request->getParameter('permissions');

        if (!is_array($data)) {
            $this->getUser()->setFlash('error', 'Invalid data submitted.');
            $this->redirect('admin/userPermissionrights');
        }

        try {
            $conn->beginTransaction();

            // Clear existing
            $conn->execute("DELETE FROM ohrm_user_role_screen");

            // Insert updated permissions
            foreach ($data as $roleId => $screensList) {
                foreach ($screensList as $screenId => $perm) {
                    $conn->execute("
                        INSERT INTO ohrm_user_role_screen 
                        (user_role_id, screen_id, can_read, can_create, can_update, can_delete)
                        VALUES (?, ?, ?, ?, ?, ?)
                    ", [
                        $roleId,
                        $screenId,
                        isset($perm['read']) ? 1 : 0,
                        isset($perm['create']) ? 1 : 0,
                        isset($perm['update']) ? 1 : 0,
                        isset($perm['delete']) ? 1 : 0,
                    ]);
                }
            }

            $conn->commit();
            $this->getUser()->setFlash('templateMessage', ['success', 'Permissions saved successfully.']);
        } catch (Exception $e) {
            $conn->rollback();
            $this->getUser()->setFlash('templateMessage', ['failure', 'Error: ' . $e->getMessage()]);
        }

        $this->redirect('admin/userPermisionrigts');
    }

    $this->getUser()->setAttribute('pageNumber', $pageNumber);
    $this->_setListComponent($this->roles, $limit, $pageNumber, count($this->roles));

    //existing work below
        // $isPaging = $request->getParameter('pageNo');
        // $sortField = $request->getParameter('sortField');
        // $sortOrder = $request->getParameter('sortOrder');
        // $userId = $request->getParameter('userId');

        // $this->setForm(new SearchSystemUserForm());

        // $pageNumber = $isPaging;
        // if ($userId > 0 && $this->getUser()->hasAttribute('pageNumber')) {
        //     $pageNumber = $this->getUser()->getAttribute('pageNumber');
        // }
        
        // $limit = SystemUser::NO_OF_RECORDS_PER_PAGE;
        // $offset = ($pageNumber >= 1) ? (($pageNumber - 1) * $limit) : ($request->getParameter('pageNo', 1) - 1) * $limit;

        // $searchClues = $this->_setSearchClues($sortField, $sortOrder, $offset, $limit);

        // if (!empty($sortField) && !empty($sortOrder) || $isPaging > 0 || $userId > 0) {
        //     if ($this->getUser()->hasAttribute('searchClues')) {
        //         $searchClues = $this->getUser()->getAttribute('searchClues');
        //         $searchClues['offset'] = $offset;
        //         $searchClues['sortField'] = $sortField;
        //         $searchClues['sortOrder'] = $sortOrder;

        //         $this->form->setDefaultDataToWidgets($searchClues);
        //     }
        // } else {
        //     $this->getUser()->setAttribute('searchClues', $searchClues);
        // }

        // $userIds = UserRoleManagerFactory::getUserRoleManager()->getAccessibleEntityIds('SystemUser');
        
        // $params = array();
        // $this->parmetersForListCompoment = $params;

        // if ($this->getUser()->hasFlash('templateMessage')) {
        //     list($this->messageType, $this->message) = $this->getUser()->getFlash('templateMessage');
        // }

        // if ($request->isMethod('post')) {

        //     if (empty($isPaging)) {

        //         $offset = 0;
        //         $pageNumber = 1;
        //         $this->form->bind($request->getParameter($this->form->getName()));

        //         if ($this->form->isValid()) {

        //             $searchClues = $this->_setSearchClues($sortField, $sortOrder, $offset, $limit);
        //             $this->getUser()->setAttribute('searchClues', $searchClues);
        //         }else{
        //             $this->handleBadRequest();
        //             $this->forwardToSecureAction();
        //         }
        //     }
            

        // }
        
        // $this->getUser()->setAttribute('pageNumber', $pageNumber);
            
        // if (empty($userIds)) {
        //     $systemUserList = array();
        //     $systemUserListCount = 0;
        // } else {
        //     $searchClues['user_ids'] = $userIds;            
        //     $systemUserList = $this->getSystemUserService()->searchSystemUsers($searchClues);
        //     $systemUserListCount = $this->getSystemUserService()->getSearchSystemUsersCount($searchClues);
        // }
 
        // $this->_setListComponent($systemUserList, $limit, $pageNumber, $systemUserListCount);
    }

    /**
     *
     * @param <type> $projectList
     * @param <type> $noOfRecords
     * @param <type> $pageNumber
     */
    private function _setListComponent($systemUserList, $limit, $pageNumber, $recordCount) {
      
        $configurationFactory = $this->getSystemUserHeaderFactory();

        $configurationFactory->setRuntimeDefinitions(array(
            'hasSelectableRows' => true,
            'unselectableRowIds' => array($this->getUser()->getAttribute('user')->getUserId()),
        ));

        ohrmListComponent::setPageNumber($pageNumber);
        ohrmListComponent::setConfigurationFactory($configurationFactory);
        ohrmListComponent::setListData($systemUserList);
        ohrmListComponent::setItemsPerPage($limit);
        ohrmListComponent::setNumberOfRecords($recordCount);
    }

    private function _setSearchClues($sortField, $sortOrder, $offset, $limit) {
        
        $empData = $this->form->getValue('employeeName');
        
        $searchClues = array(
            'userName' => $this->form->getValue('userName'),
            'userType' => $this->form->getValue('userType'),
            'employeeId' => $empData['empId'],
            'status' => $this->form->getValue('status'),
            'location' => $this->form->getValue('location'),
            'sortField' => $sortField,
            'sortOrder' => $sortOrder,
            'offset' => $offset,
            'limit' => $limit
        );


        return $searchClues;
    }
    
    protected function getSystemUserHeaderFactory() {

        return new SystemUserHeaderFactory();
    }

}