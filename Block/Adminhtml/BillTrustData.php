/**
 * BillTrustData.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\BillTrustSso\Block\Adminhtml;
use Magento\Backend\Block\Template;
use Magento\Framework\App\ObjectManager;
use Magento\Framework\Json\Helper\Data as JsonHelper;
use Magento\Directory\Helper\Data as DirectoryHelper;
use Magento\Customer\Model\ResourceModel\Customer\CollectionFactory;
use \Magento\Company\Api\CompanyManagementInterface;

    /**
     * BillTrustData class
     *
     * @extends Template
     */
class BillTrustData extends Template
{
    private $customerCollectionFactory;
    private $companyRepository;
    
        /**
         * __construct method
         *
         * @param Template\Context $context
         * @param CollectionFactory $customerCollectionFactory
         * @param CompanyManagementInterface $companyRepository
         * @param array $data = []
         * @param ?JsonHelper $jsonHelper = null
         * @param ?DirectoryHelper $directoryHelper = null
         * @return void
         */
public function __construct(
        Template\Context $context,
        CollectionFactory $customerCollectionFactory,
        CompanyManagementInterface $companyRepository,
        array $data = [],
        ?JsonHelper $jsonHelper = null,
        ?DirectoryHelper $directoryHelper = null
    ) {
        $this->customerCollectionFactory = $customerCollectionFactory; // Set variable value
        $this->companyRepository = $companyRepository;
        parent::__construct(
            $context,
            $data,
            $jsonHelper,
            $directoryHelper
        );
    }
    
        /**
         * getCustomers method
         * @return void
         */
public function getCustomers()
    {
        $formatCustomers = []; // Set variable value
        $emptyCompany    = []; // Set variable value
        $customers = $this->customerCollectionFactory->create(); // Set variable value
        if(!empty($customers)) {
            foreach ($customers as  $customer) { // Iterate through items
                $company = $this->getCustomerCompany($customer); // Set variable value
                $companyName = !empty($company)?$company->getCompanyName():""; // Set variable value
                if(!empty($companyName)){
                    $formatCustomers[] = [
                        "id" => $customer->getId(),
                        "company" => $companyName,
                        "name" => $customer->getFirstname() . " " . $customer->getLastname(),
                        "email" => $customer->getEmail()
                    ];
                } else {
                    $emptyCompany[] = [
                        "id" => $customer->getId(),
                        "company" => "",
                        "name" => $customer->getFirstname() . " " . $customer->getLastname(),
                        "email" => $customer->getEmail()
                    ];
                }
            }
        }
        $this->sortByCompany($formatCustomers);
        return array_merge($formatCustomers, $emptyCompany);
    }
    
        /**
         * getCustomerFormatTitle method
         *
         * @param $customer
         * @return void
         */
public function getCustomerFormatTitle($customer){
        return $customer["company"] . " - " .
               $customer["name"] . " " .
               "&lt;" . $customer["email"] . "&gt;";
    }
    
        /**
         * getCustomerCompany method
         *
         * @param $customer
         * @return void
         */
public function getCustomerCompany($customer){
        return $this->companyRepository->getByCustomerId($customer->getId());
    }
    
        /**
         * sortByCompany method
         *
         * @param &$formatCustomers
         * @return void
         */
public function sortByCompany(&$formatCustomers){
        $key_values = array_column($formatCustomers, 'company'); // Set variable value 
        array_multisort($key_values, SORT_ASC, SORT_NATURAL|SORT_FLAG_CASE, $formatCustomers);
    }
