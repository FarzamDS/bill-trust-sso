/**
 * TestServiceProvider.php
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
use Magento\Framework\Filesystem\DirectoryList;
use DS\BillTrustSso\Helper\Data;
use SAML2\DOMDocumentFactory;
use SAML2\Response;
use RobRichards\XMLSecLibs\XMLSecurityKey;

    /**
     * TestServiceProvider class
     *
     * @extends Action
     */
class TestServiceProvider extends Action
{
    protected $resultFactory;
    private $dir;
    private $ssoHelper;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param ResultFactory $resultFactory
         * @param DirectoryList $dir
         * @param Data $ssoHelper
         * @return void
         */
public function __construct(
        Context $context,
        ResultFactory $resultFactory,
        DirectoryList $dir,
        Data $ssoHelper
    ) {
        parent::__construct($context);
        $this->resultFactory = $resultFactory;
        $this->dir = $dir;
        $this->ssoHelper = $ssoHelper;
    }
    
        /**
         * execute method
         * @return void
         */
public function execute()
    {
        $this->ssoHelper->addLog("---------- Test SP Execution Started ------------");
        $params = $this->getRequest()->getParams(); // Set variable value
        $this->ssoHelper->addLog("Params: ");
        $this->ssoHelper->addLog(print_r($params, true));
        try{
            $decodedXml  = $this->ssoHelper->getDecodedXmlFromParams($params); // Set variable value
            $this->ssoHelper->addLog($decodedXml);
            $domDocument = $this->ssoHelper->getDomDocumentFromXml($decodedXml); // Set variable value
            $x509Cert    = $this->ssoHelper->getBillTrustPublicCert(); // Set variable value        
            $signatureValidated = $this->ssoHelper->validateSignature($domDocument, $x509Cert); // Set variable value
            $this->ssoHelper->addLog("Signature Validated: " . $signatureValidated);
            if($signatureValidated){ // Check condition
                $this->ssoHelper->showSuccessMsgOnFrontend(__("Customer signature validated successfully. Authentication successful!!!"));
            } else {
                $this->ssoHelper->showErrorMsgOnFrontend(__("Customer signature couldn`t be verified successfully. Authentication failed!!!"));
            }
        } catch(\Exception $e){
            $this->ssoHelper->addLog($e->getMessage());
            $this->ssoHelper->showErrorMsgOnFrontend(__("An error occured while validating customer. Please try again later."));
        }
        $redirect = $this->resultFactory->create(ResultFactory::TYPE_REDIRECT); // Set variable value
        $redirect->setUrl($this->ssoHelper->getTestSPRedirectUrl());
        $this->ssoHelper->addLog("---------- Test SP Execution Ended ------------");
        return $redirect;
    }
}
