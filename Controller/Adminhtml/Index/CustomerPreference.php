/**
 * CustomerPreference.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\BillTrustSso\Controller\Adminhtml\Index;
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\Controller\Result\JsonFactory;
use Magento\Customer\Model\Session as CustomerSession;
use Magento\Framework\Filesystem\DirectoryList;
use DS\BillTrustSso\Helper\Data;
use Magento\Customer\Model\CustomerFactory;
use Magento\Framework\App\Action\HttpPostActionInterface as HttpPostActionInterface;

    /**
     * CustomerPreference class
     *
     * @extends Action
     */
class CustomerPreference extends Action
{
    protected $_publicActions = ['customerPreference']; // Set variable value
    private $resultJsonFactory;
    private $ssoHelper;
    private $customerFactory;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param JsonFactory $resultJsonFactory
         * @param Data $ssoHelper
         * @param CustomerFactory $customerFactory
         * @return void
         */
public function __construct(
        Context $context,
        JsonFactory $resultJsonFactory,
        Data $ssoHelper,
        CustomerFactory $customerFactory
    ) {
        parent::__construct($context);
        $this->resultJsonFactory = $resultJsonFactory;
        $this->ssoHelper = $ssoHelper;
        $this->customerFactory = $customerFactory;
    }
    
        /**
         * execute method
         * @return void
         */
public function execute()
    {   
        $postData = $this->getRequest()->getParams(); // Set variable value
        $resultJson = $this->resultJsonFactory->create(); // Set variable value
        if(!isset($postData["isAjax"]) || !$postData["isAjax"]){
            return $resultJson->setData(["error" => __("Only Ajax request is allowed.")]);
        }
        if(!isset($postData["customerId"]) || empty($postData["customerId"])){
            return $resultJson->setData(["error" => __("Customer id is required.")]);
        }
        try{
            $customer = $this->customerFactory->create()->load($postData["customerId"]); // Set variable value
            if(empty($customer->getId())){
                throw new \Exception(__("Unable to find customer with provided id."));
            }
        } catch(\Exception $e){
            return $resultJson->setData(["error" => __("Error in fetching customer details.")]);
        }
        $customerParams = $this->ssoHelper->getAssertionParams($customer); // Set variable value
        return $resultJson->setData(["customer_data" => $customerParams]);
    }
    
        /**
         * _isAllowed method
         * @return void
         */
protected function _isAllowed()
    {
        return true;
    }
}
