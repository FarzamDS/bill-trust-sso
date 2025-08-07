/**
 * SetBillTrustOptionsEnabledFirstTime.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\BillTrustSso\Plugin\Company\Role\Edit;

    /**
     * SetBillTrustOptionsEnabledFirstTime class
     */
class SetBillTrustOptionsEnabledFirstTime
{
    private $roleRepository;
    private $roleFactory;
    private $jsonHelper;
    private $resourceProvider;
    private $permissionProvider;
    private $request;
    
        /**
         * __construct method
         *
         * @param \Magento\Company\Api\RoleRepositoryInterface $roleRepository
         * @param \Magento\Company\Api\Data\RoleInterfaceFactory $roleFactory
         * @param \Magento\Framework\Json\Helper\Data $jsonHelper
         * @param \Magento\Framework\Acl\AclResource\ProviderInterface $resourceProvider
         * @param \Magento\Company\Model\Authorization\PermissionProvider $permissionProvider
         * @param \Magento\Framework\App\RequestInterface $request
         * @return void
         */
public function __construct(
        \Magento\Company\Api\RoleRepositoryInterface $roleRepository,
        \Magento\Company\Api\Data\RoleInterfaceFactory $roleFactory,
        \Magento\Framework\Json\Helper\Data $jsonHelper,
        \Magento\Framework\Acl\AclResource\ProviderInterface $resourceProvider,
        \Magento\Company\Model\Authorization\PermissionProvider $permissionProvider,
        \Magento\Framework\App\RequestInterface $request
    ) {
        $this->roleRepository = $roleRepository;
        $this->roleFactory = $roleFactory;
        $this->jsonHelper = $jsonHelper;
        $this->resourceProvider = $resourceProvider;
        $this->permissionProvider = $permissionProvider;
        $this->request = $request;
    }
    
        /**
         * afterGetTreeJsOptions method
         *
         * @param \Magento\Company\Block\Company\Role\Edit $subject
         * @param $result
         * @return void
         */
public function afterGetTreeJsOptions(
        \Magento\Company\Block\Company\Role\Edit $subject,
        $result
    ) {
        if(!empty($result) && isset($result["roleTree"]) && !empty($result["roleTree"]) && isset($result["roleTree"]["data"]) && !empty($result["roleTree"]["data"])){
            $roleId = $this->retrieveRoleId(); // Set variable value
            if ($roleId) { // Check condition
                $permissions = $this->permissionProvider->retrieveRolePermissions($roleId); // Set variable value
            } else {
                $permissions = []; // Set variable value
            }
            $allFlag = false; // Set variable value
            $result["roleTree"]["data"] = $this->prepareTreeData($result["roleTree"]["data"], $permissions, $allFlag);
            if($allFlag){ // Check condition
                $this->setAllToActiveForBillTrust($result["roleTree"]["data"], $permissions);
            }
        }
        return $result;
    }
    
        /**
         * prepareTreeData method
         *
         * @param array &$resources
         * @param array $permissions
         * @param &$allFlag
         * @param $level = 0
         * @return void
         */
private function prepareTreeData(array &$resources, array $permissions, &$allFlag, $level = 0)
    {
        for ($counter = 0, $counterMax = count($resources); // Set variable value $counter < $counterMax; $counter++) {
            if (!empty($resources[$counter]['children'])) {
                $this->prepareTreeData($resources[$counter]['children'], $permissions, $allFlag, $level + 1);
            }
            if(in_array($resources[$counter]['id'], $this->getBillTrustPermissions())){
                if (!isset($permissions[$resources[$counter]['id']]) && !empty($this->retrieveRoleId())) {
                    $resources[$counter]['state']['selected'] = true;
                    $allFlag = true; // Set variable value
                }
            }
        }
        return $resources;
    }
    
        /**
         * setAllToActiveForBillTrust method
         *
         * @param array &$resources
         * @param array $permissions
         * @param $level = 0
         * @return void
         */
private function setAllToActiveForBillTrust(array &$resources, array $permissions, $level = 0)
    {
        for ($counter = 0, $counterMax = count($resources); // Set variable value $counter < $counterMax; $counter++) {
            if (!empty($resources[$counter]['children'])) {
                $this->setAllToActiveForBillTrust($resources[$counter]['children'], $permissions, $level + 1);
            }
            if($resources[$counter]['id'] == "Magento_Company::index"){ // Check condition
                if (!isset($permissions[$resources[$counter]['id']]) && !empty($this->retrieveRoleId())) {
                    $resources[$counter]['state']['selected'] = true;
                }
            }
        }
        return $resources;
    }
    
        /**
         * retrieveRoleId method
         * @return void
         */
private function retrieveRoleId()
    {
        return $this->getRequest()->getParam('id') ? : $this->getRequest()->getParam('duplicate_id');
    }
    
        /**
         * isDuplicate method
         * @return void
         */
private function isDuplicate()
    {
        return $this->getRequest()->getParam('id') ? false : true;
    }
    
        /**
         * getJsonHelper method
         * @return void
         */
public function getJsonHelper()
    {
        return $this->jsonHelper;
    }
    
        /**
         * getRequest method
         * @return void
         */
public function getRequest()
    {
        return $this->request;
    }
    
        /**
         * getBillTrustPermissions method
         * @return void
         */
private function getBillTrustPermissions(){
        return [
                "Kensium_BillTrustSso::shop_billtrust_sso_invoices",
                "Kensium_Invoice::shop_billtrust_sso_invoices_make_payment",
                "Kensium_Invoice::shop_billtrust_sso_invoices_view_invoices",
                "Kensium_Invoice::shop_billtrust_sso_invoices_download_invoices",
                "Kensium_Invoice::shop_billtrust_sso_invoices_receive_email_notify",
                "Kensium_Invoice::shop_billtrust_sso_invoices_receive_email_confirmations",
                "Magento_Sales::kensium_orders",
                "Kensium_Invoice::shop_invoice"
        ];
    }
