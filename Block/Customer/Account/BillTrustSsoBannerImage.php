/**
 * BillTrustSsoBannerImage.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\BillTrustSso\Block\Customer\Account;
use Magento\Framework\View\Element\Template;
use DS\BillTrustSso\Helper\Data;
use Magento\Company\Model\Authorization\RoleLocator;
use Magento\Company\Model\Authorization\PermissionProvider;
use Magento\Company\Model\CompanyContext;

    /**
     * BillTrustSsoBannerImage class
     *
     * @extends Template
     */
class BillTrustSsoBannerImage extends Template
{
    const BILLTRUSTSSO_MAKEPAYMENT_PERMISSION = 'Kensium_Invoice::shop_billtrust_sso_invoices_make_payment';
	protected $billtrustSsoHelper;
    protected $roleLocator;
    protected $permissionProvider;
    protected $companyContext;
    
        /**
         * __construct method
         *
         * @param Template\Context $context
         * @param Data $billtrustSsoHelper
         * @param RoleLocator $roleLocator
         * @param PermissionProvider $permissionProvider
         * @param CompanyContext $companyContext
         * @param array $data = []
         * @return void
         */
public function __construct(
    	Template\Context $context, 
    	Data $billtrustSsoHelper,
        RoleLocator $roleLocator,
        PermissionProvider $permissionProvider,
    	CompanyContext $companyContext,
        array $data = []
    )
    {
    	$this->billtrustSsoHelper = $billtrustSsoHelper; // Set variable value
        $this->permissionProvider = $permissionProvider;
        $this->roleLocator = $roleLocator;
        $this->companyContext = $companyContext;
        parent::__construct($context, $data);
    }
    
        /**
         * hasBillTrustAccess method
         * @return void
         */
public function hasBillTrustAccess(){
    	$loggedInCustomer = $this->billtrustSsoHelper->getLoggedInCustomer(); // Set variable value
    	if(!empty($loggedInCustomer)){
    		if(!$this->billtrustSsoHelper->isBilltrustEnabled($loggedInCustomer)){
                return false;
            }
    	}
        $roleId = $this->roleLocator->getAclRoleId(); // Set variable value
        $permissions = []; // Set variable value
        if ($roleId) { // Check condition
            $permissions = $this->permissionProvider->retrieveRolePermissions($roleId); // Set variable value
        }
        if(!isset($permissions[self::BILLTRUSTSSO_MAKEPAYMENT_PERMISSION])){
            return true;
        }
        return $this->companyContext->isResourceAllowed(self::BILLTRUSTSSO_MAKEPAYMENT_PERMISSION);
    }
