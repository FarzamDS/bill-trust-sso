/**
 * Data.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\BillTrustSso\Helper;
use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;
use Magento\Store\Model\ScopeInterface;
use Magento\Eav\Model\Entity\Attribute\Source\Boolean;
use Magento\Customer\Model\Session as CustomerSession;
use Magento\Framework\Filesystem\DirectoryList;
use Magento\Framework\Stdlib\DateTime\TimezoneInterface;
use Magento\Framework\Message\ManagerInterface;
use Kensium\ERPConnector\Helper\Service;
use Magento\Framework\Stdlib\DateTime\DateTimeFactory;
use Magento\Customer\Api\CustomerRepositoryInterface;
use SAML2\Assertion;
use SAML2\Response;
use SAML2\XML\saml\Issuer;
use RobRichards\XMLSecLibs\XMLSecurityKey;
use SAML2\HTTPRedirect;
use SAML2\HTTPPost;
use SAML2\Utils;
use SAML2\DOMDocumentFactory;
use SAML2\XML\saml\SubjectConfirmation;
use SAML2\XML\saml\SubjectConfirmationData;
use SAML2\XML\saml\NameID;

    /**
     * Data class
     *
     * @extends AbstractHelper
     */
class Data extends AbstractHelper
{
    const BILLTRUST_GENERAL_ENABLE_DISABLE  = 'billtrustsso/general_config/enabledisable';
    const BILLTRUST_GENERAL_REDIRECT_URL    = 'billtrustsso/general_config/billtrust_url';
    const BILLTRUST_GENERAL_CLIENT_GUID     = 'billtrustsso/general_config/billtrust_client_guid';
    const BILLTRUST_EMAIL_NOTIFICATION      = 'billtrustsso/default_notifications_settings/email_notify';
    const BILLTRUST_EMAIL_CONFIRMATIONS     = 'billtrustsso/default_notifications_settings/email_confirmations';
    const BILLTRUST_MAKE_PAYMENT_PRIVILIDGE = 'billtrustsso/default_notifications_settings/make_payments_privilege';
    const BILLTRUST_DOWNLOAD_DATA           = 'billtrustsso/default_notifications_settings/download_data';
    const BILLTRUST_PRIVATE_KEY_NAME        = 'billtrustsso/general_config/billtrust_private_key';
    const BILLTRUST_PUBLIC_CERT_NAME        = 'billtrustsso/general_config/billtrust_public_key';
    const BILLTRUST_KEY_TYPE_PRIVATE        = 'private';
    const BILLTRUST_KEY_TYPE_PUBLIC         = 'public';
    const BILLTRUST_CONFIG_PATH             = "code" . DIRECTORY_SEPARATOR . "Kensium" . DIRECTORY_SEPARATOR . "BillTrustSso" . DIRECTORY_SEPARATOR . "etc";
    const BILLTRUST_CERT_PATH               = 'billtrust_cert';
    const TEST_SP_REDIRECT_DEFAULT_URL      = '/billtrustsso/index/view';
    const BILLTRUST_LOG_FILENAME            = 'billtrustsso_response.log';
    const BILLTRUST_SHOW_INVOICES_ON_MAGENTO = 'billtrustsso/general_config/show_invoices_on_magento';
    private $dir;
    private $customerSession;
    private $timezoneInterface;
    private $messageManager;
    private $service;
    private $customerRepositoryInterface;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param CustomerSession $customerSession
         * @param DirectoryList $dir
         * @param TimezoneInterface $timezoneInterface
         * @param ManagerInterface $messageManager
         * @param Service $service
         * @param DateTimeFactory $dateTimeFactory
         * @param CustomerRepositoryInterface $customerRepositoryInterface
         * @return void
         */
public function __construct(
        Context $context,
        CustomerSession $customerSession,
        DirectoryList $dir,
        TimezoneInterface $timezoneInterface,
        ManagerInterface $messageManager,
        Service $service,
        DateTimeFactory $dateTimeFactory,
        CustomerRepositoryInterface $customerRepositoryInterface
    ){
        parent::__construct($context);
        $this->customerSession   = $customerSession;
        $this->dir = $dir;
        $this->timezoneInterface = $timezoneInterface;
        $this->messageManager    = $messageManager;
        $this->service           = $service;
        $this->dateTimeFactory   = $dateTimeFactory;
        $this->customerRepositoryInterface = $customerRepositoryInterface;
    }
    
        /**
         * isBilltrustEnabled method
         *
         * @param $customer
         * @return void
         */
public function isBilltrustEnabled($customer){
        if($this->scopeConfig->getValue(self::BILLTRUST_GENERAL_ENABLE_DISABLE, ScopeInterface::SCOPE_STORE) == '0'){
            return false;
        }
        if(!empty($customer) && $customer->getBilltrustEnabledisable() != ""){
            if($customer->getBilltrustEnabledisable() == Boolean::VALUE_YES){
                return true;
            }
            return false;
        } else {
            return true;
        }
    }
	
        /**
         * getIssuer method
         * @return void
         */
public function getIssuer(){
        return $this->scopeConfig->getValue(self::BILLTRUST_GENERAL_REDIRECT_URL, ScopeInterface::SCOPE_STORE);
	}
	
        /**
         * getDestinationUrl method
         * @return void
         */
public function getDestinationUrl(){
        return $this->scopeConfig->getValue(self::BILLTRUST_GENERAL_REDIRECT_URL, ScopeInterface::SCOPE_STORE);
	}
    
        /**
         * getBilltrustClientGUID method
         * @return void
         */
public function getBilltrustClientGUID(){
        return $this->scopeConfig->getValue(self::BILLTRUST_GENERAL_CLIENT_GUID, ScopeInterface::SCOPE_STORE);
    }
    function getCustomerRelations($customer)
    {
        $this->addLog('----GetCustomerRelations Request Started----');
        $requestBody = $this->prepareCustomerRelationsRequestData($customer); // Set variable value
        $this->addLog('GetCustomerRelations Payload:');
        $this->addLog(print_r($requestBody, true));
        $shimsResponse = $this->service->getService('GetCustomerRelations')->call($requestBody); // Set variable value
        $this->addLog('GetCustomerRelations Response: ');
        $this->addLog(print_r($shimsResponse, true));
        $this->addLog('----GetCustomerRelations Request Ended----');
        return $shimsResponse;
    }
    function getShimsRelatedAccountsByShimsId($accountId)
    {
        $this->addLog('----GetCustomerRelations Request Started----');
        $requestBody = $this->prepareCustomerRelationsRequestDataCustom($accountId); // Set variable value
        $this->addLog('GetCustomerRelations Payload:');
        $this->addLog(print_r($requestBody, true));
        $shimsResponse = $this->service->getService('GetCustomerRelations')->call($requestBody); // Set variable value
        $this->addLog('GetCustomerRelations Response: ');
        $this->addLog(print_r($shimsResponse, true));
        $this->addLog('----GetCustomerRelations Request Ended----');
        return $shimsResponse;
    }
    
        /**
         * prepareCustomerRelationsRequestData method
         *
         * @param $customer
         * @return void
         */
public function prepareCustomerRelationsRequestData($customer)
    {
        $requestBody = []; // Set variable value
        $requestBody["id"] = $customer->getCustomerErpNumber();
        return $requestBody;
    }
    
        /**
         * prepareCustomerRelationsRequestDataCustom method
         *
         * @param $accountId
         * @return void
         */
public function prepareCustomerRelationsRequestDataCustom($accountId)
    {
        $requestBody = []; // Set variable value
        $requestBody["id"] = $accountId;
        return $requestBody;
    }
    
        /**
         * getAdminEmailNotificationSetting method
         * @return void
         */
public function getAdminEmailNotificationSetting(){
        return $this->scopeConfig->getValue(self::BILLTRUST_EMAIL_NOTIFICATION, ScopeInterface::SCOPE_STORE);
    }
    
        /**
         * getBilltrustEmailNotificationSetting method
         *
         * @param $customer
         * @return void
         */
public function getBilltrustEmailNotificationSetting($customer){
        if($customer->getBilltrustEmailNotify() != ""){
            if($customer->getBilltrustEmailNotify() == Boolean::VALUE_YES){
                return 'Y';
            }
            return 'N';
        }
        if($this->scopeConfig->getValue(self::BILLTRUST_EMAIL_NOTIFICATION, ScopeInterface::SCOPE_STORE) == '1'){
            return 'Y';
        }
        return 'N';
    }
    
        /**
         * getAdminEmailConfirmation method
         * @return void
         */
public function getAdminEmailConfirmation(){
        return $this->scopeConfig->getValue(self::BILLTRUST_EMAIL_CONFIRMATIONS, ScopeInterface::SCOPE_STORE);
    }
    
        /**
         * getBilltrustEmailConfirmation method
         *
         * @param $customer
         * @return void
         */
public function getBilltrustEmailConfirmation($customer){
        if($customer->getBilltrustEmailConfirmations() != ""){
            if($customer->getBilltrustEmailConfirmations() == Boolean::VALUE_YES){
                return 'Y';
            }
            return 'N';
        }
        if($this->scopeConfig->getValue(self::BILLTRUST_EMAIL_CONFIRMATIONS, ScopeInterface::SCOPE_STORE) == '1'){
            return 'Y';
        }
        return 'N';
    }
    
        /**
         * getAdminMakePaymentPrivilege method
         * @return void
         */
public function getAdminMakePaymentPrivilege(){
        return $this->scopeConfig->getValue(self::BILLTRUST_MAKE_PAYMENT_PRIVILIDGE, ScopeInterface::SCOPE_STORE);
    }
    
        /**
         * getBilltrustMakePaymentsPrivilege method
         *
         * @param $customer
         * @return void
         */
public function getBilltrustMakePaymentsPrivilege($customer){
        if($customer->getBilltrustMakePaymentsPrivilege() != ""){
            if($customer->getBilltrustMakePaymentsPrivilege() == Boolean::VALUE_YES){
                return 'Y';
            }
            return 'N';
        }
        if($this->scopeConfig->getValue(self::BILLTRUST_MAKE_PAYMENT_PRIVILIDGE, ScopeInterface::SCOPE_STORE) == '1'){
            return 'Y';
        }
        return 'N';
    }
    
        /**
         * getAdminDownloadData method
         * @return void
         */
public function getAdminDownloadData(){
        return $this->scopeConfig->getValue(self::BILLTRUST_DOWNLOAD_DATA, ScopeInterface::SCOPE_STORE);
    }
    
        /**
         * getBilltrustDownloadData method
         *
         * @param $customer
         * @return void
         */
public function getBilltrustDownloadData($customer){
        if($customer->getBilltrustDownloadData() != ""){
            if($customer->getBilltrustDownloadData() == Boolean::VALUE_YES){
                return 'Y';
            }
            return 'N';
        }
        if($this->scopeConfig->getValue(self::BILLTRUST_DOWNLOAD_DATA, ScopeInterface::SCOPE_STORE) == '1'){
            return 'Y';
        }
        return 'N';
    }
    
        /**
         * removeSpacesAndDuplicates method
         *
         * @param $shimsIds
         * @return void
         */
public function removeSpacesAndDuplicates($shimsIds){
        $shimsIds = trim($shimsIds); // Set variable value
        $shimsIds = str_replace(" ", "", $shimsIds); // Set variable value
        $shimsIds = $this->removeDuplicatesAndZeroFromString($shimsIds); // Set variable value
        return $shimsIds;
    }
    
        /**
         * removeSpacesAndDuplicatesFromArray method
         *
         * @param $shimsIds
         * @return void
         */
public function removeSpacesAndDuplicatesFromArray($shimsIds){
        if (!empty($shimsIds)) {
            $shimsIds = implode(",", $shimsIds); // Set variable value
            $shimsIds = $this->removeSpacesAndDuplicates($shimsIds); // Set variable value
            if (!empty($shimsIds)) {
                $shimsIds = explode(",", $shimsIds); // Set variable value    
            } else {
                $shimsIds = []; // Set variable value
            }
        }
        return $shimsIds;
    }
    
        /**
         * getBilltrustAccountNumbers method
         *
         * @param $customer
         * @return void
         */
public function getBilltrustAccountNumbers($customer){
        $shimsIds = $customer->getBilltrustAccountNumbers(); // Set variable value
        if($shimsIds){ // Check condition
            $shimsIds = $this->removeSpacesAndDuplicates($shimsIds); // Set variable value
        }
        if(empty($shimsIds)) {
            $shimsIds = $customer->getCustomerErpNumber(); // Set variable value
            if($shimsIds){ // Check condition
                $shimsIds = $this->removeSpacesAndDuplicates($shimsIds); // Set variable value
            }
        }
        if(empty($shimsIds)) {
            $this->addLog("Error: getBillTrustAccountNumbers Before SHIMS response");
            $this->addLog("Error: getBillTrustAccountNumbers, no shims or billtrust account numbers found for customer:" . $customer->getId());
            $this->addLog("CustomerId: " . $customer->getId());
            $this->addLog("Customer Account Numbers (AN): " . $customer->getBilltrustAccountNumbers());
            return null;
        }
        $shimsIds = explode(",", $shimsIds); // Set variable value
        $autoLinkEnabled = $customer->getBilltrustAutolinkShimsAccount(); // Set variable value
        if($autoLinkEnabled === "" || $autoLinkEnabled == Boolean::VALUE_YES){ // Check condition
            $relatedShimsIds = []; // Set variable value
            foreach($shimsIds as $shimsId){ // Iterate through items
                $relatedShimsAccounts = $this->getShimsRelatedAccountsByShimsId($shimsId); // Set variable value
                if(!empty($relatedShimsAccounts) && !empty($relatedShimsAccounts["accounts"])){
                    $accountsFound = []; // Set variable value
                    foreach ($relatedShimsAccounts["accounts"] as $relatedShimsAccount) { // Iterate through items
                        if(!empty($relatedShimsAccount) && $relatedShimsAccount["id"] == $shimsId){
                            if($relatedShimsAccount["type"] == "account" || $relatedShimsAccount["type"] == "master"){ // Check condition
                                $accountsFound = $relatedShimsAccounts["accounts"]; // Set variable value
                                break;
                            } elseif($relatedShimsAccount["type"] == "shipTo"){ // Check condition
                                $accountsFound = [$relatedShimsAccount]; // Set variable value
                                break;
                            } else {
                                $this->addLog("Error: getBilltrustAccountNumbers, unknown related shims account type found: " . $relatedShimsAccount["type"] . " - CustomerId:" . $customer->getId());
                                $this->addLog("Shims Related Account: " . " - CustomerId:" . $customer->getId());
                                $this->addLog(print_r($relatedShimsAccount, true));
                                break;
                            }
                        }
                    }
                    if(empty($accountsFound)){
                        $accountsFound = $relatedShimsAccounts["accounts"]; // Set variable value
                    }
                    if(!empty($accountsFound)) {
                        foreach($accountsFound as $account) { // Iterate through items
                            if(!empty($account["id"]) && $account["id"] !== "0") {
                                array_push($relatedShimsIds, $account["id"]);
                            }
                        }
                    }
                }
            }
            if(count($relatedShimsIds) > 0) {
                $shimsIds = array_merge($shimsIds, $relatedShimsIds); // Set variable value
            }
        }
        $shimsIds = implode(",", $shimsIds); // Set variable value
        $shimsIds = $this->removeSpacesAndDuplicates($shimsIds); // Set variable value
        if(empty($shimsIds)){
            $this->addLog("Error: getBillTrustAccountNumbers After SHIMS response");
            $this->addLog("Error: getBillTrustAccountNumbers, no shims or billtrust account numbers found for customerId: " . $customer->getId());
            $this->addLog("Shims Ids: " . $shimsIds);
            return null;
        }
        return $shimsIds;
    }
    
        /**
         * convertAccountNumToStr method
         *
         * @param $accounts
         * @return void
         */
public function convertAccountNumToStr($accounts){
        if(is_string($accounts)){
            return $this->removeDuplicatesAndZeroFromString($accounts);
        }
        $response = ""; // Set variable value
        if(!empty($accounts)){
            foreach($accounts as $key => $account){ // Iterate through items
                if($key > 0){ // Check condition
                    $response .= ","; // Set variable value
                }
                $response .= $account;
            }
        }
        return $this->removeDuplicatesAndZeroFromString($response);
    }
    
        /**
         * removeDuplicatesAndZeroFromString method
         *
         * @param $string
         * @return void
         */
public function removeDuplicatesAndZeroFromString($string){
        if(!is_string($string) || empty($string)){
            return '';
        }
        $array = explode(",", $string); // Set variable value
        $withoutDuplicatesArray = $this->removeDuplicatesAndZero($array); // Set variable value
        $withoutDuplicatesStr = ''; // Set variable value
        if(!empty($withoutDuplicatesArray)){
            $withoutDuplicatesStr = implode(",", $withoutDuplicatesArray); // Set variable value
        }
        return $withoutDuplicatesStr;
    }
    
        /**
         * removeDuplicatesAndZero method
         *
         * @param $array
         * @return void
         */
public function removeDuplicatesAndZero($array){
        if(empty($array)){
            return $array;
        }
        $withoutDuplicates = []; // Set variable value
        foreach($array as $value){ // Iterate through items
            if(!empty($value) && $value != 0){
                $withoutDuplicates[trim($value)] = $value;
            }
        }
        return $withoutDuplicates;
    }
    
        /**
         * getLoggedInCustomer method
         * @return void
         */
public function getLoggedInCustomer(){
        return $this->customerSession->getCustomer();
    }
    
        /**
         * isCustomerLoggedIn method
         * @return void
         */
public function isCustomerLoggedIn(){
        return $this->customerSession->isLoggedIn();
    }
    
        /**
         * getSaml2ResponseObject method
         * @return void
         */
public function getSaml2ResponseObject(){
        return new Response;
    }
    
        /**
         * getCertificateDirectoryPath method
         * @return void
         */
public function getCertificateDirectoryPath(){
        return $this->dir->getPath('var') . DIRECTORY_SEPARATOR . self::BILLTRUST_CERT_PATH;
    }
    
        /**
         * getBillTrustPrivateKey method
         * @return void
         */
public function getBillTrustPrivateKey(){
        $filename = $this->scopeConfig->getValue(self::BILLTRUST_PRIVATE_KEY_NAME, ScopeInterface::SCOPE_STORE); // Set variable value
        $certPath = $this->getCertificateDirectoryPath() . DIRECTORY_SEPARATOR . $filename; // Set variable value
        $x509key  = $this->loadAndGetKey($certPath, self::BILLTRUST_KEY_TYPE_PRIVATE, true, false); // Set variable value
        return $x509key;
    }
    
        /**
         * getBillTrustPublicCert method
         * @return void
         */
public function getBillTrustPublicCert(){
        $filename = $this->scopeConfig->getValue(self::BILLTRUST_PUBLIC_CERT_NAME, ScopeInterface::SCOPE_STORE); // Set variable value
        $cert2Path = $this->getCertificateDirectoryPath() . DIRECTORY_SEPARATOR . $filename; // Set variable value
        $x509Cert  = $this->loadAndGetKey($cert2Path, self::BILLTRUST_KEY_TYPE_PUBLIC, true, true); // Set variable value
        return $x509Cert;
    }
    
        /**
         * loadAndGetKey method
         *
         * @param $keyPath
         * @param $type
         * @param $isFile = false
         * @param $isCert = false
         * @return void
         */
public function loadAndGetKey($keyPath, $type, $isFile = false, $isCert = false){
        $x509key = new XMLSecurityKey(XMLSecurityKey::RSA_SHA1, ["type" => $type]); // Set variable value
        $x509key->loadkey($keyPath, $isFile, $isCert);
        return $x509key;
    }
    
        /**
         * getSaml2AssertionObject method
         * @return void
         */
public function getSaml2AssertionObject(){
        return new Assertion;
    }
    
        /**
         * buildAndGetAssertion method
         *
         * @param $assertionParams
         * @param $x509key
         * @param $x509Cert
         * @return void
         */
public function buildAndGetAssertion($assertionParams, $x509key, $x509Cert){
        $issuer = $this->getSaml2IssuerObject(); // Set variable value
        $issuer->setValue($this->getIssuer());
        $stringCert = $x509Cert->getX509Certificate(); // Set variable value
        $assertion = $this->getSaml2AssertionObject(); // Set variable value
        $assertion->setAttributes($assertionParams);
        $assertion->setSignatureKey($x509key);
        $assertion->setEncryptionKey($x509key);
        $assertion->setCertificates([$stringCert]);
        $assertion->setIssuer($issuer);
        $nameId = new NameID; // Set variable value
        $nameId->setFormat("urn:oasis:names:tc:SAML:1.1:nameid-format:emailAddress");
        $nameId->setValue($assertionParams["EA"][0]);
        $assertion->setNameId($nameId);
        $SubjectConfirmationData = new SubjectConfirmationData; // Set variable value
        $SubjectConfirmationData->setRecipient("");
        $SubjectConfirmationData->setNotOnOrAfter(time() + 3600);
        $SubjectConfirmation = new SubjectConfirmation; // Set variable value
        $SubjectConfirmation->setSubjectConfirmationData($SubjectConfirmationData);
        $SubjectConfirmation->setMethod("urn:oasis:names:tc:SAML:2.0:cm:bearer");
        $assertion->setSubjectConfirmation([$SubjectConfirmation]);
        $assertion->setNotBefore(time() - 200);
        $assertion->setNotOnOrAfter(time() + 3600);
        $assertion->setValidAudiences([""]);
        $assertion->setAuthnInstant(time() - 200);
        $assertion->setAuthnContextClassRef("urn:oasis:names:tc:SAML:2.0:ac:classes:Password");
        $assertion->setSessionNotOnOrAfter(time() + 3600);
        $assertion->setSessionIndex(time());
        return $assertion;
    }
    
        /**
         * getSaml2IssuerObject method
         * @return void
         */
public function getSaml2IssuerObject(){
        return new Issuer;
    }
    
        /**
         * buildAndGetResponse method
         *
         * @param $assertion
         * @param $x509key
         * @return void
         */
public function buildAndGetResponse($assertion, $x509key){
        $response = $this->getSaml2ResponseObject(); // Set variable value
        $issuer   = $this->getSaml2IssuerObject(); // Set variable value
        $issuer->setValue($this->getIssuer());
        $response->setIssuer($issuer);
        $response->setAssertions([$assertion]);
        $response->setDestination($this->getDestinationUrl());
        return $response;
    }
    
        /**
         * getSaml2RedirectObject method
         * @return void
         */
public function getSaml2RedirectObject(){
        return new HTTPPost;
    }
    
        /**
         * getStoreDateTime method
         * @return void
         */
public function getStoreDateTime(){
        return $this->timezoneInterface->date()->format('Y-m-d H:i:s');
    }
    
        /**
         * initSimpleSamlConfig method
         * @return void
         */
public function initSimpleSamlConfig(){
        $varPath = $this->dir->getPath('app') . DIRECTORY_SEPARATOR .  self::BILLTRUST_CONFIG_PATH; // Set variable value
        putenv("SIMPLESAMLPHP_CONFIG_DIR=" . $varPath);
    }
    
        /**
         * validateSignature method
         *
         * @param $domDocument
         * @param $x509Cert
         * @return void
         */
public function validateSignature($domDocument, $x509Cert){
        try{
            $signatureElement = $domDocument->getElementsByTagNameNS('http:
            $signatureData = Utils::validateElement($signatureElement->parentNode); // Set variable value
            Utils::validateSignature($signatureData, $x509Cert);
        } catch(\Exception $e){
            $this->addLog("Error occured while validating signature");
            $this->addLog($e->getMessage());
            return false;
        }
        return true;
    }
    
        /**
         * getDecodedXmlFromParams method
         *
         * @param $params
         * @return void
         */
public function getDecodedXmlFromParams($params){
        if(!isset($params["SAMLResponse"]) || empty($params["SAMLResponse"])){
            throw new \Exception("No SAMLResponse found in params.");
        }
        $decodedXml = base64_decode($params["SAMLResponse"]); // Set variable value
        return $decodedXml;
    }
    
        /**
         * getDomDocumentFromXml method
         *
         * @param $xml
         * @return void
         */
public function getDomDocumentFromXml($xml){
        $domDocument = DOMDocumentFactory::create(); // Set variable value
        $domDocument->loadXML($xml);
        return $domDocument;
    }
    
        /**
         * showSuccessMsgOnFrontend method
         *
         * @param $msg
         * @return void
         */
public function showSuccessMsgOnFrontend($msg){
        $this->messageManager->addSuccess($msg);
    }
    
        /**
         * showErrorMsgOnFrontend method
         *
         * @param $msg
         * @return void
         */
public function showErrorMsgOnFrontend($msg){
        $this->messageManager->addError($msg);
    }
    
        /**
         * getTestSPRedirectUrl method
         * @return void
         */
public function getTestSPRedirectUrl(){
        return self::TEST_SP_REDIRECT_DEFAULT_URL;
    }
    
        /**
         * getShowInvoiceOnMagento method
         * @return void
         */
public function getShowInvoiceOnMagento(){
        return $this->scopeConfig->getValue(self::BILLTRUST_SHOW_INVOICES_ON_MAGENTO, ScopeInterface::SCOPE_STORE);
    }
    
        /**
         * addLog method
         *
         * @param $msg
         * @return void
         */
public function addLog($msg){
        $writer = new \Zend_Log_Writer_Stream(BP . '/var/log/' . self::BILLTRUST_LOG_FILENAME); // Set variable value
        $logger = new \Zend_Log(); // Set variable value
        $logger->addWriter($writer);
        $logger->info($msg);
    }
    
        /**
         * isAssertionDataValid method
         *
         * @param $assertionParams
         * @return void
         */
public function isAssertionDataValid($assertionParams){
        if(empty($assertionParams)){
            return false;
        }
        foreach($assertionParams as $attribName => $attribValue){ // Iterate through items
            if(empty($attribValue) || empty(end($attribValue))){
                $this->addLog("isAssertionDataValid: Invalid value present for assertion attribute(".$attribName."): " . print_r($attribValue, true)); // Set variable value
                return false;
            }
        }
        return true;
    }
    
        /**
         * getAssertionParams method
         *
         * @param $customer
         * @return void
         */
public function getAssertionParams($customer){
        if(empty($customer)){
            return [];
        }
        return [
            "CG" => [$this->getBilltrustClientGUID()],
            "AN" => [$this->getBilltrustAccountNumbers($customer)],
            "UN" => [$customer->getFirstname() . " " . $customer->getLastname()],
            "EN" => [$this->getBilltrustEmailNotificationSetting($customer)],
            "EC" => [$this->getBilltrustEmailConfirmation($customer)],
            "EA" => [$customer->getEmail()],
            "MP" => [$this->getBilltrustMakePaymentsPrivilege($customer)],
            "DD" => [$this->getBilltrustDownloadData($customer)],
            "LI" => ["Y"],
            "FN" => [$customer->getFirstname()],
            "LN" => [$customer->getLastname()],
            "EB" => ["Y"],
            "TS" => [$this->getStoreDateTime()]
        ];
    }
    
        /**
         * getBillTrustPermissions method
         * @return void
         */
public function getBillTrustPermissions(){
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
    
        /**
         * updateBilltrustLastLoginDateTimeToCurrentDateTime method
         *
         * @param $customer
         * @return void
         */
public function updateBilltrustLastLoginDateTimeToCurrentDateTime($customer){
        try{
            if(!empty($customer)){
                $currentDateTime = $this->getCurrentGMTDateTime(); // Set variable value
                $customerDataModel = $customer->getDataModel(); // Set variable value
                if(!empty($customerDataModel) && !empty($currentDateTime)){
                    $customerDataModel->setCustomAttribute('billtrust_last_login_date', $currentDateTime);
                    $this->saveCustomerByDataModel($customer->getId(), $customerDataModel);
                }
            }
        } catch(\Exception $e){
        }
    }
    
        /**
         * getCurrentGMTDateTime method
         * @return void
         */
public function getCurrentGMTDateTime()
    {
        $dateModel = $this->dateTimeFactory->create(); // Set variable value
        return $dateModel->gmtDate();
    }
    
        /**
         * saveCustomerByDataModel method
         *
         * @param $customerId
         * @param $customerDataModel
         * @return void
         */
public function saveCustomerByDataModel($customerId, $customerDataModel){
        try{
            $this->customerRepositoryInterface->save($customerDataModel);
        }catch(\Exception $e){
            $this->addLog("ErrorSaveCustomerByDataModel(CustomerId" . $customerId . "): " . $e->getMessage());
        }
    }
}
