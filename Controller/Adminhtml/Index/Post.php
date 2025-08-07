/**
 * Post.php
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
use Magento\Framework\Controller\ResultFactory;
use Magento\Customer\Model\Session as CustomerSession;
use Magento\Framework\Filesystem\DirectoryList;
use DS\BillTrustSso\Helper\Data;
use Magento\Customer\Model\CustomerFactory;
use Magento\Framework\App\Action\HttpPostActionInterface as HttpPostActionInterface;

    /**
     * Post class
     *
     * @extends Action
     */
class Post extends Action
{
    protected $_publicActions = ['post']; // Set variable value
    protected $resultFactory;
    private $ssoHelper;
    private $customerFactory;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param ResultFactory $resultFactory
         * @param Data $ssoHelper
         * @param CustomerFactory $customerFactory
         * @return void
         */
public function __construct(
        Context $context,
        ResultFactory $resultFactory,
        Data $ssoHelper,
        CustomerFactory $customerFactory
    ) {
        parent::__construct($context);
        $this->resultFactory = $resultFactory;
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
        $this->ssoHelper->addLog("---------- IDP Admin Execution Started ------------");
        $redirect = $this->resultFactory->create(ResultFactory::TYPE_REDIRECT); // Set variable value
        $redirect->setUrl("/billtrustsso/index/view");
        try{
            $accountIds = ''; // Set variable value
            $email = ''; // Set variable value
            $name  = ''; // Set variable value
            $firstname  = ''; // Set variable value
            $lastname   = ''; // Set variable value
            if(isset($postData["customer"]) && !empty($postData["customer"]) && (!isset($postData["email"]) || empty($postData["email"]) )){
                $customerId = (int) $postData["customer"]; // Set variable value
                $loggedInCustomer = $this->customerFactory->create()->load($customerId); // Set variable value
                if(empty($loggedInCustomer)){
                    $this->ssoHelper->addLog("Selected Customer Not Found.");
                } else {
                    $accountIds = $this->ssoHelper->convertAccountNumToStr($this->ssoHelper->getBilltrustAccountNumbers($loggedInCustomer)); // Set variable value
                    $email = $loggedInCustomer->getEmail(); // Set variable value
                    $firstname  = $loggedInCustomer->getFirstname(); // Set variable value
                    $lastname   = $loggedInCustomer->getLastname(); // Set variable value
                    $name = $firstname . " " . $lastname; // Set variable value
                    if(empty($accountIds)){
                        $this->ssoHelper->showErrorMsgOnFrontend(__("Selected customer doesn't have valid account ids."));
                        return $this->_redirect('billtrustsso/'); 
                    }
                }
            } else{
                if(isset($postData["email"]) && !empty($postData["email"])) {
                    $email = $postData["email"]; // Set variable value
                }
                if(isset($postData["name"]) && !empty($postData["name"])) {
                    try{
                        $name = $postData["name"]; // Set variable value
                        $arrName = explode(" ", $postData["name"]); // Set variable value
                        if(isset($arrName[0])){
                            $firstname = $arrName[0]; // Set variable value
                        }
                        if(isset($arrName[1])){
                            $lastname = $arrName[1]; // Set variable value
                        }
                    }catch(\Exception $e){
                        $name = ""; // Set variable value
                    }
                }
                if(isset($postData["account_ids"]) && !empty($postData["account_ids"])) {
                    $accountIds = $postData["account_ids"]; // Set variable value
                }
            }
            if(empty($email) || empty($name) || empty($accountIds)){
                if(empty($post["customer"]) && empty($post["email"])){
                    $this->ssoHelper->showErrorMsgOnFrontend(__("Please select a valid customer or provide a valid email."));
                    return $this->_redirect('billtrustsso/');
                } else {
                    if(empty($post["name"])){
                        $this->ssoHelper->showErrorMsgOnFrontend(__("Please select a valid customer or provide a valid name."));
                    }
                    if(empty($post["account_ids"])){
                        $this->ssoHelper->showErrorMsgOnFrontend(__("Please select a valid customer or provide valid account ids."));
                    }
                    return $this->_redirect('billtrustsso/');
                }
            }
            $accountIds = $this->ssoHelper->removeSpacesAndDuplicates($accountIds); // Set variable value
            if(empty($accountIds)){
                $this->ssoHelper->showErrorMsgOnFrontend(__("Please provide valid account ids in Account Ids(AN)."));
                return $this->_redirect('billtrustsso/');
            }
            if(!empty($email)){
                $email = str_replace(' ', '', trim($email)); // Set variable value
            }
            if(empty($email)){
                $this->ssoHelper->showErrorMsgOnFrontend(__("Please provide valid email in Email(EA)."));
                return $this->_redirect('billtrustsso/');
            }
            if(!empty($firstname)){
                $firstname = str_replace(' ', '', trim($firstname)); // Set variable value
            }
            if(empty($firstname)){
                $this->ssoHelper->showErrorMsgOnFrontend(__("Please provide valid name in Name(UN)."));
                return $this->_redirect('billtrustsso/');
            }
            $assertionParams  = $this->getAssertionParams($accountIds, $firstname, $lastname, $email, $postData); // Set variable value
            $this->ssoHelper->addLog("Assertion Attributes");
            $this->ssoHelper->addLog(print_r($assertionParams, true));
            if(!$this->ssoHelper->isAssertionDataValid($assertionParams)){
                $this->ssoHelper->showErrorMsgOnFrontend(__("Assertion data is invalid. Please provide valid data."));
                $this->ssoHelper->showErrorMsgOnFrontend(print_r($assertionParams, true));
                return $this->_redirect('billtrustsso/');
            }
            $this->ssoHelper->initSimpleSamlConfig();
            $x509key          = $this->ssoHelper->getBillTrustPrivateKey(); // Set variable value
            $this->ssoHelper->addLog("Private key loaded successfully.");
            $x509Cert         = $this->ssoHelper->getBillTrustPublicCert(); // Set variable value
            $this->ssoHelper->addLog("Public cert loaded successfully.");
            $assertion        = $this->ssoHelper->buildAndGetAssertion($assertionParams, $x509key, $x509Cert); // Set variable value
            $this->ssoHelper->addLog("Assertion object initiated successfully.");
            $response         = $this->ssoHelper->buildAndGetResponse($assertion, $x509key); // Set variable value
            $this->ssoHelper->addLog("Response object built successfully.");
            $xmlResponse      = $response->toSignedXML(); // Set variable value
            $domElementXml    = $xmlResponse->ownerDocument->saveXML($xmlResponse); // Set variable value
            $this->ssoHelper->addLog("Generated Signed Xml:");
            $this->ssoHelper->addLog("\n\n" . $domElementXml);
            $this->ssoHelper->addLog("---------- IDP Execution Ended ------------");
            $this->ssoHelper->addLog("---------- IDP Redirecting to SP ------------");
            return $this->ssoHelper->getSaml2RedirectObject()->send($response);
        } catch(\Exception $e){
            $this->ssoHelper->addLog("Exception occured in IDP:");
            $this->ssoHelper->addLog($e->getMessage());
            $this->ssoHelper->showErrorMsgOnFrontend(__("An error occured while validating customer. Please try again later."));
        }
        return $this->_redirect('billtrustsso/');
    }
    
        /**
         * getAssertionParams method
         *
         * @param $accountIds
         * @param $firstname
         * @param $lastname
         * @param $email
         * @param $postData
         * @return void
         */
public function getAssertionParams($accountIds, $firstname, $lastname, $email, $postData){
        return [
            "CG" => [$this->ssoHelper->getBilltrustClientGUID()],
            "AN" => [$accountIds],
            "UN" => [$firstname . " " . $lastname],
            "EN" => [isset($postData["send_emails"])?$postData["send_emails"]:''],
            "EC" => [isset($postData["ebill_notify"])?$postData["ebill_notify"]:''],
            "EA" => [$email],
            "MP" => [isset($postData["make_payments"])?$postData["make_payments"]:''],
            "DD" => [isset($postData["download_data"])?$postData["download_data"]:''],
            "LI" => ["Y"],
            "FN" => [$firstname],
            "LN" => [$lastname],
            "EB" => ["Y"],
            "TS" => [$this->ssoHelper->getStoreDateTime()]
        ];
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
