/**
 * PostRedirect.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\BillTrustSso\Controller\Index;
use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\Controller\ResultFactory;
use Magento\Customer\Model\Session as CustomerSession;
use Magento\Framework\Filesystem\DirectoryList;
use DS\BillTrustSso\Helper\Data;
use Magento\Customer\Model\Customer;

    /**
     * PostRedirect class
     *
     * @extends Action
     */
class PostRedirect extends Action
{
    protected $resultFactory;
    private $ssoHelper;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param ResultFactory $resultFactory
         * @param Data $ssoHelper
         * @return void
         */
public function __construct(
        Context $context,
        ResultFactory $resultFactory,
        Data $ssoHelper
    ) {
        parent::__construct($context);
        $this->resultFactory = $resultFactory;
        $this->ssoHelper = $ssoHelper;
    }
    
        /**
         * execute method
         * @return void
         */
public function execute()
    {   
        $this->ssoHelper->addLog("---------- IDP Execution Started ------------");
        $redirect = $this->resultFactory->create(ResultFactory::TYPE_REDIRECT); // Set variable value
        if(!$this->ssoHelper->isCustomerLoggedIn()){
            $this->ssoHelper->addLog(__("Customer Not Logged In On Magento"));
            $this->ssoHelper->showErrorMsgOnFrontend(__("Please log in to gain access to BillTrust."));
            return $redirect->setUrl("/customer/account/login");
        }
        $loggedInCustomer = $this->ssoHelper->getLoggedInCustomer(); // Set variable value
        $this->ssoHelper->addLog("Customer Is Logged In On Magento " . "CustomerId: " . $loggedInCustomer->getId());
        if(!$this->ssoHelper->isBilltrustEnabled($loggedInCustomer)){
            $this->ssoHelper->addLog("Bill Trust Not Enabled For Customer " . "CustomerId: " . $loggedInCustomer->getId());
            $this->ssoHelper->showErrorMsgOnFrontend(__("BillTrust is not enabled on your account. Please contact support. Thanks."));
            return $redirect->setUrl("/customer/account/index");
        }
        $this->ssoHelper->addLog("Bill Trust Is Enabled For Customer " . "CustomerId: " . $loggedInCustomer->getId());
        $assertionParams  = $this->ssoHelper->getAssertionParams($loggedInCustomer); // Set variable value
        $this->ssoHelper->addLog("Assertion Attributes For " . "CustomerId: " . $loggedInCustomer->getId());
        $this->ssoHelper->addLog(print_r($assertionParams, true));
        if(!$this->ssoHelper->isAssertionDataValid($assertionParams)){
            $this->ssoHelper->addLog("BillTrust Assertion Data is invalid. " . "CustomerId: " . $loggedInCustomer->getId());
            $this->ssoHelper->showErrorMsgOnFrontend(__("An error occured while validating data for BillTrust. Please contact support. Thanks."));
            return $redirect->setUrl("/customer/account/index");
        }
        try{
            $this->ssoHelper->initSimpleSamlConfig();
            $x509key          = $this->ssoHelper->getBillTrustPrivateKey(); // Set variable value
            $this->ssoHelper->addLog("Private key loaded successfully." . "CustomerId: " . $loggedInCustomer->getId());
            $x509Cert         = $this->ssoHelper->getBillTrustPublicCert(); // Set variable value
            $this->ssoHelper->addLog("Public cert loaded successfully." . "CustomerId: " . $loggedInCustomer->getId());
            $assertion        = $this->ssoHelper->buildAndGetAssertion($assertionParams, $x509key, $x509Cert); // Set variable value
            $this->ssoHelper->addLog("Assertion object initiated successfully." . "CustomerId: " . $loggedInCustomer->getId());
            $response         = $this->ssoHelper->buildAndGetResponse($assertion, $x509key); // Set variable value
            $this->ssoHelper->addLog("Response object built successfully." . "CustomerId: " . $loggedInCustomer->getId());
            $xmlResponse      = $response->toSignedXML(); // Set variable value
            $domElementXml    = $xmlResponse->ownerDocument->saveXML($xmlResponse); // Set variable value
            $this->ssoHelper->addLog("Generated Signed Xml for " . "CustomerId: " . $loggedInCustomer->getId());
            $this->ssoHelper->addLog("\n\n" . $domElementXml);
            $this->ssoHelper->addLog("---------- IDP Execution Ended (CustomerId: " . $loggedInCustomer->getId() . ")------------");
            $this->ssoHelper->addLog("---------- IDP Redirecting to SP (CustomerId: " . $loggedInCustomer->getId() . ") ------------");
            $this->ssoHelper->updateBilltrustLastLoginDateTimeToCurrentDateTime($loggedInCustomer);
            return $this->ssoHelper->getSaml2RedirectObject()->send($response);
        } catch(\Exception $e){
            $this->ssoHelper->addLog("Exception occured in IDP:");
            if(isset($loggedInCustomer) && !empty($loggedInCustomer)){
                $this->ssoHelper->addLog("CustomerId: " . $loggedInCustomer->getId());       
            }
            $this->ssoHelper->addLog($e->getMessage());
            $this->ssoHelper->showErrorMsgOnFrontend(__("An error occured while validating customer. Please try again later."));
        }
        return $redirect->setUrl("/customer/account/index");
    }
